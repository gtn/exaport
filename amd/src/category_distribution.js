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

define(['jquery', 'core/modal_save_cancel', 'core/modal_events'], function($, ModalSaveCancel, ModalEvents) {

    var config = {};

    /**
     * Submit a form with the given action and fields
     * @param {string} action The action to perform
     * @param {object} fields Additional fields to include in the form
     */
    var submitForm = function(action, fields) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = config.url;

        var allFields = {
            'sesskey': config.sesskey,
            'action': action
        };

        // Merge additional fields
        for (var key in fields) {
            if (fields.hasOwnProperty(key)) {
                allFields[key] = fields[key];
            }
        }

        // Create hidden inputs
        for (var fieldKey in allFields) {
            if (allFields.hasOwnProperty(fieldKey)) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = fieldKey;
                input.value = allFields[fieldKey];
                form.appendChild(input);
            }
        }

        document.body.appendChild(form);
        form.submit();
    };

    /**
     * Add a subcategory to a parent
     * @param {int} pid Parent category ID
     */
    var addSubcategory = function(pid) {
        ModalSaveCancel.create({
            title: config.strings.addSubcategory || 'Add Subcategory',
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
                    });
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
     * @param {int} id Category ID
     * @param {string} oldname Current category name
     */
    var renameCategory = function(id, oldname) {
        ModalSaveCancel.create({
            title: config.strings.renameCategory || 'Rename Category',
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
                    });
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
                });
            });

            modal.show();

            return modal;
        });
    };

    /**
     * Toggle share to teachers setting for a category
     * @param {int} id Category ID
     * @param {boolean} currentState Current share state
     */
    var toggleShareToTeachers = function(id, currentState) {
        var newState = !currentState;
        submitForm('toggle_share_to_teachers', {
            'id': id,
            'share_to_teachers': newState ? '1' : '0'
        });
    };

    /**
     * Add a new view
     */
    var addView = function() {
        ModalSaveCancel.create({
            title: config.strings.addView || 'Add View',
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
                    });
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
     * Rename a view
     * @param {int} id View ID
     * @param {string} oldname Current view name
     */
    var renameView = function(id, oldname) {
        ModalSaveCancel.create({
            title: config.strings.renameView || 'Rename View',
            body: '<div class="form-group">' +
                  '<label for="view-name-input">' + config.strings.viewNameRequired + '</label>' +
                  '<input type="text" class="form-control" id="view-name-input" value="' +
                  $('<div>').text(oldname).html() + '" autofocus>' +
                  '</div>'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.save || 'Save');

            modal.getRoot().on(ModalEvents.save, function() {
                var name = modal.getRoot().find('#view-name-input').val();
                if (name && name !== oldname) {
                    submitForm('rename_view', {
                        'id': id,
                        'name': name
                    });
                }
            });

            modal.show();

            // Focus and select input after modal is shown
            modal.getRoot().on(ModalEvents.shown, function() {
                var input = modal.getRoot().find('#view-name-input')[0];
                input.focus();
                input.select();
            });

            return modal;
        });
    };

    /**
     * Toggle share to teachers setting for a view
     * @param {int} id View ID
     * @param {boolean} currentState Current share state
     */
    var toggleViewShareToTeachers = function(id, currentState) {
        var newState = !currentState;
        submitForm('toggle_view_share', {
            'id': id,
            'share_to_teachers': newState ? '1' : '0'
        });
    };

    /**
     * Show confirmation dialog before distributing categories
     */
    var confirmDistributeCategories = function() {
        ModalSaveCancel.create({
            title: config.strings.confirmDistributeCategoriesTitle || 'Confirm Distribution',
            body: config.strings.confirmDistributeCategoriesBody ||
                'Are you sure you want to distribute the category structure to all enrolled students? ' +
                'This will create categories for students who do not already have them.'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.distribute || 'Distribute');

            modal.getRoot().on(ModalEvents.save, function() {
                submitForm('distribute_now', {});
            });

            modal.show();
        });
    };

    /**
     * Show confirmation dialog before distributing views
     */
    var confirmDistributeViews = function() {
        ModalSaveCancel.create({
            title: config.strings.confirmDistributeViewsTitle || 'Confirm Distribution',
            body: config.strings.confirmDistributeViewsBody ||
                'Are you sure you want to distribute the view templates to all enrolled students? ' +
                'This will create views for students who do not already have them.'
        }).then(function(modal) {
            modal.setSaveButtonText(config.strings.distribute || 'Distribute');

            modal.getRoot().on(ModalEvents.save, function() {
                submitForm('distribute_views_now', {});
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

        $('.exaport-distribution').on('submit', 'form[data-exaport-confirm]', function(e) {
            if (!window.confirm(this.dataset.exaportConfirm)) {
                e.preventDefault();
            }
        });

        // Attach event handlers using data attributes
        $(document).on('click', '[data-action="add-category"]', function(e) {
            e.preventDefault();
            // Add root category (pid = 0)
            addSubcategory(0);
        });

        $(document).on('click', '[data-action="add-subcategory"]', function(e) {
            e.preventDefault();
            var pid = $(this).data('pid');
            addSubcategory(pid);
        });

        $(document).on('click', '[data-action="rename-category"]', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            renameCategory(id, this.dataset.name);
        });

        $('.exaport-distribution').on('click', '[data-action="move-category"]', function(e) {
            e.preventDefault();
            moveCategory(this);
        });

        $(document).on('click', '[data-action="toggle-share"]', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var currentState = $(this).data('shared') == '1'; // === would not work, as it is int
            toggleShareToTeachers(id, currentState);
        });

        $('.exaport-distribution').on('change', '[data-action="toggle-notify-teachers"]', function() {
            submitForm('toggle_notify_teachers', {id: this.dataset.id, notify_teachers: this.checked ? 1 : 0});
        });

        // View event handlers
        $(document).on('click', '[data-action="add-view"]', function(e) {
            e.preventDefault();
            addView();
        });

        $(document).on('click', '[data-action="rename-view"]', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            renameView(id, name);
        });

        $(document).on('click', '[data-action="toggle-view-share"]', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var currentState = $(this).data('shared') == '1';
            toggleViewShareToTeachers(id, currentState);
        });

        // Distribution confirmation handlers
        $(document).on('click', '[data-action="distribute-categories"]', function(e) {
            e.preventDefault();
            confirmDistributeCategories();
        });

        $(document).on('click', '[data-action="distribute-views"]', function(e) {
            e.preventDefault();
            confirmDistributeViews();
        });
    };

    return {
        init: init
    };
});
