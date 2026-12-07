import ModalForm from 'core_form/modalform';

/**
 * Open the file upload form from the Create menu.
 *
 * @param {Object} args Course and category scope for the form
 * @param {string} title Modal title
 * @param {string} continueLabel Label for the form submit button
 */
export const init = (args, title, continueLabel) => {
    const trigger = document.querySelector('[data-action="exaport-create-page-from-file"]');
    if (!trigger) {
        return;
    }

    const createButton = trigger.closest('.dropdown-menu')?.previousElementSibling;

    trigger.addEventListener('click', () => {
        const modalForm = new ModalForm({
            formClass: 'block_exaport\\form\\create_page_from_file',
            args,
            modalConfig: {title},
            saveButtonText: continueLabel,
            returnFocus: createButton ?? trigger,
        });
        modalForm.addEventListener(modalForm.events.FORM_SUBMITTED, event => {
            window.location.assign(event.detail.url);
        });
        modalForm.show();
    });
};
