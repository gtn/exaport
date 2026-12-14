// This file is part of Exabis ePortfolio - https://moodle.org/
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

/**
 * Show the Page notification action when the current form has a potential audience.
 *
 * @module     block_exaport/item_notifications
 * @copyright  2026 GTN GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Check the selected direct sharing controls, including choices restored after validation.
 *
 * @param {HTMLElement|null} sharing The Page sharing section.
 * @returns {boolean}
 */
const hasDirectAudience = sharing => {
    if (!sharing?.querySelector('[name="shareenabled"]:checked')) {
        return false;
    }

    const mode = sharing.querySelector('[name="shareall"]:checked')?.value;
    if (mode === '0') {
        const recipients = sharing.querySelector('[name="exaport_notify_preferences"]')
            ? '.notifyusers:checked' : '.shareusers:checked';
        return Boolean(sharing.querySelector(recipients));
    }

    return mode === '2' && Boolean(sharing.querySelector('.sharegroups:checked, [data-region="submitted-group-selection"] input'));
};

/**
 * Keep the action in sync with Category selection and the lazily loaded sharing controls.
 *
 * @param {number[]} categoryIds Categories with a notification audience.
 */
export const init = categoryIds => {
    const button = document.querySelector('[name="saveandnotify"]');
    if (!button?.form) {
        return;
    }

    const form = button.form;
    const categories = form.querySelector('select[name="categoryids[]"]');
    const sharing = form.querySelector('#item-sharing');
    const notifyingCategories = new Set(categoryIds.map(String));
    const update = () => {
        const categoryAudience = Array.from(categories?.selectedOptions ?? [])
            .some(option => notifyingCategories.has(option.value));
        button.hidden = !categoryAudience && !hasDirectAudience(sharing);
    };

    form.addEventListener('change', update);
    if (sharing) {
        // Loading recipient lists and confirming Disable sharing update the DOM without a change event.
        const observer = new MutationObserver(update);
        observer.observe(sharing, {attributes: true, attributeFilter: ['class']});
        sharing.querySelectorAll('[data-region="users-settings"], [data-region="groups-settings"]').forEach(audience => {
            observer.observe(audience, {childList: true, subtree: true});
        });
    }
    update();
};
