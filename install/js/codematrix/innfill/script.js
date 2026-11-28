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
            this.addHintsToForms();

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

                this.ensureHint(input);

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

                if (!inn) {
                    this.setHint(input, 'Введите ИНН — реквизиты организации заполнятся автоматически.');
                    return;
                }

                if (!this.isValidInnLength(inn)) {
                    this.setHint(input, 'Введите ИНН полностью: 10 цифр для организации или 12 для ИП.');
                    return;
                }

                this.setHint(input, 'Проверяем ИНН…');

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

        addHintsToForms: function () {
            document.querySelectorAll('form').forEach((form) => {
                Object.values(mappings).forEach((mapping) => {
                    const input = this.getPropertyField(form, mapping.inn);
                    if (input instanceof HTMLInputElement) {
                        this.ensureHint(input);
                    }
                });
            });
        },

        ensureHint: function (input) {
            if (!input.parentNode || input.parentNode.querySelector('.cm-innfill-hint')) {
                return;
            }

            const hint = document.createElement('div');
            hint.className = 'cm-innfill-hint';
            hint.setAttribute('aria-live', 'polite');
            hint.style.cssText = 'font-size: 12px; line-height: 1.4; margin-top: 4px; color: #6b7280;';
            hint.textContent = 'Введите ИНН — реквизиты организации заполнятся автоматически.';
            input.parentNode.insertBefore(hint, input.nextSibling);
        },

        setHint: function (input, text, color) {
            this.ensureHint(input);

            if (!input.parentNode) {
                return;
            }

            const hint = input.parentNode.querySelector('.cm-innfill-hint');
            if (!hint) {
                return;
            }

            hint.textContent = text;
            hint.style.color = color || '#6b7280';
            hint.style.fontWeight = color ? '600' : '400';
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
                this.setHint(input, 'Введите ИНН — реквизиты организации заполнятся автоматически.');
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
                    this.setHint(innInput, '✓ Реквизиты заполнены: ' + response.data.data.name, '#2e7d32');
                } else if (response.data && response.data.status === 'not_found') {
                    this.setHint(innInput, 'Организация с таким ИНН не найдена', '#d32f2f');
                } else if (response.data && response.data.message) {
                    this.lastValues.delete(innInput);
                    this.setHint(innInput, response.data.message, '#d32f2f');
                }
            }).catch(() => {
                if (this.requests.get(innInput) === requestId) {
                    this.lastValues.delete(innInput);
                    innInput.style.opacity = '1';
                    this.setHint(innInput, 'Не удалось получить данные DaData. Попробуйте ещё раз.', '#d32f2f');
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
        }
    };

    CodeMatrixInnFill.init();
});
