/**
 * Skript pro validaci objednávkového formuláře a výpočet ceny kurzů.
 * Obsluhuje přepínání firemních údajů a real-time výpočtem ceny
 */
'use strict';
let company = document.getElementById('for-company');
let personInputs = document.querySelectorAll('.toggle-person-field');
let companyInputs = document.querySelectorAll('.toggle-company-field');
let requiredInputs = document.querySelectorAll('.required-field');
let submitBtn = document.querySelector('.submit-btn');

let priceText = document.querySelector('.total-price');
let priceWithVatText = document.querySelector('.total-price-with-vat');
let quantity = document.getElementById('quantity');
let productSelect = document.getElementById('product');
let price = 0,
  totalPrice = 0,
  totalPriceWithVat = 0;

const formatter = new Intl.NumberFormat('cs-CZ', {
  minimumFractionDigits: 2,
  maximumFractionDigits: 2,
});

priceText.textContent = 'Cena bez DPH: 0 Kč';
priceWithVatText.textContent = 'Cena s DPH: 0 Kč';

/**
 * Přepíná viditelnost formulářových polí pro fyzickou osobu a firmou.
 */
function billingNameToggle() {
  personInputs.forEach((input) => input.classList.toggle('hidden', company.checked));

  companyInputs.forEach((input) => input.classList.toggle('hidden', !company.checked));
}

/**
 * Kontrola formuláře před odesláním.
 * Ověří zda jsou vyplněny povinné údaje a poté odblokuje tlačítko odeslat.
 */
function verifyDataToSend() {
  let isFilled = true;
  requiredInputs.forEach((input) => {
    if (input.value.trim() === '' && !input.classList.contains('hidden')) {
      isFilled = false;
    }
  });
  submitBtn.toggleAttribute('disabled', !isFilled);
}

/**
 * Spouští chybovou signalizaci pro povinné prvky.
 * Pokud uživatel nechá pole prázdné, přidá třídu 'empty' pro vizuální upozornění.
 * @param {*} eventTarget
 */
function inputHandler(eventTarget) {
  eventTarget.classList.toggle('empty', eventTarget.value.trim() === '');
  verifyDataToSend();
}

/**
 * Vypočítá cenu s DPH i bez DPH.
 * Bere v úvahu zadané množství a vybraný produkt ze selectu a aktualizuje zobrazení na webu.
 */
function priceHandler() {
  if (productSelect.value !== '') {
    let parts = productSelect.value.split('|');
    price = parseFloat(parts[0]);
  } else {
    price = 0;
  }
  totalPrice = price * quantity.value;
  totalPriceWithVat = totalPrice * 1.21;
  let formatedPrice = formatter.format(totalPrice);
  let formatedPriceWithVat = formatter.format(totalPriceWithVat);
  priceText.textContent = `Cena bez DPH: ${formatedPrice} Kč`;
  priceWithVatText.textContent = `Cena s DPH: ${formatedPriceWithVat} Kč`;
}

company.addEventListener('change', () => {
  billingNameToggle();
  verifyDataToSend();
});

requiredInputs.forEach((input) => {
  input.addEventListener('input', (e) => inputHandler(e.target));
  input.addEventListener('blur', (e) => inputHandler(e.target));
});

productSelect.addEventListener('change', () => {
  if (quantity.value == 0) quantity.value = 1;
  priceHandler();
  verifyDataToSend();
});

quantity.addEventListener('input', (e) => {
  if (e.target.value < 0) e.target.value = 1;
  e.target.value = Number(e.target.value);
  priceHandler();
});

billingNameToggle();
verifyDataToSend();
priceHandler();
