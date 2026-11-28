BX.ready(function () {
    'use strict';

    const config = window.CodeMatrixInnFillConfig || {};
    const mappings = config.mappings || {};

    if (!Object.keys(mappings).length) {
        return;
    }

    const CodeMatrixInnFill = {
        timers: new WeakMap(),
        requests: new WeakMap(),
        lastValues: new WeakMap(),

        init: function () {
            document.addEventListener('input', (event) => {
                const input = event.target;
                if (!(input instanceof HTMLInputElement)) {
                    return;
                }

                const form = input.closest('form');
                if (!form) {
                    return;
                }

                const mapping = this.getFormMapping(form);
                if (!mapping || !this.isInnField(input, form, mapping)) {
                    return;
                }

                const inn = input.value.replace(/\D/g, '');
                const previousTimer = this.timers.get(input);
                if (previousTimer) {
                    clearTimeout(previousTimer);
                }

                if (this.lastValues.get(input) === inn) {
                    return;
                }

                this.lastValues.set(input, inn);
                this.requests.set(input, (this.requests.get(input) || 0) + 1);
                input.style.opacity = '1';

                if (!this.isValidInnLength(inn)) {
                    return;
                }

                const timer = setTimeout(() => {
                    this.fetchCompanyData(inn, input, form, mapping);
                }, 450);

                this.timers.set(input, timer);
            });

            document.addEventListener('change', (event) => {
                const target = event.target;
                if (!(target instanceof HTMLInputElement || target instanceof HTMLSelectElement)
                    || (target.name !== 'PERSON_TYPE' && target.name !== 'PERSON_TYPE_ID')) {
                    return;
                }

                const form = target.closest('form');
                if (form) {
                    this.invalidateFormRequests(form);
                }
            });
        },

        invalidateFormRequests: function (form) {
            const propertyIds = new Set(
                Object.values(mappings)
                    .map((mapping) => mapping.inn)
                    .filter(Boolean)
            );

            propertyIds.forEach((propertyId) => {
                const input = this.getPropertyField(form, propertyId);
                if (!input) {
                    return;
                }

                const timer = this.timers.get(input);
                if (timer) {
                    clearTimeout(timer);
                    this.timers.delete(input);
                }

                this.requests.set(input, (this.requests.get(input) || 0) + 1);
                this.lastValues.delete(input);
                input.style.opacity = '1';
            });
        },

        getFormMapping: function (form) {
            const personTypeId = this.getPersonTypeId(form);
            if (personTypeId && Object.prototype.hasOwnProperty.call(mappings, personTypeId)) {
                return mappings[personTypeId];
            }

            const availableTypes = Object.keys(mappings);
            return availableTypes.length === 1 ? mappings[availableTypes[0]] : null;
        },

        getPersonTypeId: function (form) {
            const selected = form.querySelector('[name="PERSON_TYPE"]:checked')
                || form.querySelector('select[name="PERSON_TYPE"]')
                || form.querySelector('input[name="PERSON_TYPE"]')
                || form.querySelector('[name="PERSON_TYPE_ID"]:checked')
                || form.querySelector('select[name="PERSON_TYPE_ID"]')
                || form.querySelector('input[name="PERSON_TYPE_ID"]');

            return selected && /^\d+$/.test(selected.value) ? selected.value : '';
        },

        getPropertyField: function (form, propertyId) {
            if (!propertyId) {
                return null;
            }

            const name = 'ORDER_PROP_' + propertyId;
            const namedField = form.querySelector(
                '[name="' + name + '"], [name="' + name + '[]"]'
            );

            if (namedField instanceof HTMLInputElement
                || namedField instanceof HTMLTextAreaElement
                || namedField instanceof HTMLSelectElement) {
                return namedField;
            }

            const propertyContainer = form.querySelector('[data-property-id="' + propertyId + '"]');
            if (!propertyContainer) {
                return null;
            }

            if (propertyContainer instanceof HTMLInputElement
                || propertyContainer instanceof HTMLTextAreaElement
                || propertyContainer instanceof HTMLSelectElement) {
                return propertyContainer;
            }

            return propertyContainer.querySelector('input, textarea, select');
        },

        isInnField: function (input, form, mapping) {
            return this.getPropertyField(form, mapping.inn) === input;
        },

        isValidInnLength: function (inn) {
            return /^\d{10}$/.test(inn) || /^\d{12}$/.test(inn);
        },

        fetchCompanyData: function (inn, innInput, form, mapping) {
            const requestId = (this.requests.get(innInput) || 0) + 1;
            this.requests.set(innInput, requestId);
            innInput.style.opacity = '0.6';

            BX.ajax.runAction('codematrix:innfill.Dadata.findByInn', {
                data: { inn: inn }
            }).then((response) => {
                if (this.requests.get(innInput) !== requestId) {
                    return;
                }

                innInput.style.opacity = '1';

                // Не заполняем форму устаревшей картой полей после смены типа плательщика
                // или перерисовки формы оформления заказа.
                if (innInput.value.replace(/\D/g, '') !== inn
                    || !form.contains(innInput)
                    || this.getFormMapping(form) !== mapping
                    || !this.isInnField(innInput, form, mapping)) {
                    return;
                }

                if (response.data && response.data.status === 'ok' && response.data.data) {
                    this.fillOrderFields(response.data.data, innInput, form, mapping);
                    this.showNotice(innInput, 'Реквизиты заполнены: ' + response.data.data.name, '#2e7d32');
                } else if (response.data && response.data.status === 'not_found') {
                    this.showNotice(innInput, 'Организация с таким ИНН не найдена', '#d32f2f');
                } else if (response.data && response.data.message) {
                    this.lastValues.delete(innInput);
                    this.showNotice(innInput, response.data.message, '#d32f2f');
                }
            }).catch(() => {
                if (this.requests.get(innInput) === requestId) {
                    this.lastValues.delete(innInput);
                    innInput.style.opacity = '1';
                    this.showNotice(innInput, 'Не удалось получить данные DaData', '#d32f2f');
                }
            });
        },

        fillOrderFields: function (companyData, innInput, form, mapping) {
            Object.keys(mapping).forEach((fieldName) => {
                if (fieldName === 'inn' || !companyData[fieldName]) {
                    return;
                }

                const field = this.getPropertyField(form, mapping[fieldName]);
                if (!field || field === innInput || field.disabled || field.readOnly) {
                    return;
                }

                field.value = companyData[fieldName];
                field.dispatchEvent(new Event('input', { bubbles: true }));
                field.dispatchEvent(new Event('change', { bubbles: true }));
            });
        },

        showNotice: function (anchorInput, text, color) {
            if (!anchorInput.parentNode) {
                return;
            }

            const existing = anchorInput.parentNode.querySelector('.cm-innfill-notice');
            if (existing) {
                existing.remove();
            }

            const note = document.createElement('div');
            note.className = 'cm-innfill-notice';
            note.textContent = text;
            note.style.cssText = 'font-size: 12px; margin-top: 4px; color: ' + color + '; font-weight: 500;';

            anchorInput.parentNode.appendChild(note);
            setTimeout(() => {
                if (note.parentNode) {
                    note.remove();
                }
            }, 6000);
        }
    };

    CodeMatrixInnFill.init();
});
