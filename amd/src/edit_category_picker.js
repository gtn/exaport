/**
 * Open an owned Category in the existing editor from Flat My Portfolio.
 *
 * @module     block_exaport/edit_category_picker
 * @copyright  2026 gtn gmbh
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import ModalEvents from 'core/modal_events';
import ModalSaveCancel from 'core/modal_save_cancel';
import {exception} from 'core/notification';
import {render} from 'core/templates';
import ViewItemsState from 'block_exaport/view_items_state';

/**
 * Bind the owner-only picker button.
 *
 * @param {string} editUrl Category editor URL without the Category ID.
 * @param {string} title Localized action label.
 * @param {string} filterStateScope Session storage scope for returning from the editor.
 */
export const init = (editUrl, title, filterStateScope) => {
    const trigger = document.getElementById('exaport-edit-category');
    const categoryFilter = document.getElementById('exaport-category-select');
    if (!trigger || !categoryFilter) {
        return;
    }

    // Reuse the current full paths and skip the virtual root and No category filter option.
    const categories = Array.from(categoryFilter.options).filter(option => /^[1-9]\d*$/.test(option.value));
    let opening = false;
    trigger.addEventListener('click', async() => {
        if (opening) {
            return;
        }
        opening = true;
        try {
            const body = await render('block_exaport/edit_category_picker', {});
            const modal = await ModalSaveCancel.create({title, body, returnElement: trigger, removeOnClose: true});
            const container = modal.getBody()[0];
            const search = container.querySelector('input');
            const select = container.querySelector('select');
            const empty = container.querySelector('[role="status"]');

            const filterCategories = () => {
                const query = search.value.trim().toLocaleLowerCase();
                const matches = categories.filter(option => option.text.toLocaleLowerCase().includes(query));
                select.replaceChildren(...matches.map(option => option.cloneNode(true)));
                select.selectedIndex = -1;
                empty.hidden = matches.length > 0;
                modal.setButtonDisabled('save', true);
            };
            const editCategory = () => {
                const url = new URL(editUrl);
                url.searchParams.set('id', select.value);
                ViewItemsState.saveFilterStateToSession(filterStateScope);
                window.location.assign(url);
            };

            search.addEventListener('input', filterCategories);
            select.addEventListener('change', () => modal.setButtonDisabled('save', !select.value));
            select.addEventListener('keydown', event => {
                if (event.key === 'Enter' && select.value) {
                    event.preventDefault();
                    editCategory();
                }
            });
            modal.getRoot().on(ModalEvents.save, event => {
                if (!select.value) {
                    event.preventDefault();
                    return;
                }
                editCategory();
            });

            filterCategories();
            await modal.setSaveButtonText(title);
            await modal.show();
            search.focus();
        } catch (error) {
            exception(error);
        } finally {
            opening = false;
        }
    });
    trigger.disabled = false;
};
