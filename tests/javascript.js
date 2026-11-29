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
const form = {
    contains() {
        return true;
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

const originalFetchCompanyData = api.fetchCompanyData;
const innInput = new FakeInput('770-708-3893');
innInput.form = form;
let normalizedInn = null;
api.fetchCompanyData = (inn) => {
    normalizedInn = inn;
};

listeners.input({ target: innInput });
assert.equal(scheduled.length, 1, 'valid-length INN should schedule a lookup');
scheduled.shift()();
assert.equal(normalizedInn, '7707083893', 'input handler should send digits only');
api.fetchCompanyData = originalFetchCompanyData;

assert.equal(api.isValidInnLength('7707083893'), true, '10-digit INN should pass length check');
assert.equal(api.isValidInnLength('500100732259'), true, '12-digit INN should pass length check');
assert.equal(api.isValidInnLength('770708389'), false, '9-digit value should fail length check');
assert.equal(api.isValidInnLength('12345678901'), false, '11-digit value should fail length check');
assert.equal(api.isValidInnLength('7707083893abc'), false, 'non-digit value should fail length check');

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
api.getPropertyField = () => requestInput;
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

process.stdout.write('All JavaScript behavior tests passed.\n');
