class Wbs24Controller {
    constructor() {
        this.isFetchingInnData = false; // Флаг для запросов по ИНН
        this.isFetchingBicData = false; // Флаг для запросов по БИК
        this.init();
    }

    async init() {
        try {
            this.langPhrases = await this.getLangPhrases();
            this.setupListeners();
            this.setupMutationObserver();
            this.setupAddressCheckbox();
        } catch (error) {
            console.error("Error initializing:", error);
        }
    }

    async getLangPhrases() {
        return new Promise((resolve, reject) => {
            fetch('/bitrix/tools/wbs24.dadataapi/get_lang_phrases.php')
                .then(response => response.json())
                .then(data => {
                    if (!data.error) {
                        resolve(data);
                    } else {
                        reject(data.error);
                    }
                })
                .catch(error => reject(error));
        });
    }

    setupListeners() {
        let rows = document.querySelectorAll('.row');

        rows.forEach(row => {
            let inputInn = this.findInputByLabel(row, this.langPhrases['INN']);
            let inputBic = this.findInputByLabel(row, this.langPhrases['BIC']);

            if (inputInn) {
                inputInn.addEventListener('blur', this.handleInnBlur.bind(this));
            }

            if (inputBic) {
                inputBic.addEventListener('blur', this.handleBicBlur.bind(this));
            }
        });
    }

    setupMutationObserver() {
        const observer = new MutationObserver((mutationsList) => {
            for (let mutation of mutationsList) {
                if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                    this.setupListeners();
                    this.setupAddressCheckbox();
                }
            }
        });

        const config = {
            childList: true,
            subtree: true
        };

        observer.observe(document.body, config);
    }

    findInputByLabel(container, labelText) {
        const label = Array.from(container.querySelectorAll('label')).find(
            lbl => lbl.textContent.includes(labelText)
        );
        return label ? container.querySelector(`#${label.htmlFor}`) : null;
    }

    async handleInnBlur(event) {
        const innValue = event.target.value;

        if (this.isFetchingInnData || !(innValue.length === 10 || innValue.length === 12)) {
            return;
        }

        console.log('Entered INN:', innValue);
        this.isFetchingInnData = true;

        try {
            const response = await fetch('/bitrix/tools/wbs24.dadataapi/get_data_by_inn.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'inn': innValue,
                    'sessid': BX.bitrix_sessid(),
                })
            });

            const data = await response.json();
            
            if (data && !data.error) {
                this.fillInnInputs(data);
            } else {
                console.log('Error retrieving data for INN:', innValue, data.error);
            }
        } catch (error) {
            console.error('Error fetching data for INN:', innValue, error);
        } finally {
            this.isFetchingInnData = false;
        }
    }

    async handleBicBlur(event) {
        const bicValue = event.target.value;

        if (this.isFetchingBicData || bicValue.length !== 9) {
            return;
        }

        console.log('Entered BIC:', bicValue);
        this.isFetchingBicData = true;

        try {
            const response = await fetch('/bitrix/tools/wbs24.dadataapi/get_data_by_bic.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'bic': bicValue,
                    'sessid': BX.bitrix_sessid(),
                })
            });

            const data = await response.json();
            
            if (data && !data.error) {
                this.fillBicInputs(data);
            } else {
                console.log('Error retrieving data for BIC:', bicValue, data.error);
            }
        } catch (error) {
            console.error('Error fetching data for BIC:', bicValue, error);
        } finally {
            this.isFetchingBicData = false;
        }
    }

    fillInnInputs(data) {
        let nameInput = this.findInputByLabel(document, this.langPhrases['COMPANY_NAME']);
        let addressInput = this.findInputByLabel(document, this.langPhrases['LEGAL_ADDRESS']);
        let okpoInput = this.findInputByLabel(document, this.langPhrases['OKPO']);
        let ogrnInput = this.findInputByLabel(document, this.langPhrases['OGRN_OGRNIP']);
        let okvedInput = this.findInputByLabel(document, this.langPhrases['OKVED']);
        let managementInput = this.findInputByLabel(document, this.langPhrases['GENERAL_DIRECTOR_FULL_NAME']);
        let kppInput = this.findInputByLabel(document, this.langPhrases['KPP']);

        if (nameInput) nameInput.value = data.company_name;
        if (addressInput) addressInput.value = data.address;
        if (okpoInput) okpoInput.value = data.okpo;
        if (ogrnInput) ogrnInput.value = data.ogrn;
        if (okvedInput) okvedInput.value = data.okved;
        if (managementInput) managementInput.value = data.management;
        if (kppInput) kppInput.value = data.kpp;
    }

    fillBicInputs(data) {
        let bankNameInput = this.findInputByLabel(document, this.langPhrases['BANK']);
        let correspondentAccountInput = this.findInputByLabel(document, this.langPhrases['CORRESPONDENT_ACCOUNT']);
        let kppInput = this.findInputByLabel(document, this.langPhrases['KPP']);

        if (bankNameInput) bankNameInput.value = data.bank_name;
        if (correspondentAccountInput) correspondentAccountInput.value = data.correspondent_account;
        if (kppInput) kppInput.value = data.kpp;
    }

    setupAddressCheckbox() {
        let legalAddressInput = this.findInputByLabel(document, this.langPhrases['LEGAL_ADDRESS']);
        let factualAddressInput = this.findInputByLabel(document, this.langPhrases['FACTUAL_ADDRESS']);
        let postalAddressInput = this.findInputByLabel(document, this.langPhrases['POSTAL_ADRESS']);

        if (!legalAddressInput || !factualAddressInput || !postalAddressInput) {
            console.error('One or more address inputs are not found.');
            return;
        }

        if (!document.getElementById('same-as-legal-factual')) {
            let sameAsLegalCheckboxFactual = document.createElement('input');
            sameAsLegalCheckboxFactual.type = 'checkbox';
            sameAsLegalCheckboxFactual.id = 'same-as-legal-factual';
            sameAsLegalCheckboxFactual.name = 'same-as-legal-factual';
            sameAsLegalCheckboxFactual.value = 'same';

            let labelFactual = document.createElement('label');
            labelFactual.textContent = this.langPhrases['COINCIDES_WITH_LEGAL'];
            labelFactual.setAttribute('for', 'same-as-legal-factual');

            factualAddressInput.parentNode.appendChild(sameAsLegalCheckboxFactual);
            factualAddressInput.parentNode.appendChild(labelFactual);

            sameAsLegalCheckboxFactual.addEventListener('change', () => {
                factualAddressInput.value = sameAsLegalCheckboxFactual.checked ? legalAddressInput.value : '';
            });
        }

        if (!document.getElementById('same-as-legal-postal')) {
            let sameAsLegalCheckboxPostal = document.createElement('input');
            sameAsLegalCheckboxPostal.type = 'checkbox';
            sameAsLegalCheckboxPostal.id = 'same-as-legal-postal';
            sameAsLegalCheckboxPostal.name = 'same-as-legal-postal';
            sameAsLegalCheckboxPostal.value = 'same';

            let labelPostal = document.createElement('label');
            labelPostal.textContent = this.langPhrases['COINCIDES_WITH_LEGAL'];
            labelPostal.setAttribute('for', 'same-as-legal-postal');

            postalAddressInput.parentNode.appendChild(sameAsLegalCheckboxPostal);
            postalAddressInput.parentNode.appendChild(labelPostal);

            sameAsLegalCheckboxPostal.addEventListener('change', () => {
                postalAddressInput.value = sameAsLegalCheckboxPostal.checked ? legalAddressInput.value : '';
            });
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new Wbs24Controller();
});
