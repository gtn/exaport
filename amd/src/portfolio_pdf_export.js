import {call} from 'core/ajax';
import Config from 'core/config';
import Modal from 'core/modal';
import {exception} from 'core/notification';
import {get_string as getString} from 'core/str';
import {renderForPromise} from 'core/templates';

/**
 * Read the Page IDs left visible by the Portfolio filters, in display order.
 *
 * @returns {number[]} Selected Page IDs.
 */
const getVisiblePageIds = () => {
    const pages = document.querySelectorAll('#exaport .exaport-view-section.is-active [data-page-id]');
    const ids = new Set();
    pages.forEach(page => {
        if (page.getClientRects().length) {
            ids.add(Number(page.dataset.pageId));
        }
    });
    return [...ids];
};

/**
 * Open the Portfolio PDF export preview.
 *
 * @param {string} title Localized dialog title.
 * @param {object} scope Current Portfolio or shared Category context.
 */
export const init = (title, scope) => {
    const trigger = document.querySelector('[data-action="exaport-export-pdfs"]');
    if (!trigger) {
        return;
    }
    const openModal = async () => Modal.create({
        title,
        body: await getString('loading', 'core'),
        show: true,
        removeOnClose: true,
        returnElement: trigger,
    });
    let opening = false;
    trigger.addEventListener('click', async () => {
        if (opening) {
            return;
        }
        const pageids = getVisiblePageIds();
        opening = true;
        try {
            const modal = await openModal().finally(() => {
                opening = false;
            });
            const preview = call([{
                methodname: 'block_exaport_get_portfolio_pdf_preview',
                args: {...scope, pageids},
            }])[0];
            await modal.setBodyContent(preview.then(({files, hasunavailable}) =>
                renderForPromise('block_exaport/portfolio_pdf_preview', {files, hasunavailable, filecount: files.length})
            ));
            const {files, fingerprint} = await preview;
            if (files.length) {
                await modal.getBodyPromise();
                const fields = Object.entries({
                    ...scope,
                    showotherusers: Number(scope.showotherusers),
                    pageids: JSON.stringify(pageids),
                    fingerprint,
                    sesskey: Config.sesskey,
                }).map(([name, value]) => ({name, value}));
                const {html} = await renderForPromise('block_exaport/portfolio_pdf_download_form', {
                    action: `${Config.wwwroot}/blocks/exaport/download_portfolio_pdf.php`,
                    fields,
                });
                modal.setFooter(html);
            }
        } catch (error) {
            exception(error);
        }
    });
    trigger.disabled = false;
};
