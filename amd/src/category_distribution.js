// This file is part of Exabis Eportfolio (extension for Moodle)
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
// (c) 2016 GTN - Global Training Network GmbH <office@gtn-solutions.com>.

/**
 * Category distribution JavaScript module
 *
 * @module     block_exaport/category_distribution
 * @copyright  2024 GTN - Global Training Network GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'core/modal_save_cancel', 'core/modal_events', 'core/notification', 'core/str', 'core/toast'],
        function($, ModalSaveCancel, ModalEvents, Notification, Str, Toast) {

    var config = {};

    /**
     * Submit a modal action through the course editor or the site-wide form.
     * @param {string} action The action to perform
     * @param {object} fields Additional fields to include in the form
     * @param {HTMLButtonElement} trigger Button that opened the modal.
     */
    var submitForm = function(action, fields, trigger) {
        if (!trigger.isConnected) {
            return;
        }
        const allFields = {sesskey: config.sesskey, action, ...fields};
        const section = trigger.closest('[data-template-section]');
        if (section) {
            const params = new FormData();
            Object.entries(allFields).forEach(([name, value]) => params.set(name, value));
            updateTemplate(section, config.url, params, trigger).catch(Notification.exception);
            return;
        }

        var form = document.createElement('form');
        form.method = 'POST';
        form.action = config.url;

        Object.entries(allFields).forEach(([name, value]) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        });
        document.body.appendChild(form);
        form.submit();
    };

    /**
     * Escape plain text for Moodle APIs that render an HTML message.
     *
     * @param {string} message Message text.
     * @return {string} Escaped message.
     */
    var escapeMessage = function(message) {
        const text = document.createElement('span');
        text.textContent = message;
        return text.innerHTML;
    };

    /**
     * Save a course template action and refresh the affected controls in place.
     *
     * @param {HTMLElement} section Category or Collection template section.
     * @param {string} url Action URL.
     * @param {FormData} params Submitted fields.
     * @param {HTMLElement} trigger Button or checkbox that triggered the action.
     * @param {HTMLFormElement|null} form Submitted form, if there is one on the page.
     */
    var updateTemplate = async function(section, url, params, trigger, form = null) {
        const setting = form?.querySelector('[data-template-setting]');
        if (section.getAttribute('aria-busy') === 'true') {
            if (setting) {
                setting.checked = setting.defaultChecked;
            }
            return;
        }
        params.set('templateajax', '1');

        const controls = section.querySelectorAll(
            '[data-template-contents] button:enabled, [data-template-contents] input[type="text"]:enabled, ' +
            'form[data-template-load] button[type="submit"]:enabled, form[data-template-load] select:enabled, ' +
            '[data-template-setting]:enabled, [data-template-setting-submit]:enabled'
        );
        const loadStatus = form?.matches('[data-template-load]') ? section.querySelector('[data-template-status]') : null;
        const distributionStatus = trigger?.matches('[data-template-distribute]') ?
            section.querySelector('[data-distribution-status]') : null;
        const status = loadStatus ?? distributionStatus;
        const distributeButton = section.querySelector('[data-template-distribute]');
        let distributeDisabled = distributeButton?.disabled;
        const hadFocus = !form || form.contains(document.activeElement);
        let focusControl = trigger;
        let errorMessage;
        let result;
        section.setAttribute('aria-busy', 'true');
        controls.forEach(control => { control.disabled = true; });
        if (distributeButton) {
            distributeButton.disabled = true;
        }
        status?.replaceChildren();

        try {
            const response = await fetch(url, {method: 'POST', body: params});
            result = await response.json();
            if (!response.ok || !result || result.error || (setting && typeof result.checked !== 'boolean')) {
                errorMessage = typeof result?.error === 'string' ? result.error : '';
            } else if (typeof result.html === 'string' && form?.matches('[data-template-sharing]')) {
                const fragment = document.createElement('template');
                fragment.innerHTML = result.html.trim();
                const replacement = fragment.content.firstElementChild;
                if (!replacement?.matches('form[data-template-sharing]')) {
                    throw new Error();
                }
                form.replaceWith(replacement);
                const replacements = Array.from(replacement.querySelectorAll('button[type="submit"]:enabled'));
                focusControl = replacements.find(button => button.value === trigger?.value) ?? replacements[0];
            } else if (typeof result.html === 'string') {
                const contents = section.querySelector('[data-template-contents]');
                contents.innerHTML = result.html;
                if (typeof result.candistribute === 'boolean') {
                    distributeDisabled = !result.candistribute;
                }
                if (trigger && !trigger.isConnected) {
                    const {action, id, pid} = trigger.dataset;
                    focusControl = Array.from(contents.querySelectorAll('button[data-action]')).find(({dataset}) =>
                        action === dataset.action && id === dataset.id && pid === dataset.pid
                    ) ?? contents.querySelector('button:enabled, input[type="text"]:enabled');
                }
            }
        } catch {
            errorMessage = '';
        } finally {
            controls.forEach(control => { control.disabled = false; });
            if (distributeButton) {
                distributeButton.disabled = distributeDisabled;
            }
            if (setting) {
                if (errorMessage === undefined) {
                    setting.defaultChecked = result.checked;
                    const fallback = form.querySelector('[data-template-setting-submit]');
                    if (fallback) {
                        fallback.hidden = true;
                        if (focusControl === fallback) {
                            focusControl = setting;
                        }
                    }
                }
                setting.checked = setting.defaultChecked;
            }
            section.removeAttribute('aria-busy');
            if (hadFocus && (document.activeElement === document.body || document.activeElement === trigger ||
                    form?.contains(document.activeElement))) {
                focusControl?.focus({preventScroll: true});
            }
        }

        if (errorMessage !== undefined) {
            const message = escapeMessage(errorMessage || await Str.get_string('errorsavingrequest', 'error'));
            await Notification.alert(Str.get_string('error', 'core'), message, Str.get_string('ok', 'core'));
        } else if (result.message) {
            const type = result.type === 'warning' ? 'warning' : 'success';
            if (status) {
                const banner = document.createElement('div');
                banner.className = 'alert alert-' + type;
                banner.textContent = result.message;
                if (result.details?.length) {
                    const list = document.createElement('ul');
                    list.className = 'mb-0';
                    result.details.forEach(detail => {
                        const item = document.createElement('li');
                        item.textContent = detail;
                        list.appendChild(item);
                    });
                    banner.appendChild(list);
                }
                status.appendChild(banner);
            } else {
                await Toast.add(escapeMessage(result.message), {type});
            }
        }
    };

    /**
     * Add a subcategory to a parent
     * @param {HTMLButtonElement} trigger Button that opened the modal.
     * @param {int} pid Parent category ID
     */
    var addSubcategory = function(trigger, pid) {
        ModalSaveCancel.create({
            title: config.strings.addSubcategory || 'Add Subcategory',
            returnElement: trigger,
            body: '<div class="form-group">' +
                  '<label for="category-name-input">' + config.strings.categoryNameRequired + '</label>' +
                  '<input type="text" class="form-control" id="category-name-input" autofocus>' +
                  '</div>'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.save || 'Save');

            modal.getRoot().on(ModalEvents.save, function() {
                var name = modal.getRoot().find('#category-name-input').val();
                if (name) {
                    submitForm('add_category', {
                        'pid': pid,
                        'name': name
                    }, trigger);
                }
            });

            modal.show();

            // Focus input after modal is shown
            modal.getRoot().on(ModalEvents.shown, function() {
                modal.getRoot().find('#category-name-input').focus();
            });

            return modal;
        });
    };

    /**
     * Rename a category
     * @param {HTMLButtonElement} trigger Button for the Category being renamed.
     */
    var renameCategory = function(trigger) {
        const {id, name: oldname} = trigger.dataset;
        ModalSaveCancel.create({
            title: config.strings.renameCategory || 'Rename Category',
            returnElement: trigger,
            body: '<div class="form-group">' +
                  '<label for="category-name-input">' + config.strings.categoryNameRequired + '</label>' +
                  '<input type="text" class="form-control" id="category-name-input" autofocus>' +
                  '</div>'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.save || 'Save');
            var input = modal.getRoot().find('#category-name-input');
            input.val(oldname);

            modal.getRoot().on(ModalEvents.save, function() {
                var name = input.val();
                if (name && name !== oldname) {
                    submitForm('rename_category', {
                        'id': id,
                        'name': name
                    }, trigger);
                }
            });

            modal.show();

            // Focus and select input after modal is shown
            modal.getRoot().on(ModalEvents.shown, function() {
                input[0].focus();
                input[0].select();
            });

            return modal;
        });
    };

    /**
     * Add the rendered Category paths, skipping the Category being moved and its descendants.
     * @param {HTMLSelectElement} select Parent picker.
     * @param {HTMLElement} parent Container of the current list.
     * @param {HTMLElement} movingItem List item being moved.
     * @param {string} parentPath Full path of the parent Category.
     */
    var addMoveOptions = function(select, parent, movingItem, parentPath = '') {
        for (const item of parent.querySelectorAll(':scope > ul > li')) {
            if (item === movingItem) {
                continue;
            }
            const category = item.querySelector(':scope > div [data-action="rename-category"]').dataset;
            const path = parentPath ? parentPath + ' / ' + category.name : category.name;
            select.add(new Option(path, category.id));
            addMoveOptions(select, item, movingItem, path);
        }
    };

    /**
     * Move a category to a new parent
     * @param {HTMLButtonElement} button Move button in the current tree.
     */
    var moveCategory = function(button) {
        ModalSaveCancel.create({
            title: config.strings.moveCategory || 'Move Category',
            returnElement: button,
            body: '<div class="form-group">' +
                  '<label for="parent-select">' + config.strings.selectParent + '</label>' +
                  '<select class="form-control" id="parent-select"></select>' +
                  '</div>'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.save || 'Save');
            const select = modal.getRoot().find('#parent-select')[0];
            select.add(new Option(config.strings.moveToRoot, '0'));
            addMoveOptions(select, button.closest('.exaport-template-tree'), button.closest('li'));

            modal.getRoot().on(ModalEvents.save, function() {
                submitForm('move_category', {
                    'id': button.dataset.id,
                    'newpid': select.value
                }, button);
            });

            modal.show();

            return modal;
        });
    };

    /**
     * Add a new view
     * @param {HTMLButtonElement} trigger Button that opened the modal.
     */
    var addView = function(trigger) {
        ModalSaveCancel.create({
            title: config.strings.addView || 'Add View',
            returnElement: trigger,
            body: '<div class="form-group">' +
                  '<label for="view-name-input">' + config.strings.viewNameRequired + '</label>' +
                  '<input type="text" class="form-control" id="view-name-input" autofocus>' +
                  '</div>'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.save || 'Save');

            modal.getRoot().on(ModalEvents.save, function() {
                var name = modal.getRoot().find('#view-name-input').val();
                if (name) {
                    submitForm('add_view', {
                        'name': name
                    }, trigger);
                }
            });

            modal.show();

            // Focus input after modal is shown
            modal.getRoot().on(ModalEvents.shown, function() {
                modal.getRoot().find('#view-name-input').focus();
            });

            return modal;
        });
    };

    /**
     * Show confirmation before distributing a course Category or Collection template.
     * @param {HTMLButtonElement} trigger Button that opened the modal.
     */
    var confirmDistribution = function(trigger) {
        const isCollection = trigger.dataset.action === 'distribute-views';
        const strings = config.strings;
        ModalSaveCancel.create({
            title: isCollection ? strings.confirmDistributeViewsTitle : strings.confirmDistributeCategoriesTitle,
            returnElement: trigger,
            body: isCollection ? strings.confirmDistributeViewsBody : strings.confirmDistributeCategoriesBody,
        }).then(function(modal) {
            modal.setSaveButtonText(strings.distribute);

            modal.getRoot().on(ModalEvents.save, function() {
                submitForm(isCollection ? 'distribute_views_now' : 'distribute_now', {}, trigger);
            });

            modal.show();
        });
    };

    /**
     * Initialize the category distribution module
     * @param {object} cfg Configuration object
     */
    var init = function(cfg) {
        config = cfg;

        const editor = $('.exaport-distribution');
        const templateForms = 'form[data-template-sharing], form[data-template-load], form[data-template-save]';
        editor.on('submit', `${templateForms}, form[data-exaport-confirm]`, function(e) {
            const section = this.matches(templateForms) ? this.closest('[data-template-section]') : null;
            if (section?.getAttribute('aria-busy') === 'true' ||
                    (this.dataset.exaportConfirm && !window.confirm(this.dataset.exaportConfirm))) {
                e.preventDefault();
                return;
            }
            if (section && !e.isDefaultPrevented()) {
                e.preventDefault();
                const submitter = e.originalEvent?.submitter ?? this.querySelector('button[type="submit"]:enabled');
                const params = new FormData(this);
                if (submitter?.name) {
                    params.set(submitter.name, submitter.value);
                }
                updateTemplate(section, this.getAttribute('action'), params, submitter, this).catch(Notification.exception);
            }
        });

        editor.on('change', 'input[data-template-setting]', function() {
            const section = this.closest('[data-template-section]');
            if (section && this.form) {
                updateTemplate(section, this.form.getAttribute('action'), new FormData(this.form), this, this.form)
                    .catch(Notification.exception);
            }
        });

        document.querySelectorAll('[data-template-section] [data-template-setting-submit]').forEach(button => {
            const setting = button.form?.querySelector('[data-template-setting]');
            if (setting && setting.checked === setting.defaultChecked) {
                button.hidden = true;
            }
        });

        // Attach event handlers using data attributes
        $(document).on('click', '[data-action="add-category"]', function(e) {
            e.preventDefault();
            // Add root category (pid = 0)
            addSubcategory(this, 0);
        });

        $(document).on('click', '[data-action="add-subcategory"]', function(e) {
            e.preventDefault();
            addSubcategory(this, this.dataset.pid);
        });

        $(document).on('click', '[data-action="rename-category"]', function(e) {
            e.preventDefault();
            renameCategory(this);
        });

        editor.on('click', '[data-action="move-category"]', function(e) {
            e.preventDefault();
            moveCategory(this);
        });

        $(document).on('click', '[data-action="add-view"]', function(e) {
            e.preventDefault();
            addView(this);
        });

        $(document).on('click', '[data-action="distribute-categories"], [data-action="distribute-views"]', function(e) {
            e.preventDefault();
            confirmDistribution(this);
        });
    };

    return {
        init: init
    };
});
