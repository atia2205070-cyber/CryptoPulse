const amountInput = document.getElementById('amount');
const fromCurrency = document.getElementById('fromCurrency');
const resultText = document.getElementById('result-text');

async function convertCurrency() {
    const amount = amountInput.value;
    const currency = fromCurrency.value;

    const url = `https://api.exchangerate-api.com/v4/latest/${currency}`;

    try {
        const res = await fetch(url);
        const data = await res.json();

        const rate = data.rates.BDT;
        const result = (amount * rate).toFixed(2);

        resultText.innerText = result;

        let formData = new FormData();
        formData.append('from', currency);
        formData.append('amount', amount);
        formData.append('bdt', result);

        fetch('save.php', { method: 'POST', body: formData });

    } catch (err) {
        resultText.innerText = "Error";
    }
}

amountInput.addEventListener('input', convertCurrency);
fromCurrency.addEventListener('change', convertCurrency);

convertCurrency();