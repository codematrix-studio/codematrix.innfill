(function () {
    'use strict';

    const config = window.CodeMatrixInnFillConfig || {};
    const mappings = config.mappings || {};
    const messageDefaults = {
        innIntro: 'Введите ИНН — реквизиты организации заполнятся автоматически.',
        innLength: 'Введите ИНН полностью: 10 цифр для организации или 12 для ИП.',
        checkingInn: 'Проверяем ИНН…',
        nameIntro: 'Начните вводить название организации и выберите подходящий вариант.',
        nameSearching: 'Ищем организации…',
        searchFailed: 'Не удалось выполнить поиск организации.',
        chooseCompany: 'Выберите организацию из списка.',
        noCompanies: 'Организации не найдены.',
        suggestionFailed: 'Не удалось получить подсказки DaData. Попробуйте ещё раз.',
        innLabel: ' · ИНН ',
        selectedCompany: '✓ Выбрана организация: #NAME#',
        innNotFound: 'Организация с таким ИНН не найдена',
        dataFailed: 'Не удалось получить данные DaData. Попробуйте ещё раз.',
        nameMinChars: 'Введите ещё #COUNT# символа для поиска.',
        innFilled: '✓ Реквизиты заполнены: #NAME#',
        kppIntro: 'Введите КПП после ИНН, чтобы найти конкретное подразделение организации.',
        kppLength: 'КПП должен состоять из 9 цифр.',
        kppNeedInn: 'Сначала введите ИНН организации, затем КПП её подразделения.',
        checkingKpp: 'Ищем подразделение по ИНН и КПП…',
        kppNotFound: 'Подразделение с таким сочетанием ИНН и КПП не найдено.'
    };
    const messages = Object.keys(messageDefaults).reduce((result, key) => {
        const value = config.messages && config.messages[key];
        result[key] = typeof value === 'string' && value !== ''
            ? value
            : messageDefaults[key];
        return result;
    }, {});

    if (!Object.keys(mappings).length) {
        return;
    }

    const CodeMatrixInnFill = {
        timers: new WeakMap(),
        requests: new WeakMap(),
        lastValues: new WeakMap(),
        nameTimers: new WeakMap(),
        nameRequests: new WeakMap(),
        kppTimers: new WeakMap(),
        kppRequests: new WeakMap(),
        lastKppValues: new WeakMap(),
        manuallyEditedFields: new WeakSet(),

        init: function () {
            this.addHintsToForms();

            document.addEventListener('input', (event) => {
                const input = event.target;
                if (!(input instanceof HTMLInputElement || input instanceof HTMLTextAreaElement)) {
                    return;
                }

                // Синтетические события используются автозаполнением для обновления формы,
                // но не должны запускать новые запросы к DaData.
                if (!event.isTrusted) {
                    return;
                }

                const form = input.closest('form');
                if (!form) {
                    return;
                }

                const mapping = this.getFormMapping(form);
                if (!mapping) {
                    return;
                }

                // Сохраняем поля, которые пользователь изменил вручную: поздний ответ DaData
                // не должен перезаписывать введённые им значения.
                if (event.isTrusted && Object.keys(mapping).some((fieldName) =>
                    this.getPropertyField(form, mapping[fieldName]) === input
                )) {
                    this.manuallyEditedFields.add(input);

                    // Ручная правка любого реквизита разрешает повторный поиск
                    // по тому же ИНН: пользователь мог исправить поле и запросить
                    // актуальные данные организации заново.
                    if (!this.isInnField(input, form, mapping)) {
                        const innField = this.getPropertyField(form, mapping.inn);
                        if (innField) {
                            this.lastValues.delete(innField);
                        }
                    }
                }

                if (this.isNameField(input, form, mapping)) {
                    // Новый ввод названия отменяет незавершённый поиск по ИНН:
                    // его ответ уже не должен менять выбранную пользователем организацию.
                    const innField = this.getPropertyField(form, mapping.inn);
                    const kppField = this.getPropertyField(form, mapping.kpp);
                    if (kppField) {
                        const kppTimer = this.kppTimers.get(kppField);
                        if (kppTimer) {
                            clearTimeout(kppTimer);
                            this.kppTimers.delete(kppField);
                        }
                        this.kppRequests.set(kppField, (this.kppRequests.get(kppField) || 0) + 1);
                        this.lastKppValues.delete(kppField);
                        this.setHint(kppField, messages.kppIntro);
                    }
                    if (innField) {
                        const innTimer = this.timers.get(innField);
                        if (innTimer) {
                            clearTimeout(innTimer);
                            this.timers.delete(innField);
                        }
                        this.requests.set(innField, (this.requests.get(innField) || 0) + 1);
                        innField.style.opacity = '1';
                    }

                    // Новый поиск по названию снова разрешает заполнить ИНН:
                    // ранее введённый вручную ИНН не должен блокировать автокомплит.
                    if (innField) {
                        this.manuallyEditedFields.delete(innField);
                        this.setHint(innField, messages.innIntro);
                        // Повторный ввод того же ИНН после ручной правки названия
                        // должен запускать поиск, а не отсеиваться кешем lastValues.
                        this.lastValues.delete(innField);
                    }

                    this.handleNameInput(input, form, mapping);
                    return;
                }

                if (this.isKppField(input, form, mapping)) {
                    this.handleKppInput(input, form, mapping);
                    return;
                }

                if (!this.isInnField(input, form, mapping)) {
                    return;
                }

                // Новый ввод ИНН отменяет поиск по КПП: выбранное подразделение
                // должно соответствовать актуальному ИНН.
                const kppField = this.getPropertyField(form, mapping.kpp);
                if (kppField) {
                    const kppTimer = this.kppTimers.get(kppField);
                    if (kppTimer) {
                        clearTimeout(kppTimer);
                        this.kppTimers.delete(kppField);
                    }
                    this.kppRequests.set(kppField, (this.kppRequests.get(kppField) || 0) + 1);
                    this.lastKppValues.delete(kppField);
                    this.setHint(kppField, messages.kppIntro);
                }

                // Новый ввод ИНН отменяет поиск по названию и его подсказки:
                // ответы от предыдущего запроса не должны предлагать другую компанию.
                const nameField = this.getPropertyField(form, mapping.name);
                if (nameField) {
                    const nameTimer = this.nameTimers.get(nameField);
                    if (nameTimer) {
                        clearTimeout(nameTimer);
                        this.nameTimers.delete(nameField);
                    }
                    this.nameRequests.set(nameField, (this.nameRequests.get(nameField) || 0) + 1);
                    this.removeSuggestions(nameField);
                    this.setNameHint(nameField, messages.nameIntro);
                }

                // Новый запрос по ИНН явно запрашивает реквизиты организации.
                // Снимаем ручную защиту со всех сопоставленных полей, чтобы
                // название, адрес, КПП и ОГРН обновлялись согласованно.
                Object.values(mapping).forEach((propertyId) => {
                    const field = this.getPropertyField(form, propertyId);
                    if (field) {
                        this.manuallyEditedFields.delete(field);
                    }
                });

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
                    this.setHint(input, messages.innIntro);
                    return;
                }

                if (!this.isValidInnLength(inn)) {
                    this.setHint(input, messages.innLength);
                    return;
                }

                const kppInput = this.getPropertyField(form, mapping.kpp);
                const kpp = kppInput ? kppInput.value.replace(/\\D/g, '') : '';
                if (kppInput && /^\\d{9}$/.test(kpp)) {
                    // Если КПП ввели раньше ИНН, после ввода ИНН сразу ищем
                    // точное подразделение по обоим идентификаторам.
                    this.lastKppValues.delete(kppInput);
                    this.setHint(kppInput, messages.checkingKpp);
                    const timer = setTimeout(() => {
                        this.fetchCompanyData(inn, kppInput, form, mapping, kpp);
                    }, 450);
                    this.kppTimers.set(kppInput, timer);
                    return;
                }

                this.setHint(input, messages.checkingInn);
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
                    if (input instanceof HTMLInputElement || input instanceof HTMLTextAreaElement) {
                        this.ensureHint(input);
                    }

                    const nameInput = this.getPropertyField(form, mapping.name);
                    if (nameInput instanceof HTMLInputElement || nameInput instanceof HTMLTextAreaElement) {
                        this.ensureNameHint(nameInput);
                    }

                    const kppInput = this.getPropertyField(form, mapping.kpp);
                    if (kppInput instanceof HTMLInputElement || kppInput instanceof HTMLTextAreaElement) {
                        this.ensureHint(kppInput);
                        this.setHint(kppInput, messages.kppIntro);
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
            hint.textContent = messages.innIntro;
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
            Object.values(mappings).forEach((mapping) => {
                // Сбрасываем ручную защиту для всех реквизитов, включая КПП,
                // ОГРН и адрес: Bitrix может переиспользовать DOM-поля при смене типа.
                Object.values(mapping).forEach((propertyId) => {
                    const field = this.getPropertyField(form, propertyId);
                    if (field) {
                        this.manuallyEditedFields.delete(field);
                    }
                });

                [
                    { propertyId: mapping.inn, type: 'inn' },
                    { propertyId: mapping.name, type: 'name' },
                    { propertyId: mapping.kpp, type: 'kpp' }
                ].forEach(({ propertyId, type }) => {
                    if (!propertyId) {
                        return;
                    }

                    const input = this.getPropertyField(form, propertyId);
                    if (!input) {
                        return;
                    }

                    const timerMap = type === 'inn' ? this.timers : (type === 'name' ? this.nameTimers : this.kppTimers);
                    const requestMap = type === 'inn' ? this.requests : (type === 'name' ? this.nameRequests : this.kppRequests);
                    const timer = timerMap.get(input);

                    if (timer) {
                        clearTimeout(timer);
                        timerMap.delete(input);
                    }

                    requestMap.set(input, (requestMap.get(input) || 0) + 1);
                    input.style.opacity = '1';

                    // После смены типа плательщика прежние ручные правки
                    // не должны блокировать заполнение полей нового типа.
                    this.manuallyEditedFields.delete(input);

                    if (type === 'inn') {
                        this.lastValues.delete(input);
                        this.setHint(input, messages.innIntro);
                    } else if (type === 'name') {
                        this.removeSuggestions(input);
                        this.setNameHint(input, messages.nameIntro);
                    } else {
                        this.lastKppValues.delete(input);
                        this.removeSuggestions(input);
                        this.setHint(input, messages.kppIntro);
                    }
                });
            });
        },

        getFormMapping: function (form) {
            const personTypeId = this.getPersonTypeId(form);
            if (personTypeId) {
                return Object.prototype.hasOwnProperty.call(mappings, personTypeId)
                    ? mappings[personTypeId]
                    : null;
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

        ensureNameHint: function (input) {
            if (!input.parentNode || input.parentNode.querySelector('.cm-innfill-name-hint')) {
                return;
            }

            const hint = document.createElement('div');
            hint.className = 'cm-innfill-name-hint';
            hint.setAttribute('aria-live', 'polite');
            hint.style.cssText = 'font-size:12px; line-height:1.4; margin-top:4px; color:#6b7280;';
            hint.textContent = messages.nameIntro;
            input.parentNode.insertBefore(hint, input.nextSibling);
        },

        setNameHint: function (input, text, color) {
            this.ensureNameHint(input);
            const hint = input.parentNode
                ? input.parentNode.querySelector('.cm-innfill-name-hint')
                : null;

            if (hint) {
                hint.textContent = text;
                hint.style.color = color || '#6b7280';
                hint.style.fontWeight = color ? '600' : '400';
            }
        },

        isNameField: function (input, form, mapping) {
            return Boolean(mapping.name) && this.getPropertyField(form, mapping.name) === input;
        },

        handleNameInput: function (input, form, mapping) {
            const query = input.value.trim();
            const previousTimer = this.nameTimers.get(input);
            if (previousTimer) {
                clearTimeout(previousTimer);
            }

            const requestId = (this.nameRequests.get(input) || 0) + 1;
            this.nameRequests.set(input, requestId);
            this.removeSuggestions(input);

            if (query.length < 3) {
                this.setNameHint(
                    input,
                    query === ''
                        ? messages.nameIntro
                        : (messages.nameMinChars || 'Введите ещё #COUNT# символа для поиска.').replace('#COUNT#', 3 - query.length)
                );
                return;
            }

            this.setNameHint(input, messages.nameSearching);

            const timer = setTimeout(() => {
                BX.ajax.runAction('codematrix:innfill.Dadata.suggestByName', {
                    data: { query: query }
                }).then((response) => {
                    if (this.nameRequests.get(input) !== requestId
                        || input.value.trim() !== query
                        || !form.contains(input)
                        || this.getFormMapping(form) !== mapping) {
                        return;
                    }

                    const payload = response.data || {};
                    if (payload.status !== 'ok') {
                        this.setNameHint(input, payload.message || messages.searchFailed, '#d32f2f');
                        return;
                    }

                    const suggestions = payload.suggestions || [];
                    this.renderSuggestions(input, form, mapping, suggestions);
                    this.setNameHint(
                        input,
                        suggestions.length ? messages.chooseCompany : messages.noCompanies
                    );
                }).catch(() => {
                    if (this.nameRequests.get(input) === requestId
                        && input.value.trim() === query
                        && form.contains(input)
                        && this.getFormMapping(form) === mapping
                        && this.isNameField(input, form, mapping)) {
                        this.setNameHint(input, messages.suggestionFailed, '#d32f2f');
                    }
                    // Ошибка устаревшего запроса не должна менять состояние формы.
                    // Ошибка подсказок не должна мешать ручному заполнению формы.
                });
            }, 350);

            this.nameTimers.set(input, timer);
        },

        renderSuggestions: function (input, form, mapping, suggestions) {
            this.removeSuggestions(input);
            if (!suggestions.length || !input.parentNode) {
                return;
            }

            const list = document.createElement('div');
            list.className = 'cm-innfill-suggestions';
            list.setAttribute('role', 'listbox');
            list.style.cssText = 'position:relative; z-index:20; margin-top:4px; border:1px solid #d5d9dd; border-radius:4px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,.12); overflow:hidden;';

            suggestions.forEach((company) => {
                const option = document.createElement('button');
                option.type = 'button';
                option.setAttribute('role', 'option');
                option.style.cssText = 'display:block; width:100%; padding:9px 12px; border:0; border-bottom:1px solid #edf0f2; background:#fff; color:#333; text-align:left; cursor:pointer; font:inherit;';
                const companyName = typeof company.name === 'string' ? company.name : '';
                const companyInn = typeof company.inn === 'string' || typeof company.inn === 'number'
                    ? String(company.inn)
                    : '';
                option.textContent = companyName + (companyInn ? ' ИНН ' + companyInn : '');
                option.addEventListener('mouseenter', () => {
                    option.style.background = '#f5f7f8';
                });
                option.addEventListener('mouseleave', () => {
                    option.style.background = '#fff';
                });
                option.addEventListener('mousedown', (event) => {
                    event.preventDefault();
                });
                option.addEventListener('click', () => {
                    if (!form.contains(input) || this.getFormMapping(form) !== mapping) {
                        return;
                    }

                    const selectingByInn = this.isInnField(input, form, mapping);
                    const selectingByKpp = this.isKppField(input, form, mapping);
                    const nameInput = this.getPropertyField(form, mapping.name);
                    const innInput = this.getPropertyField(form, mapping.inn);
                    if (selectingByInn) {
                        this.requests.set(input, (this.requests.get(input) || 0) + 1);
                    }
                    if (selectingByKpp) {
                        this.kppRequests.set(input, (this.kppRequests.get(input) || 0) + 1);
                    }
                    if (nameInput) {
                        this.nameRequests.set(nameInput, (this.nameRequests.get(nameInput) || 0) + 1);
                    }
                    this.removeSuggestions(input);
                    if (nameInput && nameInput !== input) {
                        this.removeSuggestions(nameInput);
                    }

                    // Явный выбор организации отменяет незавершённый поиск по КПП.
                    const kppInput = this.getPropertyField(form, mapping.kpp);
                    if (kppInput) {
                        const kppTimer = this.kppTimers.get(kppInput);
                        if (kppTimer) {
                            clearTimeout(kppTimer);
                            this.kppTimers.delete(kppInput);
                        }
                        this.kppRequests.set(kppInput, (this.kppRequests.get(kppInput) || 0) + 1);
                        this.lastKppValues.delete(kppInput);
                    }

                    // Явный выбор организации отменяет любой незавершённый поиск по ИНН.
                    if (innInput) {
                        const innTimer = this.timers.get(innInput);
                        if (innTimer) {
                            clearTimeout(innTimer);
                            this.timers.delete(innInput);
                        }
                        this.requests.set(innInput, (this.requests.get(innInput) || 0) + 1);
                        innInput.style.opacity = '1';
                        this.lastValues.delete(innInput);
                    }

                    // Явный выбор организации подтверждает, что реквизиты должны
                    // соответствовать именно ей. Снимаем защиту ручного ввода
                    // со всех сопоставленных полей перед заполнением.
                    Object.values(mapping).forEach((propertyId) => {
                        const field = this.getPropertyField(form, propertyId);
                        if (field) {
                            this.manuallyEditedFields.delete(field);
                        }
                    });

                    this.fillOrderFields(company, input, form, mapping, selectingByKpp ? 'kpp' : (selectingByInn ? null : 'name'));

                    if (!selectingByInn && !selectingByKpp) {
                        input.value = company.name;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }

                    const selectedMessage = (messages.selectedCompany || '✓ Выбрана организация: #NAME#')
                        .replace('#NAME#', company.name);
                    if (nameInput) {
                        this.setNameHint(nameInput, selectedMessage, '#2e7d32');
                    }
                    if (innInput) {
                        this.setHint(innInput, selectedMessage, '#2e7d32');
                    }
                    const kppInput = this.getPropertyField(form, mapping.kpp);
                    if (kppInput) {
                        this.setHint(kppInput, selectedMessage, '#2e7d32');
                    }
                });

                list.appendChild(option);
            });

            input.parentNode.insertBefore(list, input.nextSibling);
        },

        removeSuggestions: function (input) {
            if (!input.parentNode) {
                return;
            }

            const list = input.parentNode.querySelector('.cm-innfill-suggestions');
            if (list) {
                list.remove();
            }
        },

        isInnField: function (input, form, mapping) {
            return this.getPropertyField(form, mapping.inn) === input;
        },

        isKppField: function (input, form, mapping) {
            return Boolean(mapping.kpp) && this.getPropertyField(form, mapping.kpp) === input;
        },

        handleKppInput: function (input, form, mapping) {
            const kpp = input.value.replace(/\D/g, '');
            const previousTimer = this.kppTimers.get(input);
            if (previousTimer) {
                clearTimeout(previousTimer);
                this.kppTimers.delete(input);
            }

            const requestId = (this.kppRequests.get(input) || 0) + 1;
            this.kppRequests.set(input, requestId);
            this.removeSuggestions(input);

            if (!kpp) {
                this.lastKppValues.delete(input);
                this.setHint(input, messages.kppIntro);
                return;
            }

            if (!/^\d{9}$/.test(kpp)) {
                this.setHint(input, messages.kppLength, '#d32f2f');
                return;
            }

            const innInput = this.getPropertyField(form, mapping.inn);
            const inn = innInput ? innInput.value.replace(/\D/g, '') : '';
            if (!this.isValidInnLength(inn)) {
                this.setHint(input, messages.kppNeedInn);
                return;
            }

            if (this.lastKppValues.get(input) === kpp) {
                return;
            }
            this.lastKppValues.set(input, kpp);

            // КПП уточняет подразделение уже найденной по ИНН организации.
            // Отменяем конкурирующие запросы и разрешаем обновить реквизиты.
            const innTimer = this.timers.get(innInput);
            if (innTimer) {
                clearTimeout(innTimer);
                this.timers.delete(innInput);
            }
            this.requests.set(innInput, (this.requests.get(innInput) || 0) + 1);
            const nameInput = this.getPropertyField(form, mapping.name);
            if (nameInput) {
                const nameTimer = this.nameTimers.get(nameInput);
                if (nameTimer) {
                    clearTimeout(nameTimer);
                    this.nameTimers.delete(nameInput);
                }
                this.nameRequests.set(nameInput, (this.nameRequests.get(nameInput) || 0) + 1);
                this.removeSuggestions(nameInput);
            }
            Object.values(mapping).forEach((propertyId) => {
                const field = this.getPropertyField(form, propertyId);
                if (field) {
                    this.manuallyEditedFields.delete(field);
                }
            });

            this.setHint(input, messages.checkingKpp);
            const timer = setTimeout(() => {
                this.fetchCompanyData(inn, input, form, mapping, kpp);
            }, 450);
            this.kppTimers.set(input, timer);
        },

        isValidInnLength: function (inn) {
            return /^\d{10}$/.test(inn) || /^\d{12}$/.test(inn);
        },

        fetchCompanyData: function (inn, sourceInput, form, mapping, kpp = '') {
            const selectingByKpp = this.isKppField(sourceInput, form, mapping);
            const requestMap = selectingByKpp ? this.kppRequests : this.requests;
            const requestId = (requestMap.get(sourceInput) || 0) + 1;
            requestMap.set(sourceInput, requestId);
            sourceInput.style.opacity = '0.6';

            const sourceFieldName = selectingByKpp ? 'kpp' : 'inn';
            const isCurrentRequest = () => {
                if (requestMap.get(sourceInput) !== requestId
                    || !form.contains(sourceInput)
                    || this.getFormMapping(form) !== mapping) {
                    return false;
                }

                if (selectingByKpp) {
                    const innInput = this.getPropertyField(form, mapping.inn);
                    return this.isKppField(sourceInput, form, mapping)
                        && sourceInput.value.replace(/\D/g, '') === kpp
                        && Boolean(innInput)
                        && innInput.value.replace(/\D/g, '') === inn;
                }

                return this.isInnField(sourceInput, form, mapping)
                    && sourceInput.value.replace(/\D/g, '') === inn;
            };

            const requestData = { inn: inn };
            if (kpp !== '') {
                requestData.kpp = kpp;
            }

            BX.ajax.runAction('codematrix:innfill.Dadata.findByInn', {
                data: requestData
            }).then((response) => {
                if (!isCurrentRequest()) {
                    return;
                }

                sourceInput.style.opacity = '1';

                if (response.data && response.data.status === 'multiple'
                    && Array.isArray(response.data.suggestions)
                    && response.data.suggestions.length > 1) {
                    this.renderSuggestions(sourceInput, form, mapping, response.data.suggestions);
                    this.setHint(sourceInput, messages.chooseCompany);
                    const nameInput = this.getPropertyField(form, mapping.name);
                    if (nameInput) {
                        this.setNameHint(nameInput, messages.chooseCompany);
                    }
                } else if (response.data && response.data.status === 'ok' && response.data.data) {
                    this.fillOrderFields(response.data.data, sourceInput, form, mapping, sourceFieldName);
                    const selectedMessage = (messages.selectedCompany || '✓ Выбрана организация: #NAME#')
                        .replace('#NAME#', response.data.data.name);
                    this.setHint(sourceInput, selectedMessage, '#2e7d32');
                    const nameInput = this.getPropertyField(form, mapping.name);
                    const innInput = this.getPropertyField(form, mapping.inn);
                    const kppInput = this.getPropertyField(form, mapping.kpp);
                    if (nameInput) {
                        this.setNameHint(nameInput, selectedMessage, '#2e7d32');
                    }
                    if (innInput && innInput !== sourceInput) {
                        this.setHint(innInput, selectedMessage, '#2e7d32');
                    }
                    if (kppInput && kppInput !== sourceInput) {
                        this.setHint(kppInput, selectedMessage, '#2e7d32');
                    }
                } else if (response.data && response.data.status === 'not_found') {
                    // Не оставляем реквизиты предыдущей организации при отсутствии
                    // точного совпадения ИНН/КПП. Введённый пользователем идентификатор сохраняем.
                    this.fillOrderFields({
                        name: '',
                        address: '',
                        kpp: '',
                        ogrn: ''
                    }, sourceInput, form, mapping, sourceFieldName);
                    this.setHint(
                        sourceInput,
                        selectingByKpp ? messages.kppNotFound : messages.innNotFound,
                        '#d32f2f'
                    );
                    const nameInput = this.getPropertyField(form, mapping.name);
                    if (nameInput) {
                        this.setNameHint(nameInput, selectingByKpp ? messages.kppNotFound : messages.innNotFound, '#d32f2f');
                    }
                } else if (response.data && response.data.message) {
                    if (!selectingByKpp) {
                        this.lastValues.delete(sourceInput);
                    } else {
                        this.lastKppValues.delete(sourceInput);
                    }
                    this.setHint(sourceInput, response.data.message, '#d32f2f');
                    const nameInput = this.getPropertyField(form, mapping.name);
                    if (nameInput) {
                        this.setNameHint(nameInput, messages.searchFailed, '#d32f2f');
                    }
                }
            }).catch(() => {
                if (isCurrentRequest()) {
                    if (!selectingByKpp) {
                        this.lastValues.delete(sourceInput);
                    } else {
                        this.lastKppValues.delete(sourceInput);
                    }
                    sourceInput.style.opacity = '1';
                    this.setHint(sourceInput, messages.dataFailed, '#d32f2f');
                    const nameInput = this.getPropertyField(form, mapping.name);
                    if (nameInput) {
                        this.setNameHint(nameInput, messages.dataFailed, '#d32f2f');
                    }
                }
            });
        },

        fillOrderFields: function (companyData, sourceInput, form, mapping, sourceFieldName) {
            Object.keys(mapping).forEach((fieldName) => {
                if (fieldName === sourceFieldName
                    || !Object.prototype.hasOwnProperty.call(companyData, fieldName)) {
                    return;
                }

                const field = this.getPropertyField(form, mapping[fieldName]);
                if (!field || field.disabled || field.readOnly || this.manuallyEditedFields.has(field)) {
                    return;
                }

                // Пустое значение из DaData тоже значимо: при смене компании
                // очищаем реквизит предыдущей организации, если новый ответ его не содержит.
                const value = companyData[fieldName] === null || companyData[fieldName] === undefined
                    ? ''
                    : String(companyData[fieldName]);
                field.value = value;
                if (!(sourceFieldName === 'name' && fieldName === 'inn')) {
                    field.dispatchEvent(new Event('input', { bubbles: true }));
                }
                field.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
    };

    const initialize = function () {
        CodeMatrixInnFill.init();
    };

    // Не зависим от очереди BX.ready: ошибка стороннего обработчика Bitrix
    // не должна блокировать инициализацию автозаполнения.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize, { once: true });
    } else {
        initialize();
    }
})();
