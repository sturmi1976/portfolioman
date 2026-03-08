import DocumentService from '@typo3/core/document-service.js';

DocumentService.ready().then(() => {

    const MAX = 160;

    const initCounter = (textarea) => {

    if (textarea.dataset.metaCounterInit) return;
    textarea.dataset.metaCounterInit = "1";

    const MAX = 160;

    const wrapper = document.createElement('div');
    wrapper.style.marginTop = '6px';

    const barContainer = document.createElement('div');
    barContainer.style.height = '12px';
    barContainer.style.borderRadius = '4px';
    barContainer.style.overflow = 'hidden';
    barContainer.style.background = '#e5e5e5';

    const bar = document.createElement('div');
    bar.style.height = '100%';
    bar.style.width = '0%';
    bar.style.transition = 'width 0.2s ease';

    barContainer.appendChild(bar);

    // Counter Text
    const counterText = document.createElement('div');
    counterText.style.fontSize = '12px';
    counterText.style.marginTop = '4px';
    counterText.style.color = '#666';
    counterText.style.textAlign = 'right';

    wrapper.appendChild(barContainer);
    wrapper.appendChild(counterText);

    textarea.insertAdjacentElement('afterend', wrapper);

    const update = () => {

        const length = textarea.value.length;

        const percent = Math.min((length / MAX) * 100, 100);

        bar.style.width = percent + '%';

        if (length < 140) {
            bar.style.background = '#2e7d32';
        } else if (length < 160) {
            bar.style.background = '#f9a825';
        } else {
            bar.style.background = '#c62828';
        }

        // Rückwärtszähler
        const remaining = Math.max(MAX - length, 0);
        counterText.textContent = remaining + " / " + MAX + " Zeichen verbleibend";
    };

    textarea.addEventListener('input', update);

    update();
};

    const scan = () => {

        document.querySelectorAll('textarea[maxlength="160"]').forEach(initCounter);

    };

    document.addEventListener('typo3:formengine:load', scan);

    // Falls Event schon vorbei ist → sofort scannen
    scan();

});