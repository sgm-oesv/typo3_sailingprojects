(() => {
    document.querySelectorAll('[data-submission-form]').forEach((form) => {
        const bindRows = (addSelector, rowsSelector, templateSelector) => {
            const addButton = form.querySelector(addSelector);
            const rows = form.querySelector(rowsSelector);
            const template = form.querySelector(templateSelector);
            if (!addButton || !rows || !template) {
                return;
            }
            addButton.addEventListener('click', () => {
                const index = Number(rows.dataset.nextIndex || 0);
                rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(index)));
                rows.dataset.nextIndex = String(index + 1);
            });
        };

        bindRows('[data-add-leader]', '[data-leader-rows]', '[data-leader-template]');
        bindRows('[data-add-membership]', '[data-membership-rows]', '[data-membership-template]');
        bindRows('[data-add-result]', '[data-result-rows]', '[data-result-template]');

        form.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const removeButton = event.target.closest('[data-remove-row]');
            if (removeButton) {
                removeButton.closest('[data-submission-row]')?.remove();
            }
        });
    });
})();
