'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const sourcePath = 'install/js/codematrix/innfill/script.js';
let source = fs.readFileSync(sourcePath, 'utf8');
const injectionPoint = '    const initialize = function () {';

assert.ok(source.includes(injectionPoint), 'JavaScript test hook must exist');
source = source.replace(
    injectionPoint,
    '    window.__CodeMatrixInnFill = CodeMatrixInnFill;\n\n' + injectionPoint
);

const listeners = {};
const scheduled = [];
const document = {
    readyState: 'loading',
    addEventListener(name, callback) {
        listeners[name] = callback;
    },
    querySelectorAll() {
        return [];
    }
};

class FakeInput {
    constructor(value = '') {
        this.value = value;
        this.style = {};
        this.parentNode = {};
    }

    closest(selector) {
        return selector === 'form' ? this.form : null;
    }

    dispatchEvent(event) {
        this.lastDispatchedEvent = event;
        return true;
    }
}

class FakeTextArea extends FakeInput {}
class FakeSelect extends FakeInput {}

const window = {
    CodeMatrixInnFillConfig: {
        mappings: {
            '1': { inn: 10, name: 11 }
        }
    }
};

const context = {
    window,
    document,
    HTMLInputElement: FakeInput,
    HTMLTextAreaElement: FakeTextArea,
    HTMLSelectElement: FakeSelect,
    Event: class {
        constructor(type, options) {
            this.type = type;
            this.bubbles = Boolean(options && options.bubbles);
        }
    },
    setTimeout(callback) {
        scheduled.push(callback);
        return scheduled.length;
    },
    clearTimeout() {},
    console
};

vm.runInNewContext(source, context, { filename: sourcePath });

const api = window.__CodeMatrixInnFill;
assert.ok(api, 'module API should be available to the test harness');

const mapping = window.CodeMatrixInnFillConfig.mappings['1'];
const originalGetPropertyField = api.getPropertyField;
const originalIsNameField = api.isNameField;
const originalIsInnField = api.isInnField;
const originalGetFormMapping = api.getFormMapping;
const form = {
    contains() {
        return true;
    },
    querySelector() {
        return null;
    }
};

api.getFormMapping = () => mapping;
api.ensureHint = () => {};
api.setHint = () => {};
api.setNameHint = () => {};
api.removeSuggestions = () => {};
api.isNameField = () => false;
api.isInnField = () => true;
api.init();

// Выбор сопоставления должен учитывать выбранный тип плательщика в текущей форме.
const secondPayerMapping = { inn: 20, name: 21 };
window.CodeMatrixInnFillConfig.mappings['2'] = secondPayerMapping;
const secondPayerForm = {
    querySelector(selector) {
        return selector === 'select[name="PERSON_TYPE"]' ? { value: '2' } : null;
    }
};
assert.equal(
    originalGetFormMapping.call(api, secondPayerForm),
    secondPayerMapping,
    'selected payer type should use its own property mapping'
);
const unknownPayerForm = {
    querySelector(selector) {
        return selector === 'select[name="PERSON_TYPE"]' ? { value: '99' } : null;
    }
};
assert.equal(
    originalGetFormMapping.call(api, unknownPayerForm),
    null,
    'unknown payer type must not fall back to another payer mapping'
);
assert.equal(
    originalGetFormMapping.call(api, { querySelector() { return null; } }),
    null,
    'form without selected payer type must not guess when several mappings exist'
);
delete window.CodeMatrixInnFillConfig.mappings['2'];

const originalFetchCompanyData = api.fetchCompanyData;
const innInput = new FakeInput('770-708-3893');
innInput.form = form;
let normalizedInn = null;
api.fetchCompanyData = (inn) => {
    normalizedInn = inn;
};

listeners.input({ target: innInput, isTrusted: true });
assert.equal(scheduled.length, 1, 'valid-length INN should schedule a lookup');
scheduled.shift()();
assert.equal(normalizedInn, '7707083893', 'input handler should send digits only');
api.fetchCompanyData = originalFetchCompanyData;

// Штатная разметка sale.order.ajax: поле не имеет name,
// идентификатор свойства задан на внешнем контейнере data-property-id-row.
const rowInnInput = new FakeInput('7707083893');
const rowNameInput = new FakeInput('');
const rowForm = {
    contains(element) {
        return element === rowInnInput || element === rowNameInput;
    },
    querySelector(selector) {
        return null;
    },
    querySelectorAll(selector) {
        const match = selector.match(/data-property-id-row="(\d+)"/);
        if (!match) {
            return [];
        }

        const fields = {
            10: rowInnInput,
            11: rowNameInput
        };
        const field = fields[match[1]];
        if (!field) {
            return [];
        }

        // Первая копия свойства — скрытая, без элемента формы.
        const hiddenRow = {
            querySelectorAll() {
                return [];
            }
        };
        // Вторая копия — активное поле, у которого атрибут name удалён.
        const activeRow = {
            querySelectorAll(innerSelector) {
                return innerSelector === 'input, textarea, select' ? [field] : [];
            }
        };

        return [hiddenRow, activeRow];
    }
};
rowInnInput.form = rowForm;
rowNameInput.form = rowForm;

api.getPropertyField = originalGetPropertyField;
api.isNameField = originalIsNameField;
api.isInnField = originalIsInnField;
let rowLookupInn = null;
const fetchCompanyDataBeforeRowTest = api.fetchCompanyData;
api.fetchCompanyData = (inn, input, currentForm, currentMapping) => {
    rowLookupInn = inn;
    assert.equal(input, rowInnInput, 'row-based lookup should use the INN input without a name attribute');
    assert.equal(currentForm, rowForm, 'row-based lookup should stay within the current form');
    assert.equal(currentMapping, mapping, 'row-based lookup should use the configured payer mapping');
};
listeners.input({ target: rowInnInput, isTrusted: true });
assert.equal(scheduled.length, 1, 'data-property-id-row without name should schedule an INN lookup');
scheduled.shift()();
assert.equal(rowLookupInn, '7707083893', 'data-property-id-row should start the INN lookup');
api.fetchCompanyData = fetchCompanyDataBeforeRowTest;
api.getPropertyField = originalGetPropertyField;

// Пользовательская разметка может задавать ID свойства непосредственно на поле
// или контейнере через data-property-id, без ORDER_PROP_ID и data-property-id-row.
const dataAttributeInnInput = new FakeInput('500100732259');
const dataAttributeContainer = {
    querySelectorAll(selector) {
        return selector === 'input, textarea, select' ? [dataAttributeInnInput] : [];
    }
};
const dataAttributeForm = {
    contains(element) {
        return element === dataAttributeInnInput;
    },
    querySelector() {
        return null;
    },
    querySelectorAll(selector) {
        const match = selector.match(/data-property-id="(\d+)"/);
        return match && match[1] === '10' ? [dataAttributeContainer] : [];
    }
};
dataAttributeInnInput.form = dataAttributeForm;
let dataAttributeLookupInn = null;
const fetchCompanyDataBeforeDataAttributeTest = api.fetchCompanyData;
api.fetchCompanyData = (inn, input, currentForm, currentMapping) => {
    dataAttributeLookupInn = inn;
    assert.equal(input, dataAttributeInnInput, 'data-property-id lookup should use the mapped field without a name');
    assert.equal(currentForm, dataAttributeForm, 'data-property-id lookup should stay within the current form');
    assert.equal(currentMapping, mapping, 'data-property-id lookup should use the configured payer mapping');
};
listeners.input({ target: dataAttributeInnInput, isTrusted: true });
assert.equal(scheduled.length, 1, 'data-property-id without name should schedule an INN lookup');
scheduled.shift()();
assert.equal(dataAttributeLookupInn, '500100732259', 'data-property-id should start the INN lookup');
api.fetchCompanyData = fetchCompanyDataBeforeDataAttributeTest;

// Тот же контракт поддерживается, когда data-property-id стоит непосредственно на input.
const directDataAttributeInput = new FakeInput('500100732259');
const directDataAttributeForm = {
    querySelector() {
        return null;
    },
    querySelectorAll(selector) {
        return selector.includes('[data-property-id="10"]') ? [directDataAttributeInput] : [];
    }
};
assert.equal(
    originalGetPropertyField(directDataAttributeForm, 10),
    directDataAttributeInput,
    'data-property-id on the input itself should resolve the mapped field'
);

assert.equal(api.isValidInnLength('7707083893'), true, '10-digit INN should pass length check');
assert.equal(api.isValidInnLength('500100732259'), true, '12-digit INN should pass length check');
assert.equal(api.isValidInnLength('770708389'), false, '9-digit value should fail length check');
assert.equal(api.isValidInnLength('12345678901'), false, '11-digit value should fail length check');

assert.equal(api.isValidInnLength('7707083893abc'), false, 'non-digit value should fail length check');

// Изменение КПП вручную не запускает поиск: КПП берётся из выбранного
// варианта организации, который DaData возвращает при поиске по ИНН.
mapping.kpp = 12;
const kppInnInput = new FakeInput('7707083893');
const kppFieldInput = new FakeInput('');
const kppNameInput = new FakeInput('');
api.getPropertyField = (currentForm, propertyId) => ({
    10: kppInnInput,
    11: kppNameInput,
    12: kppFieldInput
}[propertyId] || null);
api.isInnField = (input) => input === kppInnInput;
api.isNameField = (input) => input === kppNameInput;
const scheduledBeforeKppInput = scheduled.length;
listeners.input({ target: kppFieldInput, isTrusted: true });
assert.equal(
    scheduled.length,
    scheduledBeforeKppInput,
    'manual KPP input must not trigger a separate DaData lookup'
);
api.isInnField = () => true;

let requestedAction = null;
let requestedOptions = null;
context.BX = {
    ajax: {
        runAction(action, options) {
            requestedAction = action;
            requestedOptions = options;
            return {
                then() {
                    return { catch() {} };
                }
            };
        }
    }
};

const requestInput = new FakeInput('7707083893');
requestInput.form = form;
api.getPropertyField = (currentForm, propertyId) => propertyId === mapping.kpp ? kppFieldInput : requestInput;
api.fetchCompanyData('7707083893', requestInput, form, mapping);

assert.equal(requestedAction, 'codematrix:innfill.Dadata.findByInn');
assert.deepEqual(JSON.parse(JSON.stringify(requestedOptions)), {
    data: { inn: '7707083893' }
}, 'findByInn should send the INN in the expected payload');

requestedAction = null;
requestedOptions = null;
const nameInput = new FakeInput('  ООО Ромашка  ');
nameInput.form = form;
api.handleNameInput(nameInput, form, mapping);
assert.equal(scheduled.length, 1, 'company name with at least three characters should schedule a search');
scheduled.shift()();

assert.equal(requestedAction, 'codematrix:innfill.Dadata.suggestByName');
assert.deepEqual(JSON.parse(JSON.stringify(requestedOptions)), {
    data: { query: 'ООО Ромашка' }
}, 'suggestByName should send a trimmed query');

requestedAction = null;
requestedOptions = null;
const shortNameInput = new FakeInput(' Ро ');
shortNameInput.form = form;
api.handleNameInput(shortNameInput, form, mapping);
assert.equal(scheduled.length, 0, 'short company name should not schedule a search');
assert.equal(requestedAction, null, 'short company name should not call the API');

// Синтетическое событие input от автозаполнения не должно запускать новый поиск.
const syntheticNameInput = new FakeInput('ООО Ромашка');
syntheticNameInput.form = form;
api.getPropertyField = (currentForm, propertyId) => propertyId === mapping.name
    ? syntheticNameInput
    : requestInput;
const scheduledBeforeSyntheticInput = scheduled.length;
listeners.input({ target: syntheticNameInput, isTrusted: false });
assert.equal(
    scheduled.length,
    scheduledBeforeSyntheticInput,
    'synthetic input events must not start additional DaData requests'
);



// Проверка выбора организации из подсказок и заполнения полей заказа.
(async () => {
class FakeElement {
    constructor(tagName) {
        this.tagName = tagName;
        this.children = [];
        this.listeners = {};
        this.attributes = {};
        this.style = {};
        this.parentNode = null;
        this.value = '';
        this.textContent = '';
    }

    setAttribute(name, value) {
        this.attributes[name] = value;
    }

    addEventListener(name, callback) {
        this.listeners[name] = callback;
    }

    appendChild(child) {
        child.parentNode = this;
        this.children.push(child);
        return child;
    }

    insertBefore(child, reference) {
        child.parentNode = this;
        const index = reference ? this.children.indexOf(reference) : -1;
        if (index < 0) {
            this.children.push(child);
        } else {
            this.children.splice(index, 0, child);
        }
        return child;
    }

    querySelector(selector) {
        if (selector.startsWith('.')) {
            return this.children.find((child) => child.className === selector.slice(1)) || null;
        }
        return null;
    }

    remove() {
        if (!this.parentNode) {
            return;
        }
        const index = this.parentNode.children.indexOf(this);
        if (index >= 0) {
            this.parentNode.children.splice(index, 1);
        }
        this.parentNode = null;
    }

    dispatchEvent(event) {
        this.lastDispatchedEvent = event;
        return true;
    }
}

document.createElement = (tagName) => new FakeElement(tagName);

api.removeSuggestions = function (input) {
    if (!input.parentNode || typeof input.parentNode.querySelector !== 'function') {
        return;
    }
    const list = input.parentNode.querySelector('.cm-innfill-suggestions');
    if (list) {
        list.remove();
    }
};

const orderFields = {
    10: new FakeInput('7707083893'),
    11: new FakeInput(''),
    12: new FakeInput(''),
    13: new FakeInput(''),
    14: new FakeInput('')
};
mapping.address = 12;
mapping.kpp = 13;
mapping.ogrn = 14;

const selectedNameInput = orderFields[11];
const selectedInnInput = orderFields[10];
const selectedAddressInput = orderFields[12];
const selectedKppInput = orderFields[13];
const selectedOgrnInput = orderFields[14];
selectedInnInput.form = form;
selectedNameInput.form = form;
selectedAddressInput.form = form;
selectedKppInput.form = form;
selectedOgrnInput.form = form;
const suggestionsParent = new FakeElement('div');
selectedNameInput.parentNode = suggestionsParent;
selectedNameInput.value = 'ООО Ромашка';
form.contains = (element) => Object.values(orderFields).includes(element);

api.getPropertyField = (currentForm, propertyId) => orderFields[propertyId] || null;
api.setNameHint = (input, message) => {
    input.lastHint = message;
};
api.isInnField = (input) => input === selectedInnInput;
api.fillOrderFields = api.fillOrderFields.bind(api);

api.renderSuggestions(selectedNameInput, form, mapping, [{
    name: 'ООО Ромашка',
    inn: '7707083893',
    address: 'Москва',
    kpp: '770701001',
    ogrn: '1027700132195'
}]);

const suggestionsList = suggestionsParent.querySelector('.cm-innfill-suggestions');
assert.ok(suggestionsList, 'company suggestions should be rendered');
assert.equal(suggestionsList.children.length, 1, 'one company should produce one suggestion');
suggestionsList.children[0].listeners.click({
    preventDefault() {}
});

assert.equal(selectedNameInput.value, 'ООО Ромашка', 'selection should populate company name');
assert.equal(selectedInnInput.value, '7707083893', 'selection should populate INN');
assert.equal(selectedAddressInput.value, 'Москва', 'selection should populate address');
assert.equal(selectedKppInput.value, '770701001', 'selection should populate KPP');
assert.equal(selectedOgrnInput.value, '1027700132195', 'selection should populate OGRN');

// Повторный явный выбор другой организации должен обновить все реквизиты,
// даже если КПП ранее редактировался вручную, и обновить подсказки обоих полей.
[selectedNameInput, selectedInnInput, selectedAddressInput, selectedKppInput, selectedOgrnInput]
    .forEach((field) => api.manuallyEditedFields.add(field));
api.timers.set(selectedInnInput, 987);
const pendingInnRequestId = api.requests.get(selectedInnInput) || 0;
selectedNameInput.lastHint = '✓ Выбрана организация: АО "ТБАНК"';
selectedInnInput.lastHint = '✓ Реквизиты заполнены: АО "ТБАНК"';
api.setNameHint = (input, message) => {
    input.lastHint = message;
};
api.setHint = (input, message) => {
    input.lastHint = message;
};
api.renderSuggestions(selectedNameInput, form, mapping, [{
    name: 'ООО Новая организация',
    inn: '500100732259',
    address: '',
    kpp: '780101001',
    ogrn: ''
}]);
const secondSuggestionsList = suggestionsParent.querySelector('.cm-innfill-suggestions');
assert.ok(secondSuggestionsList, 'new company suggestions should be rendered');
secondSuggestionsList.children[0].listeners.click({
    preventDefault() {}
});
assert.equal(selectedNameInput.value, 'ООО Новая организация', 'new selection should replace company name');
assert.equal(selectedInnInput.value, '500100732259', 'new selection should replace INN');
assert.equal(selectedKppInput.value, '780101001', 'explicit selection should replace previously edited KPP');
assert.equal(selectedAddressInput.value, '', 'selection should clear the previous address when DaData returns an empty value');
assert.equal(selectedOgrnInput.value, '', 'selection should clear the previous OGRN when DaData returns an empty value');
assert.ok(api.requests.get(selectedInnInput) > pendingInnRequestId, 'explicit selection should invalidate a pending INN lookup');
assert.equal(api.timers.has(selectedInnInput), false, 'explicit selection should clear a pending INN timer');
assert.match(selectedNameInput.lastHint, /ООО Новая организация/, 'name hint should show the newly selected company');
assert.match(selectedInnInput.lastHint, /ООО Новая организация/, 'INN hint should show the newly selected company');

// Повторный поиск по ИНН должен снова разрешать заполнение названия,
// даже если пользователь ранее редактировал его вручную.
const manuallyEditedName = selectedNameInput;
manuallyEditedName.value = 'Название вручную';
api.manuallyEditedFields.add(manuallyEditedName);
api.getPropertyField = (currentForm, propertyId) => orderFields[propertyId] || null;
api.isNameField = (input, currentForm, currentMapping) => input === orderFields[currentMapping.name];
api.isInnField = (input, currentForm, currentMapping) => input === orderFields[currentMapping.inn];
const previousNameRequestId = api.nameRequests.get(manuallyEditedName) || 0;
api.nameTimers.set(manuallyEditedName, 654);
listeners.input({ target: selectedInnInput, isTrusted: true });
assert.equal(api.manuallyEditedFields.has(manuallyEditedName), false, 'new INN lookup should release the company name for autofill');
assert.ok(api.nameRequests.get(manuallyEditedName) > previousNameRequestId, 'INN input should invalidate pending name suggestions');
assert.equal(api.nameTimers.has(manuallyEditedName), false, 'INN input should clear the pending name timer');

// Повторный поиск по названию должен снова разрешать заполнение ИНН,
// даже если пользователь ранее редактировал его вручную.
api.manuallyEditedFields.add(selectedInnInput);
const previousInnRequestId = api.requests.get(selectedInnInput) || 0;
api.timers.set(selectedInnInput, 321);
listeners.input({ target: selectedNameInput, isTrusted: true });
assert.equal(api.manuallyEditedFields.has(selectedInnInput), false, 'new name lookup should release the INN for autofill');
assert.ok(api.requests.get(selectedInnInput) > previousInnRequestId, 'name input should invalidate pending INN responses');
assert.equal(api.timers.has(selectedInnInput), false, 'name input should clear the pending INN timer');
scheduled.length = 0;

// Несколько циклов ручного изменения названия и повторного ввода того же ИНН.
// Каждый новый ручной ввод названия должен сбрасывать дедупликацию ИНН-поиска.
const originalHandleNameInput = api.handleNameInput;
api.handleNameInput = () => {};
for (let attempt = 1; attempt <= 4; attempt += 1) {
    selectedNameInput.value = 'Название вручную ' + attempt;
    listeners.input({ target: selectedNameInput, isTrusted: true });
    assert.equal(
        api.lastValues.has(selectedInnInput),
        false,
        'manual company name edit #' + attempt + ' should clear the cached INN'
    );

    selectedInnInput.value = '7707083893';
    const scheduledBeforeRetry = scheduled.length;
    listeners.input({ target: selectedInnInput, isTrusted: true });
    assert.equal(
        scheduled.length,
        scheduledBeforeRetry + 1,
        're-entering the same INN after manual name edit #' + attempt + ' should schedule a lookup'
    );
    scheduled.length = 0;
}
api.handleNameInput = originalHandleNameInput;

// Ручной ввод в реквизит не должен быть перезаписан последующим автозаполнением.
const manuallyEditedAddress = new FakeInput('Адрес, введённый вручную');
manuallyEditedAddress.form = form;
orderFields[12] = manuallyEditedAddress;
api.isInnField = () => false;
listeners.input({ target: manuallyEditedAddress, isTrusted: true });
assert.equal(api.manuallyEditedFields.has(manuallyEditedAddress), true, 'manual address must remain protected');
api.fillOrderFields({
    name: 'ООО Ромашка',
    inn: '7707083893',
    address: 'Адрес из DaData',
    kpp: '770701001',
    ogrn: '1027700132195'
}, selectedInnInput, form, mapping, 'inn');
assert.equal(manuallyEditedAddress.value, 'Адрес, введённый вручную', 'manual address must be preserved');
assert.equal(selectedKppInput.value, '770701001', 'untouched fields should still be autofilled');
assert.equal(selectedOgrnInput.value, '1027700132195', 'OGRN should be autofilled like other mapped fields');

// Ручная защита должна одинаково работать для названия, адреса, КПП и ОГРН.
selectedNameInput.value = 'Название вручную';
selectedKppInput.value = 'КПП вручную';
selectedOgrnInput.value = 'ОГРН вручную';
[ selectedNameInput, selectedKppInput, selectedOgrnInput, manuallyEditedAddress ]
    .forEach((field) => api.manuallyEditedFields.add(field));
api.fillOrderFields({
    name: 'ООО Автозаполнение',
    inn: '500100732259',
    address: 'Новый адрес',
    kpp: '780101001',
    ogrn: '1167847000000'
}, selectedInnInput, form, mapping, 'inn');
assert.equal(selectedNameInput.value, 'Название вручную', 'manual company name should be preserved');
assert.equal(manuallyEditedAddress.value, 'Адрес, введённый вручную', 'manual address should be preserved');
assert.equal(selectedKppInput.value, 'КПП вручную', 'manual KPP should be preserved');
assert.equal(selectedOgrnInput.value, 'ОГРН вручную', 'manual OGRN should be preserved');
[ selectedNameInput, selectedKppInput, selectedOgrnInput, manuallyEditedAddress ]
    .forEach((field) => api.manuallyEditedFields.delete(field));

// Ручная правка любого сопоставленного реквизита должна разрешать повторный
// поиск по тому же ИНН, а новый запрос снимает защиту со всех полей формы.
api.lastValues.set(selectedInnInput, '7707083893');
listeners.input({ target: manuallyEditedAddress, isTrusted: true });
assert.equal(
    api.lastValues.has(selectedInnInput),
    false,
    'manual edit of any mapped field should invalidate the cached INN lookup'
);
[selectedNameInput, selectedInnInput, manuallyEditedAddress, selectedKppInput, selectedOgrnInput]
    .forEach((field) => api.manuallyEditedFields.add(field));
api.isInnField = (input) => input === selectedInnInput;
api.isNameField = (input) => input === selectedNameInput;
selectedInnInput.value = '7707083893';
const scheduledBeforeManualRefresh = scheduled.length;
listeners.input({ target: selectedInnInput, isTrusted: true });
[selectedNameInput, selectedInnInput, manuallyEditedAddress, selectedKppInput, selectedOgrnInput]
    .forEach((field) => assert.equal(
        api.manuallyEditedFields.has(field),
        false,
        'a deliberate INN lookup should release manual protection for every mapped field'
    ));
assert.equal(
    api.lastValues.has(selectedInnInput),
    true,
    'the current INN should be cached after scheduling its lookup'
);
assert.equal(
    scheduled.length,
    scheduledBeforeManualRefresh + 1,
    'a deliberate INN lookup should be scheduled after manual edits'
);
scheduled.length = 0;

// Смена типа плательщика должна сбрасывать защиту ручных правок и таймеры
// для всех полей, сопоставленных в текущих настройках.
[selectedNameInput, selectedInnInput, manuallyEditedAddress, selectedKppInput, selectedOgrnInput]
    .forEach((field) => api.manuallyEditedFields.add(field));
api.timers.set(selectedInnInput, 111);
api.nameTimers.set(selectedNameInput, 222);
const oldInnRequest = api.requests.get(selectedInnInput) || 0;
const oldNameRequest = api.nameRequests.get(selectedNameInput) || 0;
api.invalidateFormRequests(form);
[selectedNameInput, selectedInnInput, manuallyEditedAddress, selectedKppInput, selectedOgrnInput]
    .forEach((field) => assert.equal(
        api.manuallyEditedFields.has(field),
        false,
        'payer type change should reset manual protection for every mapped field'
    ));
assert.equal(api.timers.has(selectedInnInput), false, 'payer type change should clear INN timer');
assert.equal(api.nameTimers.has(selectedNameInput), false, 'payer type change should clear name timer');
assert.ok(api.requests.get(selectedInnInput) > oldInnRequest, 'payer type change should invalidate INN response');
assert.ok(api.nameRequests.get(selectedNameInput) > oldNameRequest, 'payer type change should invalidate name response');
api.isInnField = () => true;
assert.equal(suggestionsParent.querySelector('.cm-innfill-suggestions'), null, 'selection should close suggestions');

// Проверка, что ответ поиска по ИНН, пришедший после нового ввода, игнорируется.
let resolveInnRequest;
context.BX.ajax.runAction = () => ({
    then(callback) {
        return {
            catch() {},
            resolve: callback
        };
    }
});
context.BX.ajax.runAction = (action, options) => {
    assert.equal(action, 'codematrix:innfill.Dadata.findByInn');
    assert.deepEqual(JSON.parse(JSON.stringify(options)), {
        data: { inn: '7707083893' }
    });
    return new Promise((resolve) => {
        resolveInnRequest = resolve;
    });
};

const staleInnInput = orderFields[10];
staleInnInput.value = '7707083893';
api.requests.set(staleInnInput, 0);
api.fetchCompanyData('7707083893', staleInnInput, form, mapping);
const oldInnRequestId = api.requests.get(staleInnInput);
staleInnInput.value = '500100732259';
api.requests.set(staleInnInput, oldInnRequestId + 1);
resolveInnRequest({
    data: {
        status: 'ok',
        data: {
            name: 'УСТАРЕВШАЯ КОМПАНИЯ',
            address: 'Старый адрес',
            kpp: '000000000'
        }
    }
});
await Promise.resolve();
await Promise.resolve();

assert.notEqual(selectedNameInput.value, 'УСТАРЕВШАЯ КОМПАНИЯ', 'stale INN response must not overwrite company name');
assert.notEqual(selectedAddressInput.value, 'Старый адрес', 'stale INN response must not overwrite order address');

// Полный успешный поиск по ИНН обновляет все пять реквизитов и обе подсказки.
api.manuallyEditedFields.delete(manuallyEditedAddress);
selectedInnInput.value = '500100732259';
context.BX.ajax.runAction = () => Promise.resolve({
    data: {
        status: 'ok',
        data: {
            name: 'ООО Проверка всех полей',
            inn: '500100732259',
            kpp: '780101001',
            ogrn: '1167847000000',
            address: 'Санкт-Петербург, Невский проспект'
        }
    }
});
api.fetchCompanyData('500100732259', selectedInnInput, form, mapping);
await Promise.resolve();
await Promise.resolve();
assert.equal(selectedNameInput.value, 'ООО Проверка всех полей', 'INN lookup should update company name');
assert.equal(selectedKppInput.value, '780101001', 'INN lookup should update KPP');
assert.equal(selectedOgrnInput.value, '1167847000000', 'INN lookup should update OGRN');
assert.equal(manuallyEditedAddress.value, 'Санкт-Петербург, Невский проспект', 'INN lookup should update address when it is not manually protected');
assert.match(selectedInnInput.lastHint, /ООО Проверка всех полей/, 'INN hint should show the company returned by INN lookup');
assert.match(selectedNameInput.lastHint, /ООО Проверка всех полей/, 'name hint should show the company returned by INN lookup');

// Если DaData возвращает несколько организаций на один ИНН,
// пользователь выбирает нужное название, а все реквизиты берутся из этого варианта.
selectedInnInput.parentNode = suggestionsParent;
selectedInnInput.value = '7707083893';
context.BX.ajax.runAction = () => Promise.resolve({
    data: {
        status: 'multiple',
        suggestions: [
            {
                name: 'ПАО Сбербанк',
                inn: '7707083893',
                kpp: '7707083893',
                ogrn: '1027700132195',
                address: 'Москва, головной офис'
            },
            {
                name: 'Сбербанк, дополнительный офис',
                inn: '7707083893',
                kpp: '770743002',
                ogrn: '1027700132195',
                address: 'Москва, дополнительный офис'
            }
        ]
    }
});
api.fetchCompanyData('7707083893', selectedInnInput, form, mapping);
await Promise.resolve();
await Promise.resolve();
const innSuggestionsList = suggestionsParent.querySelector('.cm-innfill-suggestions');
assert.ok(innSuggestionsList, 'multiple INN matches should render a choice list under the INN field');
assert.equal(innSuggestionsList.children.length, 2, 'all matching organizations should be offered');
innSuggestionsList.children[1].listeners.click({ preventDefault() {} });
assert.equal(selectedNameInput.value, 'Сбербанк, дополнительный офис', 'selected INN match should set the chosen company name');
assert.equal(selectedInnInput.value, '7707083893', 'selected INN match should preserve the searched INN');
assert.equal(selectedKppInput.value, '770743002', 'selected INN match should populate KPP from the selected branch');
assert.equal(selectedOgrnInput.value, '1027700132195', 'selected INN match should populate OGRN from the selected branch');
assert.equal(manuallyEditedAddress.value, 'Москва, дополнительный офис', 'selected INN match should populate the selected branch address');
assert.match(selectedInnInput.lastHint, /Сбербанк, дополнительный офис/, 'INN hint should reflect the chosen match');
assert.match(selectedNameInput.lastHint, /Сбербанк, дополнительный офис/, 'name hint should reflect the chosen match');

// Автокомплит КПП использует список, уже полученный по ИНН, без нового запроса к DaData.
selectedKppInput.parentNode = new FakeElement('div');
selectedKppInput.value = '7707';
requestedAction = null;
listeners.input({ target: selectedKppInput, isTrusted: true });
const kppSuggestionsList = selectedKppInput.parentNode.querySelector('.cm-innfill-suggestions');
assert.ok(kppSuggestionsList, 'partial KPP should show local branch suggestions');
assert.equal(kppSuggestionsList.children.length, 2, 'KPP autocomplete should filter cached INN matches');
assert.equal(requestedAction, null, 'KPP autocomplete must not call DaData');
kppSuggestionsList.children[0].listeners.click({ preventDefault() {} });
assert.equal(selectedKppInput.value, '7707083893', 'KPP selection should set the selected branch KPP');
assert.equal(selectedNameInput.value, 'ПАО Сбербанк', 'KPP selection should update the company name');
assert.equal(selectedInnInput.value, '7707083893', 'KPP selection should preserve the selected INN');
assert.equal(manuallyEditedAddress.value, 'Москва, головной офис', 'KPP selection should update the address');
assert.equal(selectedOgrnInput.value, '1027700132195', 'KPP selection should update OGRN');


// Если новый ИНН не найден, реквизиты прежней компании очищаются,
// но значения, введённые вручную, не затрагиваются.
selectedInnInput.value = '500100732259';
selectedNameInput.value = 'ООО Предыдущая компания';
manuallyEditedAddress.value = 'Старый адрес';
selectedKppInput.value = '770701001';
selectedOgrnInput.value = '1027700132195';
context.BX.ajax.runAction = () => Promise.resolve({
    data: { status: 'not_found' }
});
api.fetchCompanyData('500100732259', selectedInnInput, form, mapping);
await Promise.resolve();
await Promise.resolve();
assert.equal(selectedNameInput.value, '', 'not-found result should clear stale company name');
assert.equal(manuallyEditedAddress.value, '', 'not-found result should clear stale address');
assert.equal(selectedKppInput.value, '', 'not-found result should clear stale KPP');
assert.equal(selectedOgrnInput.value, '', 'not-found result should clear stale OGRN');

// Проверка, что устаревшая подсказка по названию не отображается после нового ввода.
let resolveNameRequest;
context.BX.ajax.runAction = () => new Promise((resolve) => {
    resolveNameRequest = resolve;
});
const staleNameInput = new FakeInput('ООО Старое');
staleNameInput.parentNode = new FakeElement('div');
staleNameInput.form = form;
form.contains = (element) => element === staleNameInput || Object.values(orderFields).includes(element);
api.getFormMapping = () => mapping;
api.handleNameInput(staleNameInput, form, mapping);
assert.equal(scheduled.length, 1);
scheduled.shift()();
const oldNameRequestId = api.nameRequests.get(staleNameInput);

staleNameInput.value = 'ООО Новое';
api.nameRequests.set(staleNameInput, oldNameRequestId + 1);
resolveNameRequest({
    data: {
        status: 'ok',
        suggestions: [{ name: 'УСТАРЕВШАЯ ПОДСКАЗКА', inn: '7707083893' }]
    }
});
await Promise.resolve();
await Promise.resolve();

assert.equal(
    staleNameInput.parentNode.querySelector('.cm-innfill-suggestions'),
    null,
    'stale name suggestions must not be rendered'
);

process.stdout.write('All JavaScript behavior tests passed.\n');
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
