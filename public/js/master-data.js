/**
 * Master Data JS Helper
 * Handles Choices.js and Modal population for Master Data modules
 */

function initChoicesMulti(el, preselected) {
    if (!el) return null;
    const instance = new Choices(el, {
        searchEnabled: true,
        searchPlaceholderValue: 'Ketik untuk mencari...',
        itemSelectText: '',
        removeItemButton: true,
        shouldSort: false,
        placeholder: true,
        placeholderValue: 'Pilih...',
        noResultsText: 'Tidak ditemukan',
        noChoicesText: 'Semua pilihan sudah dipilih',
    });
    if (preselected && preselected.length > 0) {
        instance.setChoiceByValue(preselected.map(String));
    }
    return instance;
}

// Global handler for "Select All" buttons in Choices.js
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('select-all-btn')) {
        e.preventDefault();
        const targetId = e.target.getAttribute('data-target');
        const instance = window.choicesInstances ? window.choicesInstances[targetId] : null;
        const allValuesAttr = e.target.getAttribute('data-all-values');
        
        if (instance && allValuesAttr) {
            try {
                const allValues = JSON.parse(allValuesAttr);
                instance.setChoiceByValue(allValues.map(String));
            } catch (err) {
                console.error('Error parsing all-values for Choices.js', err);
            }
        }
    }
});
