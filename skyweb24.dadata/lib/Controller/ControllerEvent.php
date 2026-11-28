<?php

namespace Skyweb24\DaData\Controller;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;
use Bitrix\Main\Web\Uri;
use Skyweb24\DaData\Repository\RepositoryFormsTable;

class ControllerEvent
{
    private static bool $commonJsAdded = false;

    public static function onProlog()
    {
        if (!Option::get('skyweb24.dadata', 'active')) {
            return;
        }

        $request = Application::getInstance()->getContext()->getRequest();
        $isAdminSection = $request->isAdminSection();

        if (!$isAdminSection) {
            $forms = (new RepositoryFormsTable())->getAll([
                'select' => ['*', 'form_type' => 'formType.type_code'],
                'filter' => [
                    'active' => true,
                    'formType.type_code' => ['register', 'webform']
                ],
                'order' => [
                    'priority' => 'asc'
                ],
                'cache' => [
                    'ttl' => 60 * 60 * 24 * 30
                ]
            ]);
            while ($form = $forms->Fetch()) {
                switch ($form['form_type']) {
                    case 'register':
                        self::addRegisterJs();
                        break;
                    case 'webform':
                        if (Loader::includeModule("form")) {
                            self::addWebFormJs();
                        }
                        break;
                }
            }
        } elseif (
            str_contains((new Uri($request->getRequestUri()))->getPath(), 'sale_order_edit.php')
            || str_contains((new Uri($request->getRequestUri()))->getPath(), 'sale_order_create.php')
        ) {
            static::adminOrder();
        }
    }

    private static function addCommonJs(): void
    {
        if (self::$commonJsAdded) {
            return;
        }
        self::$commonJsAdded = true;
        \Bitrix\Main\Page\Asset::getInstance()->addString("
            <script>
                window.swDadata = window.swDadata || { injectors: [] };

                swDadata.runAll = function() {
                    swDadata.injectors.forEach(function(fn) { fn(); });
                };

                swDadata.bindField = function(field, action, resolveOutputField) {
                    if (field.classList.contains('sw24dadata-event-added')) return;
                    field.classList.add('sw24dadata-event-added');
                    let timeoutRequest = null;
                    field.addEventListener('input', function(event) {
                        if (!event.target.value) return;
                        if (timeoutRequest) clearTimeout(timeoutRequest);
                        timeoutRequest = setTimeout(function() {
                            BX.ready(function() {
                                BX.ajax.runAction('skyweb24:dadata.api.ControllerFormBuilder.jsCall', {
                                    data: {
                                        actionName: action.actionName,
                                        params: {
                                            query: event.target.value,
                                            count: action.resultAmount ?? null,
                                            gender: action.gender ?? null,
                                            parts: action.parts ?? null,
                                            status: action.status ?? null,
                                            type: action.type ?? null,
                                            locations: action.locations ?? null,
                                            locations_boost: action.locations_boost ?? null,
                                            branch_type: action.branch_type ?? null,
                                            okved: action.okved ?? null,
                                            scope: action.scope ?? null,
                                            language: action.language ?? null,
                                            division: action.division ?? null
                                        }
                                    }
                                }).then(function(e) {
                                    if (!e.data) return;
                                    swDadata.renderDropdown(field, action, e.data, resolveOutputField);
                                }).catch(function(e) { console.log(e); });
                            });
                        }, 1000);
                    });
                };

                swDadata.renderDropdown = function(field, action, items, resolveOutputField) {
                    document.querySelectorAll('.swdadata-select').forEach(function(x) { x.remove(); });
                    field.parentElement.style.position = 'relative';
                    let select = document.createElement('div');
                    select.classList.add('swdadata-select');
                    select.style.position = 'absolute';
                    select.style.left = '0';
                    select.style.width = '100%';
                    select.style.maxHeight = '200px';
                    select.style.border = '1px solid #d5dadc';
                    select.style.padding = '1rem';
                    select.style.backgroundColor = '#fff';
                    select.style.zIndex = '10';
                    select.style.overflowY = 'auto';
                    field.parentNode.insertBefore(select, field.nextSibling);
                    field.dataset.swdadata = 'true';
                    items.forEach(function(outputItem) {
                        let option = document.createElement('div');
                        option.style.width = '100%';
                        option.style.height = '30px';
                        option.style.lineHeight = '30px';
                        option.style.borderBottom = '1px solid #d5dadc';
                        option.style.cursor = 'pointer';
                        if (outputItem.hasOwnProperty('value')) {
                            if (outputItem.value.includes(field.value)) {
                                option.innerHTML = '<span style=\"color:#1485CE; text-transform: capitalize\">'+field.value+'</span>'+outputItem.value.replace(field.value, '');
                            } else {
                                option.innerHTML = outputItem.value;
                            }
                        }
                        if (outputItem.hasOwnProperty('source')) {
                            if (outputItem.source.includes(field.source)) {
                                option.innerHTML = '<span style=\"color:#1485CE; text-transform: capitalize\">'+field.source+'</span>'+outputItem.source.replace(field.source, '');
                            } else {
                                option.innerHTML = outputItem.source;
                            }
                        }
                        option.addEventListener('click', function() {
                            if (outputItem.hasOwnProperty('value')) field.value = outputItem.value;
                            if (outputItem.hasOwnProperty('source')) field.value = outputItem.source;
                            select.remove();
                        });
                        if (action.hasOwnProperty('outputs')) {
                            action.outputs.forEach(function(output) {
                                option.addEventListener('click', function() {
                                    let outputField = resolveOutputField(output.outputName);
                                    if (outputField && outputItem[output.daDataField] && outputItem[output.daDataField].length > 0) {
                                        outputField.value = outputItem[output.daDataField];
                                    }
                                });
                            });
                        }
                        select.appendChild(option);
                    });
                    window.addEventListener('click', function(e) {
                        document.querySelectorAll('.swdadata-select').forEach(function(x) {
                            if (!x.contains(e.target)) x.remove();
                        });
                    });
                };

                BX.ready(function() {
                    BX.addCustomEvent('onAjaxSuccess', function() { swDadata.runAll(); });
                    new MutationObserver(function(mutations) {
                        mutations.forEach(function(mutation) {
                            mutation.addedNodes.forEach(function(node) {
                                if (node.nodeType === 1 && node.classList.contains('popup')) {
                                    setTimeout(function() { swDadata.runAll(); }, 1000);
                                }
                            });
                        });
                    }).observe(document.body, { childList: true, subtree: false });
                    swDadata.runAll();
                });
            </script>
        ");
    }

    private static function addRegisterJs(): void
    {
        self::addCommonJs();
        \Bitrix\Main\Page\Asset::getInstance()->addString("
            <script>
                window.swDadata = window.swDadata || { injectors: [] };
                swDadata.injectors.push(function swDadataInjectRegister() {
                    let form = document.querySelector('input[name^=\"AUTH_FORM\"');
                    if (!form) form = document.querySelector('form[name^=\"regform\"');
                    if (!form) return;
                    if (form.classList.contains('sw24dadata-form-added')) return;
                    form.classList.add('sw24dadata-form-added');
                    BX.ajax.runAction('skyweb24:dadata.api.ControllerFormBuilder.getFormDataByType', {
                        data: { formType: 'register' }
                    }).then(function(response) {
                        response.data.forEach(function(formDataItem) {
                            formDataItem.fields.forEach(function(inputField) {
                                let field = document.querySelector('input[name=\"REGISTER['+inputField.inputName+']\"], textarea[name=\"REGISTER['+inputField.inputName+']\"]');
                                if (!field) field = document.querySelector('input[name=\"USER_'+inputField.inputName+'\"], textarea[name=\"REGISTER['+inputField.inputName+']\"]');
                                if (!field) field = document.querySelector('input[name=\"'+inputField.inputName+'\"], textarea[name=\"'+inputField.inputName+'\"]');
                                if (field && !field.dataset.swdadata && inputField.hasOwnProperty('actions')) {
                                    inputField.actions.forEach(function(action) {
                                        swDadata.bindField(field, action, function(outputName) {
                                            let f = document.querySelector('input[name=\"REGISTER['+outputName+']\"]');
                                            if (!f) f = document.querySelector('input[name=\"USER_'+outputName+'\"]');
                                            if (!f) f = document.querySelector('input[name=\"'+outputName+'\"]');
                                            if (!f) f = document.querySelector('textarea[name=\"REGISTER['+outputName+']\"]');
                                            if (!f) f = document.querySelector('textarea[name=\"USER_'+outputName+'\"]');
                                            if (!f) f = document.querySelector('textarea[name=\"'+outputName+'\"]');
                                            return f;
                                        });
                                    });
                                }
                            });
                        });
                    });
                });
            </script>
        ");
    }

    private static function addWebFormJs(): void
    {
        self::addCommonJs();
        \Bitrix\Main\Page\Asset::getInstance()->addString("
            <script>
                window.swDadata = window.swDadata || { injectors: [] };
                swDadata.injectors.push(function swDadataInjectWebForm() {
                    let forms = document.querySelectorAll('input[name*=\"_FORM_\"');
                    if (forms.length === 0) return;
                    let webFormIds = [];
                    forms.forEach(function(form) {
                        if (!form.classList.contains('sw24dadata-form-added')) {
                            form.classList.add('sw24dadata-form-added');
                            webFormIds.push(form.value);
                        }
                    });
                    if (webFormIds.length === 0) return;
                    BX.ajax.runAction('skyweb24:dadata.api.ControllerFormBuilder.getWebFormFieldsByIds', {
                        data: { webFormIds: webFormIds }
                    }).then(function(response) {
                        if (!Array.isArray(response.data)) return;
                        response.data.forEach(function(formData) {
                            let data = formData.data;
                            let _fields = formData.fields;
                            data.fields.forEach(function(inputField) {
                                let field;
                                _fields.forEach(function(_field) {
                                    if (_field.endsWith('_' + inputField.inputName)) {
                                        if (_field.startsWith('field_')) {
                                            field = document.querySelector('input[name$=\"'+_field.replace('field_', '')+'\"], textarea[name$=\"'+_field.replace('field_', '')+'\"]');
                                        } else if (_field.startsWith('form_')) {
                                            field = document.querySelector('input[name=\"'+_field+'\"]');
                                        } else if (formData.answers) {
                                            field = document.querySelector('input[name=\"'+formData.answers[_field]+'\"], textarea[name=\"'+formData.answers[_field]+'\"]');
                                        } else {
                                            field = document.querySelector('input[name=\"'+_field+'\"], textarea[name=\"'+_field+'\"]');
                                        }
                                    }
                                    if (field && !field.dataset.swdadata && inputField.hasOwnProperty('actions')) {
                                        inputField.actions.forEach(function(action) {
                                            swDadata.bindField(field, action, function(outputName) {
                                                let f = document.querySelector(\"input[name$='_\"+outputName+\"']\");
                                                if (!f) f = document.querySelector(\"textarea[name$='_\"+outputName+\"']\");
                                                return f;
                                            });
                                        });
                                    }
                                });
                            });
                        });
                    });
                });
            </script>
        ");
    }

    public static function adminOrder(): void
    {
        $forms = (new RepositoryFormsTable())->getAll([
            'filter' => [
                'active' => true,
                'formType.type_code' => 'order'
            ],
            'order' => [
                'priority' => 'desc'
            ],
            'cache' => [
                'ttl' => 60 * 60 * 24 * 30
            ]
        ])->fetchAll();
        $formData = static::combineFormData($forms);
        static::addAdminOrderJs($formData);
    }

    public static function addAdminOrderJs($formData): void
    {
        \Bitrix\Main\Page\Asset::getInstance()->addString("
            <script>
                if(typeof data === 'undefined') {
                    let data
                }
                data = JSON.parse('" . Json::encode($formData) . "')
                BX.ready(function () {
                    new MutationObserver(() => {
                        data.fields.forEach(inputField => {
                            let field = document.querySelector('input[name=\"PROPERTIES['+inputField.inputName+']\"], textarea[name=\"PROPERTIES['+inputField.inputName+']\"')
                            if(field && !field.dataset.swdadata) {
                                if(inputField.hasOwnProperty('actions')) {
                                    inputField.actions.forEach(action => {
                                        let timeoutRequest = null
                                        if(!field.classList.contains('sw24dadata-event-added')) {
                                            field.classList.add('sw24dadata-event-added')
                                            field.addEventListener('input', (event) => {
                                                if(!event.target.value) return

                                                if(timeoutRequest) {
                                                    clearTimeout(timeoutRequest)
                                                }

                                                timeoutRequest = setTimeout(() => BX.ready(() => {
                                                    BX.ajax.runAction('skyweb24:dadata.api.ControllerFormBuilder.jsCall', {
                                                        data: {
                                                            actionName: action.actionName,
                                                            params: {
                                                                query: event.target.value,
                                                                count: action.resultAmount ?? null,
                                                                gender: action.gender ?? null,
                                                                parts: action.parts ?? null,
                                                                status: action.status ?? null,
                                                                type: action.type ?? null,
                                                                locations: action.locations ?? null,
                                                                locations_boost: action.locations_boost ?? null,
                                                                branch_type: action.branch_type ?? null,
                                                                okved: action.okved ?? null,
                                                                scope: action.scope ?? null,
                                                                language: action.language ?? null,
                                                                division: action.division ?? null
                                                            }
                                                        }
                                                }).then(e => {
                                                    if(!e.data) return
                                                    let selectList = document.querySelectorAll('.swdadata-select')
                                                    selectList.forEach(selectItem => {
                                                        selectItem.remove()
                                                    })
                                                    field.parentElement.style.position = 'relative'
                                                    let select = document.createElement('div')
                                                    select.classList.add('swdadata-select')
                                                    select.style.position = 'absolute'
                                                    select.style.left = '0'
                                                    select.style.width = '100%'
                                                    select.style.maxHeight = '200px'
                                                    select.style.border = '1px solid #d5dadc'
                                                    select.style.padding = '1rem'
                                                    select.style.backgroundColor = '#fff'
                                                    select.style.zIndex = '10'
                                                    select.style.overflowY = 'auto'
                                                    field.parentNode.insertBefore(select, field.nextSibling)
                                                    field.dataset.swdadata = 'true'
                                                    e.data.forEach(outputItem => {
                                                        let option = document.createElement('div')
                                                        option.style.width = '100%'
                                                        option.style.height = '30px'
                                                        option.style.lineHeight = '30px'
                                                        option.style.borderBottom = '1px solid #d5dadc'
                                                        option.style.cursor = 'pointer'
                                                        if(outputItem.hasOwnProperty('value')) {
                                                            if(outputItem.value.includes(field.value)) {
                                                                option.innerHTML = '<span style=\"color:#1485CE; text-transform: capitalize\">'+field.value+'</span>'+outputItem.value.replace(field.value, '')
                                                            }
                                                            else {
                                                                option.innerHTML = outputItem.value
                                                            }
                                                        }
                                                        if(outputItem.hasOwnProperty('source')) {
                                                            if(outputItem.source.includes(field.source)) {
                                                                option.innerHTML = '<span style=\"color:#1485CE; text-transform: capitalize\">'+field.source+'</span>'+outputItem.source.replace(field.source, '')
                                                            }
                                                            else {
                                                                option.innerHTML = outputItem.source
                                                            }
                                                        }
                                                        option.addEventListener('click', function () {
                                                            if(outputItem.hasOwnProperty('value')) {
                                                                field.value = outputItem.value
                                                            }
                                                            if(outputItem.hasOwnProperty('source')) {
                                                                field.value = outputItem.source
                                                            }
                                                            select.remove()
                                                        })
                                                        if(action.hasOwnProperty('outputs')) {
                                                            action.outputs.forEach(output => {
                                                                option.addEventListener('click', function () {
                                                                    let outputField = document.querySelector('input[name=\"PROPERTIES['+output.outputName+']\"]')
                                                                    if(outputField) {
                                                                        if(outputItem[output.daDataField] && outputItem[output.daDataField].length > 0) {
                                                                            outputField.value = outputItem[output.daDataField]
                                                                        }
                                                                    }
                                                                    else {
                                                                        let outputField = document.querySelector('textarea[name=\"PROPERTIES['+output.outputName+']\"]')
                                                                        if(outputField) {
                                                                            if(outputItem[output.daDataField] && outputItem[output.daDataField].length > 0) {
                                                                                outputField.value = outputItem[output.daDataField]
                                                                            }
                                                                        }
                                                                    }
                                                                })
                                                            })
                                                        }
                                                        select.appendChild(option)
                                                    })
                                                    window.addEventListener('click', function (e) {
                                                        document.querySelectorAll('.swdadata-select').forEach(x => {
                                                            if(!x.contains(e.target)) {
                                                                select.remove()
                                                            }
                                                        })
                                                    })
                                                    }).catch(e => {
                                                        console.log(e)
                                                    })
                                                }), 1000)
                                            })
                                        }
                                    })
                                }

                            }
                        })
                    }).observe(document.body.querySelector('#tab_order_edit_table'), {
                        attributes: true,
                        attributeFilter: ['class'],
                        childList: true,
                        subtree: true
                    })
                });
            </script>
        ");
    }

    public static function onSaleComponentOrderCreated(): void
    {
        $active = Option::get('skyweb24.dadata', 'active');
        if ($active == 'Y' && Loader::includeModule('sale')) {
            $forms = (new RepositoryFormsTable())->getAll([
                'filter' => [
                    'active' => true,
                    'formType.type_code' => 'order'
                ],
                'order' => [
                    'priority' => 'desc'
                ],
                'cache' => [
                    'ttl' => 60 * 60 * 24 * 30
                ]
            ])->fetchAll();
            $formData = static::combineFormData($forms);
            static::addOrderJs($formData);
        }
    }

    private static function combineFormData($forms): array
    {
        $tempData = [];
        foreach ($forms as $form) {
            foreach (unserialize($form['form_data'])['fields'] as $field) {
                $tempData[$field['inputName']] = $field;
            }
        }
        foreach ($tempData as $item) {
            $formData['fields'][] = $item;
        }
        return $formData ?? [];
    }

    private static function addOrderJs($formData): void
    {
        \Bitrix\Main\Page\Asset::getInstance()->addString("
            <script>
                if(typeof data === 'undefined') {
                    let data
                }
                data = JSON.parse('" . Json::encode($formData) . "')
                BX.ready(function () {
                    new MutationObserver(() => {
                        data.fields.forEach(inputField => {
                            let field = document.querySelector('input[name = \"ORDER_PROP_'+inputField.inputName+'\"], textarea[name = \"ORDER_PROP_'+inputField.inputName+'\"]')
                            if(field && !field.dataset.swdadata) {
                                if(inputField.hasOwnProperty('actions')) {
                                    inputField.actions.forEach(action => {
                                        let timeoutRequest = null
                                        if(!field.classList.contains('sw24dadata-event-added')) {
                                            field.classList.add('sw24dadata-event-added')
                                            field.addEventListener('input', (event) => {
                                                if(!event.target.value) return

                                                if(timeoutRequest) {
                                                    clearTimeout(timeoutRequest)
                                                }

                                                timeoutRequest = setTimeout(() => BX.ready(() => {
                                                    BX.ajax.runAction('skyweb24:dadata.api.ControllerFormBuilder.jsCall', {
                                                        data: {
                                                            actionName: action.actionName,
                                                            params: {
                                                                query: event.target.value,
                                                                count: action.resultAmount ?? null,
                                                                gender: action.gender ?? null,
                                                                parts: action.parts ?? null,
                                                                status: action.status ?? null,
                                                                type: action.type ?? null,
                                                                locations: action.locations ?? null,
                                                                locations_boost: action.locations_boost ?? null,
                                                                branch_type: action.branch_type ?? null,
                                                                okved: action.okved ?? null,
                                                                scope: action.scope ?? null,
                                                                language: action.language ?? null,
                                                                division: action.division ?? null
                                                            }
                                                        }
                                                }).then(e => {
                                                    if(!e.data) return
                                                    let selectList = document.querySelectorAll('.swdadata-select')
                                                    selectList.forEach(selectItem => {
                                                        selectItem.remove()
                                                    })
                                                    field.parentElement.style.position = 'relative'
                                                    let select = document.createElement('div')
                                                    select.classList.add('swdadata-select')
                                                    select.style.position = 'absolute'
                                                    select.style.left = '0'
                                                    select.style.width = '100%'
                                                    select.style.maxHeight = '200px'
                                                    select.style.border = '1px solid #d5dadc'
                                                    select.style.padding = '1rem'
                                                    select.style.backgroundColor = '#fff'
                                                    select.style.zIndex = '10'
                                                    select.style.overflowY = 'auto'
                                                    field.parentNode.insertBefore(select, field.nextSibling)
                                                    field.dataset.swdadata = 'true'
                                                    e.data.forEach(outputItem => {
                                                        let option = document.createElement('div')
                                                        option.style.width = '100%'
                                                        option.style.height = '30px'
                                                        option.style.lineHeight = '30px'
                                                        option.style.borderBottom = '1px solid #d5dadc'
                                                        option.style.cursor = 'pointer'
                                                        if(outputItem.hasOwnProperty('value')) {
                                                            if(outputItem.value.includes(field.value)) {
                                                                option.innerHTML = '<span style=\"color:#1485CE; text-transform: capitalize\">'+field.value+'</span>'+outputItem.value.replace(field.value, '')
                                                            }
                                                            else {
                                                                option.innerHTML = outputItem.value
                                                            }
                                                        }
                                                        if(outputItem.hasOwnProperty('source')) {
                                                            if(outputItem.source.includes(field.source)) {
                                                                option.innerHTML = '<span style=\"color:#1485CE; text-transform: capitalize\">'+field.source+'</span>'+outputItem.source.replace(field.source, '')
                                                            }
                                                            else {
                                                                option.innerHTML = outputItem.source
                                                            }
                                                        }
                                                        option.addEventListener('click', function () {
                                                            if(outputItem.hasOwnProperty('value')) {
                                                                field.value = outputItem.value
                                                            }
                                                            if(outputItem.hasOwnProperty('source')) {
                                                                field.value = outputItem.source
                                                            }
                                                            select.remove()
                                                        })
                                                        if(action.hasOwnProperty('outputs')) {
                                                            action.outputs.forEach(output => {
                                                                option.addEventListener('click', function () {
                                                                    let outputField = document.querySelector(\"input[name='ORDER_PROP_\"+output.outputName+\"']\")
                                                                    if(outputField) {
                                                                        if(outputItem[output.daDataField] && outputItem[output.daDataField].length > 0) {
                                                                            outputField.value = outputItem[output.daDataField]
                                                                        }
                                                                    }
                                                                    else {
                                                                        let outputField = document.querySelector(\"textarea[name='ORDER_PROP_\"+output.outputName+\"']\")
                                                                        if(outputField) {
                                                                            if(outputItem[output.daDataField] && outputItem[output.daDataField].length > 0) {
                                                                                outputField.value = outputItem[output.daDataField]
                                                                            }
                                                                        }
                                                                    }
                                                                })
                                                            })
                                                        }
                                                        select.appendChild(option)
                                                    })
                                                    window.addEventListener('click', function (e) {
                                                        document.querySelectorAll('.swdadata-select').forEach(x => {
                                                            if(!x.contains(e.target)) {
                                                                select.remove()
                                                            }
                                                        })
                                                    })
                                                    }).catch(e => {
                                                        console.log(e)
                                                    })
                                                }), 1000)
                                            })
                                        }
                                    })
                                }

                            }
                        })
                    }).observe(document.body.querySelector('#bx-soa-properties'), {
                        attributes: true,
                        attributeFilter: ['class'],
                        childList: true,
                        subtree: true
                    })
                });
            </script>
        ");
    }
}
