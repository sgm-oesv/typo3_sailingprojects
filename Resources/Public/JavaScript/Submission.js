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
                initRte(rows);
            });
        };

        bindRows('[data-add-leader]', '[data-leader-rows]', '[data-leader-template]');
        bindRows('[data-add-membership]', '[data-membership-rows]', '[data-membership-template]');
        bindRows('[data-add-result]', '[data-result-rows]', '[data-result-template]');
        bindDatepickers(form);
        bindMemberSync(form);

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

    // Einfacher Date-Picker fuer alle Datumsfelder im Formular (unabhaengig vom Browser)
    function bindDatepickers(form) {
        let popup = null;
        let activeInput = null;

        // Kalender-Symbol hinter jedes Datumsfeld setzen (auch in dynamisch ergaenzten Zeilen)
        const bindDateInputs = (root) => {
            root.querySelectorAll('input[type="date"]').forEach((input) => {
                if (input.dataset.pickerBound) {
                    return;
                }
                input.dataset.pickerBound = '1';
                const wrap = document.createElement('span');
                wrap.className = 'sailingprojects-datepicker__wrap';
                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'sailingprojects-datepicker__trigger';
                trigger.setAttribute('aria-label', 'Kalender oeffnen');
                trigger.innerHTML = '&#128197;';
                input.parentNode.insertBefore(wrap, input);
                wrap.appendChild(input);
                wrap.appendChild(trigger);
            });
        };
        bindDateInputs(form);
        new MutationObserver(() => bindDateInputs(form)).observe(form, { childList: true, subtree: true });

        const closePopup = () => {
            if (popup) {
                popup.remove();
                popup = null;
            }
            activeInput = null;
        };

        const openPopup = (input) => {
            closePopup();
            activeInput = input;
            const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(input.value || '');
            const today = new Date();
            const base = match ? new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3])) : today;
            let viewYear = base.getFullYear();
            let viewMonth = base.getMonth();

            popup = document.createElement('div');
            popup.className = 'sailingprojects-datepicker';
            popup.setAttribute('role', 'dialog');
            document.body.appendChild(popup);

            const position = () => {
                const rect = input.getBoundingClientRect();
                popup.style.top = (window.scrollY + rect.bottom + 4) + 'px';
                popup.style.left = (window.scrollX + rect.left) + 'px';
            };

            const render = () => {
                const monthLabel = new Date(viewYear, viewMonth, 1).toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
                const firstWeekday = (new Date(viewYear, viewMonth, 1).getDay() + 6) % 7; // Montag zuerst
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                let html = '<div class="sailingprojects-datepicker__head">'
                    + '<button type="button" data-nav="-1">&lsaquo;</button>'
                    + '<span>' + monthLabel + '</span>'
                    + '<button type="button" data-nav="1">&rsaquo;</button>'
                    + '</div><div class="sailingprojects-datepicker__grid">';
                ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'].forEach((d) => {
                    html += '<span class="sailingprojects-datepicker__dow">' + d + '</span>';
                });
                for (let i = 0; i < firstWeekday; i++) {
                    html += '<span></span>';
                }
                for (let day = 1; day <= daysInMonth; day++) {
                    const dateStr = viewYear + '-' + String(viewMonth + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                    const selected = input.value === dateStr ? ' sailingprojects-datepicker__day--selected' : '';
                    html += '<button type="button" class="sailingprojects-datepicker__day' + selected + '" data-date="' + dateStr + '">' + day + '</button>';
                }
                html += '</div>';
                popup.innerHTML = html;
                position();
            };
            render();

            popup.addEventListener('click', (event) => {
                const nav = event.target.closest('[data-nav]');
                if (nav) {
                    viewMonth += Number(nav.dataset.nav);
                    if (viewMonth < 0) { viewMonth = 11; viewYear -= 1; }
                    if (viewMonth > 11) { viewMonth = 0; viewYear += 1; }
                    render();
                    return;
                }
                const dayButton = event.target.closest('[data-date]');
                if (dayButton && activeInput) {
                    activeInput.value = dayButton.dataset.date;
                    activeInput.dispatchEvent(new Event('change', { bubbles: true }));
                    closePopup();
                }
            });
        };

        form.addEventListener('focusin', (event) => {
            const input = event.target instanceof Element ? event.target.closest('input[type="date"]') : null;
            if (input) {
                openPopup(input);
            }
        });
        form.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const trigger = event.target.closest('.sailingprojects-datepicker__trigger');
            if (trigger) {
                event.preventDefault();
                const input = trigger.parentElement ? trigger.parentElement.querySelector('input[type="date"]') : null;
                if (input) {
                    openPopup(input);
                }
                return;
            }
            const input = event.target.closest('input[type="date"]');
            if (input) {
                openPopup(input);
            }
        });
        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const onTrigger = event.target.closest('.sailingprojects-datepicker__trigger');
            if (popup && activeInput && !onTrigger && !popup.contains(event.target) && event.target !== activeInput) {
                closePopup();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closePopup();
            }
        });
        window.addEventListener('scroll', () => {
            if (popup && activeInput) {
                const rect = activeInput.getBoundingClientRect();
                popup.style.top = (window.scrollY + rect.bottom + 4) + 'px';
                popup.style.left = (window.scrollX + rect.left) + 'px';
            }
        }, true);
    }

    // Bei Auswahl einer bestehenden Person: Daten in die "Neue Person"-Felder
    // uebernehmen und diese readonly setzen (umgekehrt wieder freigeben).
    function bindMemberSync(form) {
        let memberData = {};
        try {
            memberData = JSON.parse(form.dataset.members || '{}');
        } catch (error) {
            memberData = {};
        }

        const newMemberInputs = (row) => [
            row.querySelector('input[name$="[newMember][firstName]"]'),
            row.querySelector('input[name$="[newMember][lastName]"]'),
            row.querySelector('input[name$="[newMember][oesvId]"]'),
        ];

        const syncRow = (row) => {
            const select = row.querySelector('select[name$="[member]"]');
            if (!select) {
                return;
            }
            const data = memberData[select.value] || null;
            const inputs = newMemberInputs(row);
            const values = data ? [data.firstName || '', data.lastName || '', data.oesvId || ''] : null;
            inputs.forEach((input, i) => {
                if (!input) {
                    return;
                }
                if (values) {
                    input.value = values[i];
                    input.readOnly = true;
                    input.dataset.autofilled = '1';
                } else {
                    input.readOnly = false;
                    delete input.dataset.autofilled;
                }
            });
        };

        form.addEventListener('change', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }
            const select = event.target.closest('select[name$="[member]"]');
            if (select) {
                const row = select.closest('[data-submission-row]');
                if (row) {
                    syncRow(row);
                }
            }
        });

        // Beim Absenden: auto-uebernommene Felder bei ausgewählter Person leeren,
        // damit sie nicht als "neue Person" mitgeschickt werden.
        form.addEventListener('submit', () => {
            form.querySelectorAll('select[name$="[member]"]').forEach((select) => {
                if (!select.value) {
                    return;
                }
                const row = select.closest('[data-submission-row]');
                if (!row) {
                    return;
                }
                newMemberInputs(row).forEach((input) => {
                    if (input && input.dataset.autofilled === '1') {
                        input.value = '';
                    }
                });
            });
        });
    }

    // Einfacher RTE (CKEditor 5 via CDN, Script-Tag liegt im Formular) fuer alle
    // Textareas mit Klasse sailingprojects-form__rte – auch in dynamisch ergaenzten Zeilen.
    function initRte(scope) {
        if (!window.ClassicEditor) {
            return;
        }
        scope.querySelectorAll('textarea.sailingprojects-form__rte').forEach((el) => {
            if (el.dataset.rteReady) {
                return;
            }
            el.dataset.rteReady = '1';
            window.ClassicEditor.create(el, {
                toolbar: ['heading', 'bold', 'italic', 'bulletedList', 'numberedList', 'link', 'undo', 'redo']
            }).catch(function () {});
        });
    }

    document.addEventListener('DOMContentLoaded', () => initRte(document));
    window.addEventListener('load', () => initRte(document));
})();
