import Modal from 'core/modal';
import {exception} from 'core/notification';

/**
 * Open the Portfolio PDF export dialog.
 *
 * @param {string} title Localized dialog title.
 */
export const init = title => {
    const trigger = document.querySelector('[data-action="exaport-export-pdfs"]');
    trigger?.addEventListener('click', () => {
        Modal.create({title, show: true, removeOnClose: true, returnElement: trigger}).catch(exception);
    });
};
