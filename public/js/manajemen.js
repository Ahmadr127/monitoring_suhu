/**
 * Manajemen AJAX Helper
 * Used for User, Unit, and Role management filtering/searching
 */

function initManajemenAjax(config) {
    const tableContainer = document.getElementById(config.containerId);
    const loadingOverlay = document.getElementById('loading-overlay');
    const searchInput = document.getElementById('search-input');
    const filterSelect = config.filterId ? document.getElementById(config.filterId) : null;
    const clearSearchBtn = document.getElementById('clear-search-input');
    const clearFilterBtn = config.clearFilterId ? document.getElementById(config.clearFilterId) : null;
    const filterForm = document.getElementById('ajax-filter-form');
    
    let debounceTimer;

    function fetchData(url = null) {
        if (loadingOverlay) loadingOverlay.classList.remove('d-none');
        
        const search = searchInput ? searchInput.value : '';
        const filterVal = filterSelect ? filterSelect.value : '';
        
        let fetchUrl;
        if (url) {
            const urlObj = new URL(url);
            urlObj.searchParams.set('search', search);
            if (config.filterParam) {
                urlObj.searchParams.set(config.filterParam, filterVal);
            }
            fetchUrl = urlObj.toString();
        } else {
            fetchUrl = `${config.baseUrl}?search=${encodeURIComponent(search)}`;
            if (config.filterParam) {
                fetchUrl += `&${config.filterParam}=${filterVal}`;
            }
        }
        
        fetch(fetchUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server Error:', text);
                    throw new Error('Terjadi kesalahan di server.');
                });
            }
            return response.text();
        })
        .then(html => {
            if (tableContainer) {
                tableContainer.innerHTML = html;
                if (loadingOverlay) {
                    tableContainer.appendChild(loadingOverlay);
                    loadingOverlay.classList.add('d-none');
                }
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            if (loadingOverlay) loadingOverlay.classList.add('d-none');
            alert('Terjadi kesalahan saat memuat data.');
        });
    }

    function toggleClearButtons() {
        if (searchInput) {
            if (searchInput.value.length > 0) {
                if (clearSearchBtn) clearSearchBtn.classList.remove('d-none');
            } else {
                if (clearSearchBtn) clearSearchBtn.classList.add('d-none');
            }
        }

        if (filterSelect && clearFilterBtn) {
            if (filterSelect.value !== "") {
                clearFilterBtn.classList.remove('d-none');
            } else {
                clearFilterBtn.classList.add('d-none');
            }
        }
    }

    // Event Listeners
    if (tableContainer) {
        tableContainer.addEventListener('click', function(e) {
            const link = e.target.closest('.pagination a');
            if (link) {
                e.preventDefault();
                fetchData(link.href);
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            toggleClearButtons();
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchData();
            }, 500);
        });
    }

    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            toggleClearButtons();
            fetchData();
        });
    }

    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            toggleClearButtons();
            fetchData();
        });
    }

    if (clearFilterBtn) {
        clearFilterBtn.addEventListener('click', function() {
            if (filterSelect) filterSelect.value = '';
            toggleClearButtons();
            fetchData();
        });
    }

    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            fetchData();
        });
    }

    // Initial check
    toggleClearButtons();
}
