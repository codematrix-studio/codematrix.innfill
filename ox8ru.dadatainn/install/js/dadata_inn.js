;(function (window, document, BX, $) {
    'use strict';

    if (typeof $ === 'undefined') {
        return;
    }

    var CONFIG = null;

    function refreshConfig() {
        CONFIG = window.OX8RU_DADATA_INN_CONFIG || null;
    }

    function getFieldWrapper(propId) {
        if (!propId) {
            return null;
        }
        return document.querySelector(
            '.bx-soa-customer-field[data-property-id-row="' + String(propId) + '"]'
        );
    }

    function getPropInput(propId) {
        var wrapper = getFieldWrapper(propId);
        if (!wrapper) {
            return null;
        }
        return wrapper.querySelector('input[type="text"], input[type="tel"], textarea');
    }

    function normalizeInn(value) {
        return String(value || '').replace(/\D/g, '');
    }

    function isValidInn(value) {
        var inn = normalizeInn(value);
        if (!inn) {
            return false;
        }
        return inn.length === 10 || inn.length === 12;
    }

    function getInnErrorNode(innInput) {
        var wrapper = innInput.closest('.bx-soa-customer-field');
        if (!wrapper) {
            return null;
        }

        var container = wrapper.querySelector('.soa-property-container') || wrapper;
        var error = container.querySelector('.js-inn-error');

        if (!error) {
            error = document.createElement('div');
            error.className = 'js-inn-error bx-soa-customer-error font_xs text-danger';
            error.style.marginTop = '4px';
            container.appendChild(error);
        }

        return error;
    }

    function showInnError(innInput, message) {
        var node = getInnErrorNode(innInput);
        if (!node) {
            return;
        }
        node.textContent = message || 'Некорректный ИНН';
        innInput.classList.add('js-inn-invalid');
    }

    function clearInnError(innInput) {
        if (!innInput) {
            return;
        }
        innInput.classList.remove('js-inn-invalid');

        var wrapper = innInput.closest('.bx-soa-customer-field');
        if (!wrapper) {
            return;
        }

        var node = wrapper.querySelector('.js-inn-error');
        if (node) {
            node.textContent = '';
        }
    }

    function validateInnField(innInput, options) {
        options = options || {};

        if (!innInput) {
            return true;
        }

        var value  = innInput.value;
        var digits = normalizeInn(value);

        if (!digits) {
            clearInnError(innInput);
            return true;
        }

        if (!isValidInn(value)) {
            if (!options.silent) {
                showInnError(innInput, 'ИНН должен содержать 10 или 12 цифр');
            }
            return false;
        }

        clearInnError(innInput);
        return true;
    }

    function initDadataInn(innInput) {
        if (!innInput || !CONFIG || !CONFIG.API_TOKEN || !CONFIG.INN_PROP_ID) {
            return;
        }

        if ($(innInput).data('dadata-inited') === 'Y') {
            return;
        }

        if (typeof $.fn.suggestions === 'undefined') {
            return;
        }

        $(innInput).suggestions({
            token: CONFIG.API_TOKEN,
            type: 'PARTY',
            onSelect: function (suggestion) {
                var data    = suggestion && suggestion.data ? suggestion.data : {};
                var name    = '';
                var inn     = '';
                var kpp     = '';
                var address = '';

                if (data.name) {
                    name =
                        data.name.full_with_opf ||
                        data.name.short_with_opf ||
                        data.name.full ||
                        data.name.short ||
                        suggestion.value ||
                        '';
                } else {
                    name = suggestion.value || '';
                }

                inn = data.inn || normalizeInn(innInput.value);
                kpp = data.kpp || '';

                if (data.address) {
                    address =
                        data.address.unrestricted_value ||
                        data.address.value ||
                        '';
                }

                if (inn) {
                    innInput.value = inn;
                    innInput.dispatchEvent(new Event('input',  { bubbles: true }));
                    innInput.dispatchEvent(new Event('change', { bubbles: true }));
                    validateInnField(innInput, { silent: false });
                }

                var nameInput = getPropInput(CONFIG.NAME_PROP_ID);
                if (nameInput && name) {
                    nameInput.value = name;
                    nameInput.dispatchEvent(new Event('input',  { bubbles: true }));
                    nameInput.dispatchEvent(new Event('change', { bubbles: true }));
                }

                var addrInput = getPropInput(CONFIG.ADDRESS_PROP_ID);
                if (addrInput && address) {
                    addrInput.value = address;
                    addrInput.dispatchEvent(new Event('input',  { bubbles: true }));
                    addrInput.dispatchEvent(new Event('change', { bubbles: true }));
                }

                var kppInput = getPropInput(CONFIG.KPP_PROP_ID);
                if (kppInput) {
                    kppInput.value = kpp;
                    kppInput.dispatchEvent(new Event('input',  { bubbles: true }));
                    kppInput.dispatchEvent(new Event('change', { bubbles: true }));
                }

                try {
                    var plugin = $(innInput).suggestions();
                    if (plugin && typeof plugin.hide === 'function') {
                        plugin.hide();
                    }
                } catch (e) {}

                innInput.blur();
            }
        });

        $(innInput).data('dadata-inited', 'Y');
    }

    function attachInnFieldValidation(innInput) {
        if (!innInput || innInput.dataset.innValidationInited === 'Y') {
            return;
        }

        innInput.addEventListener('blur', function () {
            validateInnField(innInput, { silent: false });

            try {
                if (typeof $.fn.suggestions !== 'undefined') {
                    var plugin = $(innInput).suggestions();
                    if (plugin && typeof plugin.hide === 'function') {
                        plugin.hide();
                    }
                }
            } catch (e) {}
        });

        innInput.addEventListener('input', function () {
            if (isValidInn(innInput.value)) {
                clearInnError(innInput);
            }
        });

        innInput.dataset.innValidationInited = 'Y';
    }

    function attachContinueButtonValidation() {
        var buttons = document.querySelectorAll('.bx-soa-more-btn.btn');

        buttons.forEach(function (btn) {
            if (btn.dataset.innClickBound === 'Y') {
                return;
            }

            btn.addEventListener('click', function (e) {
                if (!CONFIG || !CONFIG.INN_PROP_ID) {
                    return;
                }

                var innInput = getPropInput(CONFIG.INN_PROP_ID);
                if (!innInput) {
                    return;
                }

                if (!validateInnField(innInput, { silent: false })) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    innInput.focus();
                }
            }, true);

            btn.dataset.innClickBound = 'Y';
        });
    }

    function initInnLogic() {
        if (!document.getElementById('bx-soa-properties')) {
            return;
        }

        refreshConfig();

        if (!CONFIG || !CONFIG.API_TOKEN || !CONFIG.INN_PROP_ID) {
            return;
        }

        var innInput = getPropInput(CONFIG.INN_PROP_ID);
        if (!innInput) {
            return;
        }

        initDadataInn(innInput);
        attachInnFieldValidation(innInput);
        attachContinueButtonValidation();
    }

    $(function () {
        initInnLogic();
    });

    if (BX && BX.addCustomEvent) {
        BX.addCustomEvent('onAjaxSuccess', function () {
            initInnLogic();
        });
    }

})(window, document, window.BX || {}, window.jQuery);
