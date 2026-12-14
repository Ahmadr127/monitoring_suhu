document.addEventListener('DOMContentLoaded', function() {
    // Configuration from window.configSuhu
    const config = window.configSuhu || {};
    const currentTitikId = config.selectedTitikId || "";
    const currentLokasiId = config.selectedLokasiId || "";
    const baseUrl = config.baseUrl || "";
    const csrfToken = config.csrfToken || "";
    
    // Auto-scroll on page load if 'scroll=1' exists in URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('scroll')) {
        setTimeout(() => {
            const el = document.getElementById('monitoring-table');
            if (el) {
                // Ensure we are at the top first if the browser tried to jump (unlikely with query param)
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                
                // Optional: Clean up URL after scroll
                const newUrl = new URL(window.location.href);
                newUrl.searchParams.delete('scroll');
                window.history.replaceState({}, '', newUrl.toString());
            }
        }, 500);
    }

    // Modal Input Population (Manual Entry)
    // Modal Input Population using Event Delegation (for AJAX support)
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-isi-suhu');
        if (btn) {
            const id = btn.getAttribute('data-id');
            const pagi = btn.getAttribute('data-pagi');
            const sore = btn.getAttribute('data-sore');
            const name = btn.getAttribute('data-param-name');
            const date = btn.getAttribute('data-date');
            const stdMin = btn.getAttribute('data-standar-min');
            const stdMax = btn.getAttribute('data-standar-max');
            const satuan = btn.getAttribute('data-satuan') || '';

            if (modalTitle) modalTitle.innerHTML = '<i class="fas fa-edit"></i> Input ' + name;
            if (modalParamId) modalParamId.value = id;
            if (inputPagi) inputPagi.value = pagi;
            if (inputSore) inputSore.value = sore;
            if (modalTanggal) modalTanggal.value = date;

            // Update Standard Info in Modal
            const stdInfo = document.getElementById('modalStandardInfo');
            if (stdInfo) {
                let stdContent = '';
                if (stdMin !== 'null' && stdMin !== '' || stdMax !== 'null' && stdMax !== '') {
                    let valText = '';
                    if (stdMin && stdMin !== 'null' && stdMax && stdMax !== 'null') valText = `Min ${stdMin} ${satuan} | Max ${stdMax} ${satuan}`;
                    else if (stdMin && stdMin !== 'null') valText = `Min ${stdMin} ${satuan}`;
                    else if (stdMax && stdMax !== 'null') valText = `Max ${stdMax} ${satuan}`;
                    
                    stdContent = `
                        <div class="d-flex align-items-center">
                            <small class="text-xs font-weight-bold text-muted uppercase mr-1">Standar:</small>
                            <small class="text-xs font-weight-bold text-primary">${valText}</small>
                        </div>`;
                } else {
                    stdContent = `<small class="text-muted text-xs"><i>Tanpa standar acuan</i></small>`;
                }
                stdInfo.innerHTML = stdContent;
            }
        }
    });

    // Kalender Click Action (AJAX)
    const dateSelectors = document.querySelectorAll('.select-date');
    if (dateSelectors.length > 0) {
        dateSelectors.forEach(btn => {
            btn.addEventListener('click', function() {
                const isoDate = this.getAttribute('data-iso');
                
                // Block future dates
                const todayStr = new Date().toISOString().split('T')[0];
                if (isoDate > todayStr) {
                    alert('Anda tidak dapat mengisi atau melihat data untuk tanggal yang akan datang.');
                    return;
                }

                // Visual Feedback: Active day highlight
                dateSelectors.forEach(d => {
                    const circle = d.querySelector('.rounded-circle');
                    if (circle) circle.style.boxShadow = '';
                });
                const currentCircle = this.querySelector('.rounded-circle');
                if (currentCircle) currentCircle.style.boxShadow = '0 0 0 3px rgba(94, 114, 228, 0.5)';

                // Fetch new data via AJAX
                const url = new URL(window.location.href);
                url.searchParams.set('date', isoDate);
                
                fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    const tableContainer = document.getElementById('monitoring-table');
                    if (tableContainer) {
                        tableContainer.innerHTML = html;
                        
                        // Update browser URL without reload
                        window.history.pushState({}, '', url.toString());
                        
                        // Smooth scroll to table
                        tableContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                })
                .catch(err => {
                    console.error('Error fetching data:', err);
                    alert('Gagal mengambil data. Silakan coba lagi.');
                });
            });
        });
    }
});
