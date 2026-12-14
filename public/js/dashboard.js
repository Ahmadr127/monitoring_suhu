let currentBulan = document.getElementById('bulanFilter') ? document.getElementById('bulanFilter').value : new Date().getMonth() + 1;
let currentTahun = document.getElementById('tahunFilter') ? document.getElementById('tahunFilter').value : new Date().getFullYear();
let filterVal = $('#titikFilter').length ? $('#titikFilter').val() : '';
let currentTitik = filterVal ? filterVal.split('|')[0] : '';
let currentUnit = filterVal ? filterVal.split('|')[1] : '';
let currentLokasi = filterVal ? filterVal.split('|')[2] : '';
let currentChartType = 'line';

let chartInstances = {}; // Menyimpan main chart per parameter
let axisChartInstances = {}; // Menyimpan sticky Y-axis chart per parameter

let currentMdChartType = 'line';
let currentDetailIndikator = null;
let mdChartMainInstance = null; // Chart utama di modal detail
let mdChartAxisInstance = null; // Axis chart di modal detail

// listBelumPagi & listBelumSore diinisialisasi di Blade


const monthNamesInd = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

$(document).ready(function () {
    if ($('#bulanFilter').length) $('#bulanFilter').on('change', function () {
        currentBulan = $(this).val();
        loadData();
    });
    if ($('#tahunFilter').length) $('#tahunFilter').on('change', function () {
        currentTahun = $(this).val();
        loadData();
    });

    if ($('#titikFilter').length) {
        if (filterVal) {
            currentTitik = filterVal.split('|')[0];
            currentUnit = filterVal.split('|')[1];
            currentLokasi = filterVal.split('|')[2];
        }
        $('#titikFilter').on('change', function () {
            let val = $(this).val();
            if (val) {
                currentTitik = val.split('|')[0];
                currentUnit = val.split('|')[1];
                currentLokasi = val.split('|')[2];
            } else {
                currentTitik = '';
                currentUnit = '';
                currentLokasi = '';
            }
            loadData();
        });
    }

    // Langsung load data saat halaman dibuka
    loadData();

    // Multi-modal stacking fix
    $(document).on('show.bs.modal', '.modal', function () {
        const zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function () {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    });

    $(document).on('hidden.bs.modal', '.modal', function () {
        if ($('.modal:visible').length > 0) {
            // Restore modal-open class if there are still modals open
            setTimeout(function () {
                $(document.body).addClass('modal-open');
            }, 0);
        }
    });
});

window.changeChartType = function (type) {
    currentChartType = type;
    if (type === 'line') {
        $('#btn-line').removeClass('btn-white border-left').addClass('btn-primary active');
        $('#btn-bar').removeClass('btn-primary active').addClass('btn-white border-left');
    } else {
        $('#btn-bar').removeClass('btn-white border-left').addClass('btn-primary active');
        $('#btn-line').removeClass('btn-primary active').addClass('btn-white border-left');
    }
    rebuildCharts();
};

window.changeMdChartType = function (type) {
    currentMdChartType = type;
    if (type === 'line') {
        $('#md-btn-line').removeClass('btn-white border-left').addClass('btn-primary active');
        $('#md-btn-bar').removeClass('btn-primary active').addClass('btn-white border-left');
    } else {
        $('#md-btn-bar').removeClass('btn-white border-left').addClass('btn-primary active');
        $('#md-btn-line').removeClass('btn-primary active').addClass('btn-white border-left');
    }
    if (currentDetailIndikator) {
        renderModalChart(currentDetailIndikator);
    }
};

function loadData(url = null) {
    if ($('#titikFilter').length && !currentTitik) {
        // If there's a filter but no selection, it might be empty or loading
        if ($('#titikFilter option').length > 1) {
            let fval = $('#titikFilter').val();
            if (fval) {
                currentTitik = fval.split('|')[0];
                currentUnit = fval.split('|')[1];
                currentLokasi = fval.split('|')[2];
            }
        }
    }

    $('#chart-container-row').css('opacity', '0.5').html(`
        <div class="col-12 text-center" style="padding: 100px 0;">
            <div class="spinner-border" style="width: 3rem; height: 3rem; color: #007774;"></div>
            <div class="mt-3 font-weight-bold h4" style="color: #007774;">Memuat visualisasi...</div>
        </div>
    `);

    let targetUrl = url || CHART_URL;
    let ajaxData = url ? {} : {
        bulan: currentBulan,
        tahun: currentTahun,
        titik_pantau_id: currentTitik,
        unit_id: currentUnit,
        lokasi_id: currentLokasi
    };

    $.ajax({
        url: targetUrl,
        data: ajaxData,
        success: function (json) {
            renderDashboard(json);
            if (json.pagination) {
                $('#pagination-container').html(json.pagination);
                // Intercept pagination clicks
                $('#pagination-container a').on('click', function (e) {
                    e.preventDefault();
                    loadData($(this).attr('href'));
                    // Scroll to top of filters
                    $('html, body').animate({
                        scrollTop: $("#titikFilter").offset().top - 100
                    }, 500);
                });
            } else {
                $('#pagination-container').html('');
            }
        },
        error: function () {
            $('#chart-container-row').html(`
                <div class="col-12">
                    <div class="card shadow-sm border-0 py-5 text-center mt-3" style="background: #fff5f5; border-radius: 1rem;">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h4 class="text-danger font-weight-bold">Gagal Memuat Data</h4>
                        <p class="text-muted mb-0">Terjadi kesalahan pada server saat mencoba menarik data visualisasi dari form ini. Pastikan relasi Unit dan Lokasinya valid.</p>
                    </div>
                </div>`);
        }
    });
}


let cacheIndicators = [];
let labelsDates = [];

function renderDashboard(json) {
    cacheIndicators = json.indikators;

    // Store lists globally so modals can access them
    window.listBelumPagi = json.stats.list_belum_pagi || [];
    window.listBelumSore = json.stats.list_belum_sore || [];
    window.listMelebihiStandar = json.stats.list_melebihi_standar || [];

    renderTopStats(json.stats);

    const container = document.getElementById('chart-container-row');
    $(container).css('opacity', '0').html('').animate({ opacity: 1 }, 400);

    if (cacheIndicators.length === 0) {
        container.innerHTML = `
            <div class="col-12">
                <div class="card shadow-sm border-0 py-5 text-center mt-3" style="min-height: 300px; display: flex; flex-direction: column; justify-content: center; align-items: center; background: #f8f9fe; border-radius: 1rem;">
                    <div class="icon icon-shape bg-gradient-info text-white rounded-circle shadow mb-4" style="width: 80px; height: 80px;">
                        <i class="ni ni-chart-bar-32 fa-2x"></i>
                    </div>
                    <h3 class="text-dark font-weight-bold">Grafik Belum Tersedia</h3>
                    <p class="text-muted w-75 mb-0">Belum ada parameter suhu yang ditugaskan ke unit atau lokasi ini. <br> Silakan tambahkan parameter di menu <strong>Master Data -> Penugasan Suhu</strong> terlebih dahulu, lalu isikan data untuk menampilkan grafik.</p>
                </div>
            </div>`;
        return;
    }

    Object.values(chartInstances).forEach(c => c.destroy());
    Object.values(axisChartInstances).forEach(c => c.destroy());
    chartInstances = {};
    axisChartInstances = {};

    labelsDates = Array.from({
        length: cacheIndicators[0].pagi.length
    }, (_, i) => i + 1);

    cacheIndicators.forEach(ind => {
        let cardHTML = `
        <div class="col-xl-6 col-lg-6 mb-2 mb-lg-4 card-indikator-item" data-nama="${ind.nama.toLowerCase()}" data-id="${ind.id}">
            <div class="card shadow-sm border-0 h-100" style="cursor: pointer; transition: box-shadow 0.2s ease;" onclick="openDetail(${ind.id})" onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'" onmouseout="this.style.boxShadow=''" title="Klik untuk melihat rincian">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <p class="text-muted text-xs mb-0 text-uppercase" style="letter-spacing:0.06em; font-weight:600;"><i class="fas fa-map-marker-alt mr-1"></i> ${ind.lokasi}</p>
                            <h4 class="mb-0 text-dark font-weight-bold">${ind.nama}</h4>
                        </div>
                        <div class="d-flex small align-items-center" style="gap:15px; background: rgba(255,255,255,0.7); padding: 4px 12px; border-radius: 20px; border: 1px solid #e9ecef;">
                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span class="badge badge-dot mr-1"><i style="background:#007774"></i></span>Pagi</span>
                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span class="badge badge-dot mr-1"><i style="background:#ffd60a"></i></span>Sore</span>
                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span class="badge badge-dot mr-1"><i style="background:#5e72e4"></i></span>Standar</span>
                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span class="badge badge-dot mr-1"><i style="background:#d90429"></i></span>Abnormal</span>
                        </div>
                    </div>
                    <div class="chart-container-height" style="position: relative;" id="chart-wrapper-${ind.id}">
                        <!-- Skeleton Loader -->
                        <div class="chart-skeleton d-flex flex-column align-items-center justify-content-center h-100 w-100 text-muted" style="background-color: #f8f9fe; border-radius: 4px; position: absolute; z-index: 10; transition: opacity 0.3s;">
                            <div class="spinner-border spinner-border-sm mb-2 text-primary" role="status"></div>
                            <small class="font-weight-bold">Menyiapkan grafik...</small>
                        </div>
                        
                        <div class="chart-content" style="opacity: 0; transition: opacity 0.3s;">
                            <div class="chart-container-height" style="position: absolute; left: 0; top: 0; width: 85px; background: white; z-index: 5;">
                                <canvas id="chart-axis-${ind.id}" class="chart-canvas-height" style="width: 85px !important;"></canvas>
                            </div>
                            <div class="chart-scroll-wrapper chart-container-height" style="position: absolute; left: 85px; top: 0; right: 0; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch;">
                                <div class="chart-canvas-height" style="min-width: 1200px;">
                                    <canvas id="chart-main-${ind.id}" class="chart-canvas-height" style="width: 1200px !important;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
        container.innerHTML += cardHTML;
    });

    // --- LAZY LOADING OBSERVER ---
    if ('IntersectionObserver' in window) {
        let options = {
            root: null,
            rootMargin: '100px', // Load sedikit lebih cepat sebelum masuk layar
            threshold: 0.1
        };

        let observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    let card = entry.target;
                    let indId = parseInt(card.getAttribute('data-id'));
                    let indData = cacheIndicators.find(i => i.id === indId);

                    if (indData) {
                        // Gambar chart MENTAH terlebih dahulu sebelum ditampilkan (agar ukurannya presisi)
                        drawOriginalChartSetup(indData);

                        // Setelah digambar, beri sedikit jeda kemudian fade in grafik
                        setTimeout(() => {
                            let wrapper = document.getElementById(`chart-wrapper-${indId}`);
                            if (wrapper) {
                                let skeleton = wrapper.querySelector('.chart-skeleton');
                                let content = wrapper.querySelector('.chart-content');

                                if (skeleton && content) {
                                    skeleton.style.opacity = '0';
                                    content.style.opacity = '1';

                                    // Remove skeleton completely after transition
                                    setTimeout(() => skeleton.remove(), 300);
                                }
                            }
                        }, 150);

                        // Stop observing setelah digambar
                        observer.unobserve(card);
                    }
                }
            });
        }, options);

        // Pasang observer ke semua indikator item
        document.querySelectorAll('.card-indikator-item').forEach(card => {
            observer.observe(card);
        });
    } else {
        // Fallback untuk browser sangat lama yang tidak dukung IntersectionObserver
        document.querySelectorAll('.chart-skeleton').forEach(el => el.style.opacity = '0');
        document.querySelectorAll('.chart-content').forEach(el => el.style.opacity = '1');
        cacheIndicators.forEach(ind => {
            drawOriginalChartSetup(ind);
        });
    }
}

window.searchIndikator = function () {
    let input = document.getElementById('indicatorSearch').value.toLowerCase();
    let cards = document.getElementsByClassName('card-indikator-item');

    for (let i = 0; i < cards.length; i++) {
        let nama = cards[i].getAttribute('data-nama');
        if (nama.indexOf(input) > -1) {
            cards[i].style.display = "";
        } else {
            cards[i].style.display = "none";
        }
    }
};

function hexToRgb(hex) {
    var result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? parseInt(result[1], 16) + ', ' + parseInt(result[2], 16) + ', ' + parseInt(result[3], 16) :
        '0, 0, 0';
}

function getMaxVal(arr1, arr2) {
    const merged = [...arr1, ...arr2].filter(v => v !== null);
    return merged.length ? Math.max(...merged) : 10;
}

function calculateChartBounds(ind) {
    let allValues = [...ind.pagi, ...ind.sore];
    if (ind.standar_min !== null) allValues.push(parseFloat(ind.standar_min));
    if (ind.standar_max !== null) allValues.push(parseFloat(ind.standar_max));

    let filtered = allValues.filter(v => v !== null);
    let minVal = filtered.length ? Math.min(...filtered) : 0;
    let maxVal = filtered.length ? Math.max(...filtered) : 10;

    let strictMin = Math.floor(minVal / 10) * 10;
    let strictMax = Math.ceil(maxVal / 10) * 10;

    // Buffer: Pastikan garis standar tidak mepet ke border atas/bawah
    if (maxVal - strictMax > -5) strictMax += 10;
    if (minVal - strictMin < 5) strictMin -= 10;

    // Global constraints for positive units (like humidity)
    if (minVal >= 0 && strictMin < 0) strictMin = 0;
    if (maxVal <= 0 && strictMax > 0) strictMax = 0;

    return { min: strictMin, max: strictMax };
}

function buildDataset(ind, type) {
    var colorPagi = '#007774'; // Deep Teal Green
    var colorSore = '#ffd60a'; // Bright Yellow
    var colorAbnormal = '#d90429'; // Pure Red
    var colorStandard = '#5e72e4'; // Argon Primary Blue

    const min = ind.standar_min !== null ? parseFloat(ind.standar_min) : null;
    const max = ind.standar_max !== null ? parseFloat(ind.standar_max) : null;

    let labelMin = 'Batas Min Standar';
    let labelMax = 'Batas Max Standar';

    // Jika rentangnya bernilai negatif (freezer), user menganggap angka mutlak yg lebih besar sebagai Max (Kedinginan Maksimal)
    // Contoh: min = -25, max = -15. User ingin -25 dibilang Max.
    if (min !== null && max !== null && min < 0 && max < 0 && Math.abs(min) > Math.abs(max)) {
        labelMin = 'Batas Max Standar';
        labelMax = 'Batas Min Standar';
    }

    const getPointStyling = (data, baseColor) => {
        return data.map(val => {
            if (val === null) return baseColor;
            const isAbnormal = (min !== null && val < min) || (max !== null && val > max);
            return isAbnormal ? colorAbnormal : baseColor;
        });
    };

    const getPointRadius = (data) => {
        return data.map(val => {
            if (val === null) return 0;
            const isAbnormal = (min !== null && val < min) || (max !== null && val > max);
            return isAbnormal ? 8 : 5;
        });
    };

    const getPointBorderWidth = (data) => {
        return data.map(val => {
            if (val === null) return 2;
            const isAbnormal = (min !== null && val < min) || (max !== null && val > max);
            return isAbnormal ? 3 : 2;
        });
    };

    const getPointStyle = (data) => {
        return data.map(val => {
            if (val === null) return 'circle';
            const isAbnormal = (min !== null && val < min) || (max !== null && val > max);
            return isAbnormal ? 'rectRot' : 'circle';
        });
    };

    const getBackgroundColor = (data, baseColor) => {
        if (type === 'line') {
            return 'rgba(' + hexToRgb(baseColor) + ', 0.1)';
        }
        return getPointStyling(data, baseColor);
    };

    const getBorderColor = (data, baseColor) => {
        if (type === 'line') {
            return baseColor;
        }
        return getPointStyling(data, baseColor);
    };

    let datasets = [{
        label: 'Pagi',
        data: ind.pagi,
        borderColor: getBorderColor(ind.pagi, colorPagi),
        backgroundColor: getBackgroundColor(ind.pagi, colorPagi),
        borderWidth: 3,
        pointBackgroundColor: getPointStyling(ind.pagi, colorPagi),
        pointBorderColor: '#fff',
        pointBorderWidth: getPointBorderWidth(ind.pagi),
        pointRadius: type === 'line' ? getPointRadius(ind.pagi) : 0,
        pointStyle: getPointStyle(ind.pagi),
        pointHitRadius: 20,
        pointHoverRadius: 10,
        lineTension: 0.4,
        fill: type === 'line' ? 'origin' : false,
        zIndex: 50
    }, {
        label: 'Sore',
        data: ind.sore,
        borderColor: getBorderColor(ind.sore, colorSore),
        backgroundColor: getBackgroundColor(ind.sore, colorSore),
        borderWidth: 3,
        pointBackgroundColor: getPointStyling(ind.sore, colorSore),
        pointBorderColor: '#fff',
        pointBorderWidth: getPointBorderWidth(ind.sore),
        pointRadius: type === 'line' ? getPointRadius(ind.sore) : 0,
        pointStyle: getPointStyle(ind.sore),
        pointHitRadius: 20,
        pointHoverRadius: 7,
        lineTension: 0.4,
        fill: type === 'line' ? 'origin' : false,
        zIndex: 50
    }];

    // Add Standard Area Shading & Lines
    if (min !== null && max !== null) {
        // Shaded Area between Min & Max
        datasets.push({
            type: 'line',
            xAxisID: 'x-axis-line',
            label: 'Area Standar',
            data: Array(ind.pagi.length).fill(max),
            borderColor: 'transparent',
            backgroundColor: 'rgba(94, 114, 228, 0.08)',
            fill: '+1', // Fill down to the next dataset (Min Standar)
            pointRadius: 0,
            pointHitRadius: 0,
            hoverRadius: 0,
            zIndex: 1
        });
    }

    if (min !== null) {
        datasets.push({
            type: 'line',
            xAxisID: 'x-axis-line',
            label: labelMin,
            data: Array(ind.pagi.length).fill(min),
            borderColor: colorStandard,
            borderWidth: 2,
            borderDash: [5, 5],
            fill: false,
            pointRadius: 0,
            pointHoverRadius: 5, // Make line points appear on hover
            pointHitRadius: 10,
            pointBackgroundColor: colorStandard,
            labelVisibility: 'hidden',
            zIndex: 5
        });
    }
    if (max !== null) {
        datasets.push({
            type: 'line',
            xAxisID: 'x-axis-line',
            label: labelMax,
            data: Array(ind.pagi.length).fill(max),
            borderColor: colorStandard,
            borderWidth: 2,
            borderDash: [5, 5],
            fill: false,
            pointRadius: 0,
            pointHoverRadius: 5,
            pointHitRadius: 10,
            pointBackgroundColor: colorStandard,
            labelVisibility: 'hidden',
            zIndex: 5
        });
    }

    return datasets;
}

function drawOriginalChartSetup(ind) {
    var ctxMain = document.getElementById(`chart-main-${ind.id}`);
    var ctxAxis = document.getElementById(`chart-axis-${ind.id}`);
    if (!ctxMain || !ctxAxis) return;

    var ctxM = ctxMain.getContext('2d');
    var ctxA = ctxAxis.getContext('2d');

    const bounds = calculateChartBounds(ind);
    var strictMin = bounds.min;
    var strictMax = bounds.max;

    var datasetConfig = buildDataset(ind, currentChartType);

    chartInstances[ind.id] = new Chart(ctxM, {
        type: currentChartType,
        data: {
            labels: labelsDates,
            datasets: datasetConfig
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 0,
                    right: 0
                }
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        display: true,
                        color: '#e9ecef',
                        zeroLineColor: '#e9ecef',
                        drawOnChartArea: true,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: false,
                        min: strictMin,
                        max: strictMax,
                        stepSize: 10
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: true,
                        color: '#e9ecef',
                        zeroLineColor: '#e9ecef',
                        drawOnChartArea: true,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        fontColor: '#8898aa',
                        padding: 10
                    }
                }, {
                    id: 'x-axis-line',
                    type: 'category',
                    display: false,
                    offset: false
                }]
            },
            legend: {
                display: false
            },
            hover: {
                mode: 'point',
                intersect: true
            },
            tooltips: {
                mode: 'point',
                intersect: true,
                backgroundColor: 'rgba(50, 50, 50, 0.9)',
                titleFontColor: '#ffffff',
                bodyFontColor: '#ffffff',
                displayColors: false,
                cornerRadius: 4,
                callbacks: {
                    title: function (tooltipItems, data) {
                        const day = tooltipItems[0].xLabel;
                        return day + ' ' + monthNamesInd[currentBulan - 1] + ' ' + currentTahun;
                    },
                    label: function (tooltipItem, chart) {
                        const ds = chart.datasets[tooltipItem.datasetIndex];
                        if (ds.label.includes('Area')) return null;
                        if (ds.label.includes('Batas')) {
                            return ds.label + ': ' + tooltipItem.yLabel + ind.satuan;
                        }
                        return ds.label + ': ' + tooltipItem.yLabel + ind.satuan;
                    },
                    afterBody: function (tooltipItems, data) {
                        // Check if we are hovering a regular data point
                        const firstItem = tooltipItems[0];
                        const ds = data.datasets[firstItem.datasetIndex];

                        if (!ds.label.includes('Batas') && !ds.label.includes('Area')) {
                            let lines = [];
                            if (ind.standar_min !== null || ind.standar_max !== null) {
                                lines.push('');
                                lines.push('Rentang Standar: ' + (ind.standar_min ?? '-') + ' s/d ' + (ind.standar_max ?? '-') + ' ' + ind.satuan);
                            }
                            return lines;
                        }
                        return [];
                    }
                }
            }
        }
    });

    axisChartInstances[ind.id] = new Chart(ctxA, {
        type: 'line',
        data: {
            labels: labelsDates,
            datasets: [{
                data: []
            }, {
                data: []
            }]
        },
        options: {
            maintainAspectRatio: false,
            animation: false,
            responsive: true,
            layout: {
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 0,
                    right: 0
                }
            },
            legend: {
                display: false
            },
            tooltips: {
                enabled: false
            },
            scales: {
                xAxes: [{
                    display: true,
                    gridLines: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        fontColor: 'transparent',
                        padding: 10
                    }
                }],
                yAxes: [{
                    display: true,
                    position: 'left',
                    gridLines: {
                        color: 'transparent',
                        zeroLineColor: 'transparent',
                        drawBorder: false
                    },
                    ticks: {
                        min: strictMin,
                        max: strictMax,
                        stepSize: 10,
                        fontColor: '#8898aa',
                        padding: 5,
                        callback: function (value) {
                            // Bonus: Adaptif label agar tidak terlalu panjang
                            return value.toString().length > 4
                                ? value.toFixed(1) + ' ' + ind.satuan
                                : value + ' ' + ind.satuan;
                        }
                    }
                }]
            }
        }
    });
}

function rebuildCharts() {
    cacheIndicators.forEach(ind => {
        // Hanya gambar ulang jika chart tersebut sudah pernah dirender oleh observer
        if (chartInstances[ind.id] || axisChartInstances[ind.id]) {
            if (chartInstances[ind.id]) chartInstances[ind.id].destroy();
            if (axisChartInstances[ind.id]) axisChartInstances[ind.id].destroy();
            drawOriginalChartSetup(ind);
        }
    });
}

function renderTopStats(stats) {
    if (!stats) return;

    const isGlobal = stats.is_global;

    // 1. Total Suhu
    if (document.getElementById('stat-total-suhu')) {
        document.getElementById('stat-total-suhu').innerText = stats.total_suhu;
    }
    if (document.getElementById('stat-label-total')) {
        document.getElementById('stat-label-total').innerText = isGlobal ? 'Total Form' : 'Form Pemantauan';
    }
    if (document.getElementById('stat-unit-name-1')) {
        document.getElementById('stat-unit-name-1').innerText = isGlobal ? 'Jumlah form pemantauan di sistem' : 'Jumlah form pemantauan unit Anda (Hari ini)';
    }

    // 2. Status Pagi
    if (document.getElementById('stat-status-pagi')) {
        const pagiVal = stats.status_pagi;
        const isSuccess = isGlobal ? (pagiVal == 0) : (pagiVal === 'Sudah');

        document.getElementById('stat-status-pagi').innerText = pagiVal;

        const label = document.getElementById('stat-label-pagi');
        if (label) {
            label.innerText = isGlobal ? 'Suhu Pagi' : 'Status Isi Pagi';
            label.className = `card-title text-uppercase text-muted mb-0 ${isSuccess ? 'text-success' : 'text-danger'}`;
        }

        const subLabel = document.getElementById('stat-unit-name-pagi');
        if (subLabel) {
            subLabel.innerText = isGlobal ? 'List suhu pagi yang belum terisi bulan ini' : 'Input shift pagi (Hari ini)';
        }

        const icon = document.getElementById('stat-icon-pagi');
        if (icon) {
            icon.className = `icon icon-shape ${isSuccess ? 'bg-success' : 'bg-danger'} text-white rounded-circle shadow`;
        }
    }

    // 3. Status Sore
    if (document.getElementById('stat-status-sore')) {
        const soreVal = stats.status_sore;
        const isSuccess = isGlobal ? (soreVal == 0) : (soreVal === 'Sudah' || !stats.is_sore_time);

        document.getElementById('stat-status-sore').innerText = soreVal;

        const label = document.getElementById('stat-label-sore');
        if (label) {
            label.innerText = isGlobal ? 'Suhu Sore' : 'Status Isi Sore';
            label.className = `card-title text-uppercase text-muted mb-0 ${isSuccess ? 'text-success' : 'text-danger'}`;
        }

        const subLabel = document.getElementById('stat-unit-name-sore');
        if (subLabel) {
            subLabel.innerText = isGlobal ? 'List suhu sore yang belum terisi bulan ini' : 'Input shift sore (Hari ini)';
        }

        const icon = document.getElementById('stat-icon-sore');
        if (icon) {
            icon.className = `icon icon-shape ${isSuccess ? 'bg-success' : 'bg-danger'} text-white rounded-circle shadow`;
        }
    }

    // 5. Update Notification Banner Reactive
    if (!isGlobal && document.getElementById('banner-container')) {
        const pagiBelum = stats.status_pagi === 'Belum';
        const soreBelum = stats.status_sore === 'Belum' && stats.is_sore_time;

        const bannerAlert = document.getElementById('status-alert');
        const bannerIcon = document.getElementById('status-icon');
        const bannerIconContainer = document.getElementById('status-icon-container');
        const bannerTitle = document.getElementById('status-title');
        const bannerText = document.getElementById('status-text');
        const bannerAction = document.getElementById('status-action-container');

        if (pagiBelum || soreBelum) {
            // Show Warning Banner
            if (bannerAlert) {
                bannerAlert.className = "alert alert-warning border-0 shadow-sm mb-0 d-flex align-items-center";
                bannerAlert.style.background = "#fb6340";
            }
            if (bannerIcon) bannerIcon.className = "ni ni-bell-55";
            if (bannerIconContainer) bannerIconContainer.className = "icon icon-shape bg-white text-warning rounded-circle shadow mr-3";
            if (bannerTitle) bannerTitle.innerText = "Pengingat Pengisian Suhu";
            
            let msg = `Halo, hari ini Anda `;
            if (pagiBelum) msg += "belum mengisi suhu pagi";
            if (pagiBelum && soreBelum) msg += " dan ";
            if (soreBelum) msg += "belum mengisi suhu sore";
            msg += ". Mohon segera dilengkapi.";
            if (bannerText) bannerText.innerText = msg;
            
            if (bannerAction) bannerAction.style.display = "block";
        } else {
            // Show Success Banner
            if (bannerAlert) {
                bannerAlert.className = "alert alert-success border-0 shadow-sm mb-0 d-flex align-items-center";
                bannerAlert.style.background = "#2dce89";
            }
            if (bannerIcon) bannerIcon.className = "ni ni-check-bold";
            if (bannerIconContainer) bannerIconContainer.className = "icon icon-shape bg-white text-success rounded-circle shadow mr-3";
            if (bannerTitle) bannerTitle.innerText = "Status Pengisian Lengkap";
            if (bannerText) bannerText.innerText = "Terima kasih, Anda telah menyelesaikan pengisian suhu pagi dan sore untuk hari ini.";
            if (bannerAction) bannerAction.style.display = "none";
        }
    }

    // 4. Total User / Unit & Unit Name
    if (document.getElementById('stat-total-user')) {
        const valLast = isGlobal ? (stats.status_melebihi || 0) : stats.total_user;
        document.getElementById('stat-total-user').innerText = valLast;
    }
    if (document.getElementById('stat-label-last')) {
        const labelLast = isGlobal ? 'Suhu Tidak Sesuai Standar' : 'Pegawai Unit';
        const el = document.getElementById('stat-label-last');
        el.innerText = labelLast;

        if (isGlobal) {
            const valMelebihi = stats.status_melebihi || 0;
            if (valMelebihi > 0) el.classList.add('text-danger');
            else el.classList.remove('text-danger');
        }
    }
    if (document.getElementById('stat-unit-name-2')) {
        document.getElementById('stat-unit-name-2').innerText = isGlobal ? "Data suhu tidak sesuai standar bulan ini" : (stats.unit_name || 'Unit');
    }
}

const whiteBackgroundPlugin = {
    id: 'whiteBackground',
    beforeDraw(chart) {
        const { ctx, width, height } = chart;
        ctx.save();
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);
        ctx.restore();
    }
};

window.openDetail = function (id) {
    const ind = cacheIndicators.find(i => i.id === id);
    if (!ind) return;
    currentDetailIndikator = ind;

    document.getElementById('mdIndikatorTitle').innerHTML = ind.nama;
    document.getElementById('mdIndikatorUnit').innerHTML = `<i class="fas fa-map-marker-alt mr-1"></i> ${ind.lokasi}`;
    document.getElementById('mdIndikatorTitleBody').innerHTML =
        `<i class="fas fa-chart-area text-primary mr-2"></i>Grafik Harian`;

    const tbody = document.getElementById('mdMatrixBody');
    tbody.innerHTML = '';

    for (let i = 0; i < ind.pagi.length; i++) {
        let vPagi = ind.pagi[i] !== null ? ind.pagi[i] : null;
        let vSore = ind.sore[i] !== null ? ind.sore[i] : null;
        let bPagi = vPagi !== null ?
            `<span class="badge badge-pill shadow-sm" style="background:#007774; color:#fff; font-size:0.8rem; padding: 5px 10px; font-weight:700;">${vPagi} ${ind.satuan}</span>` :
            `<span class="text-muted">—</span>`;
        let bSore = vSore !== null ?
            `<span class="badge badge-pill shadow-sm" style="background:#ffd60a; color:#000; font-size:0.8rem; padding: 5px 10px; font-weight:700;">${vSore} ${ind.satuan}</span>` :
            `<span class="text-muted">—</span>`;
        tbody.innerHTML += `
            <tr id="md-row-${i + 1}" class="md-table-row">
                <td class="font-weight-bold align-middle text-left">${i + 1}</td>
                <td class="align-middle">${bPagi}</td>
                <td class="align-middle">${bSore}</td>
            </tr>`;
    }

    $('#modalDetailChart').modal('show');

    setTimeout(() => {
        renderModalChart(ind);
    }, 250);
}

function renderModalChart(ind) {
    var ctxMain = document.getElementById('mdChartCanvasMain');
    var ctxAxis = document.getElementById('mdChartCanvasAxis');
    if (!ctxMain || !ctxAxis) return;

    if (mdChartMainInstance) mdChartMainInstance.destroy();
    if (mdChartAxisInstance) mdChartAxisInstance.destroy();

    var ctxM = ctxMain.getContext('2d');
    var ctxA = ctxAxis.getContext('2d');

    const bounds = calculateChartBounds(ind);
    var strictMin = bounds.min;
    var strictMax = bounds.max;

    var datasetConfig = buildDataset(ind, currentMdChartType);

    mdChartMainInstance = new Chart(ctxM, {
        type: currentMdChartType,
        data: {
            labels: labelsDates,
            datasets: datasetConfig
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 0,
                    right: 0
                }
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        display: true,
                        color: '#e9ecef',
                        zeroLineColor: '#e9ecef',
                        drawOnChartArea: true,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: false,
                        min: strictMin,
                        max: strictMax,
                        stepSize: 10,
                        stepSize: 10
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: true,
                        color: '#e9ecef',
                        zeroLineColor: '#e9ecef',
                        drawOnChartArea: true,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        fontColor: '#8898aa',
                        padding: 10
                    }
                }, {
                    id: 'x-axis-line',
                    type: 'category',
                    display: false,
                    offset: false
                }]
            },
            legend: {
                display: false
            },
            hover: {
                mode: 'point',
                intersect: true
            },
            tooltips: {
                mode: 'point',
                intersect: true,
                backgroundColor: 'rgba(50, 50, 50, 0.9)',
                titleFontColor: '#ffffff',
                bodyFontColor: '#ffffff',
                displayColors: true,
                cornerRadius: 4,
                callbacks: {
                    title: function (tooltipItems, data) {
                        const day = tooltipItems[0].xLabel;
                        return day + ' ' + monthNamesInd[currentBulan - 1] + ' ' + currentTahun;
                    },
                    label: function (tooltipItem, chart) {
                        const ds = chart.datasets[tooltipItem.datasetIndex];
                        if (ds.label && ds.label.includes('Area')) return null;
                        if (ds.label && ds.label.includes('Batas')) {
                            return ds.label + ': ' + tooltipItem.yLabel + ind.satuan;
                        }
                        return ds.label + ': ' + tooltipItem.yLabel + ind.satuan;
                    },
                    afterBody: function (tooltipItems, data) {
                        const firstItem = tooltipItems[0];
                        const ds = data.datasets[firstItem.datasetIndex];

                        if (ds.label && !ds.label.includes('Batas') && !ds.label.includes('Area')) {
                            let lines = [];
                            if (ind.standar_min !== null || ind.standar_max !== null) {
                                lines.push('');
                                lines.push('Rentang Standar: ' + (ind.standar_min ?? '-') + ' s/d ' + (ind.standar_max ?? '-') + ' ' + ind.satuan);
                            }
                            return lines;
                        }
                        return [];
                    }
                }
            },
            onHover: function (event, chartElement) {
                // Reset all highlights initially
                const rows = document.querySelectorAll('.md-table-row');
                rows.forEach(r => r.classList.remove('highlight-row'));

                // Only apply highlight if mouse is EXACTLY on a point (intersect: true behavior)
                if (chartElement && chartElement.length > 0) {
                    const index = chartElement[0]._index;
                    const targetRow = document.getElementById(`md-row-${index + 1}`);
                    if (targetRow) {
                        targetRow.classList.add('highlight-row');

                        // Smoothly scroll the table container to this row
                        const container = document.querySelector('.md-table-container');
                        if (container) {
                            const rowTop = targetRow.offsetTop;
                            const containerHeight = container.offsetHeight;
                            // Center the row in the scroll view
                            container.scrollTop = rowTop - (containerHeight / 2) + (targetRow.offsetHeight / 2);
                        }
                    }
                }
            }
        }
    });

    mdChartAxisInstance = new Chart(ctxA, {
        type: 'line',
        data: {
            labels: labelsDates,
            datasets: [{
                data: []
            }, {
                data: []
            }]
        },
        options: {
            maintainAspectRatio: false,
            animation: false,
            responsive: true,
            layout: {
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 0,
                    right: 0
                }
            },
            legend: {
                display: false
            },
            tooltips: {
                enabled: false
            },
            scales: {
                xAxes: [{
                    display: true,
                    gridLines: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        fontColor: 'transparent',
                        padding: 10
                    }
                }],
                yAxes: [{
                    display: true,
                    position: 'left',
                    gridLines: {
                        color: 'transparent',
                        zeroLineColor: 'transparent',
                        drawBorder: false
                    },
                    ticks: {
                        min: strictMin,
                        max: strictMax,
                        stepSize: 10,
                        fontColor: '#8898aa',
                        padding: 5,
                        callback: function (value) {
                            // Bonus: Adaptif label agar tidak terlalu panjang
                            return value.toString().length > 4
                                ? value.toFixed(1) + ' ' + ind.satuan
                                : value + ' ' + ind.satuan;
                        }
                    }
                }]
            }
        }
    });
}

/**
 * Menampilkan modal detail unit/form/parameter yang belum diisi
 * @param {string} type 'pagi' atau 'sore'
 */
window.showBelumIsi = function (type) {
    const list = type === 'pagi' ? window.listBelumPagi : window.listBelumSore;
    const title = type === 'pagi' ? 'Rekap Belum Isi Suhu - Pagi' : 'Rekap Belum Isi Suhu - Sore';

    // Reset Side Panel
    closeSidePanel('belumIsi', true);

    $('#modalBelumIsiTitle').text(title);
    const tbody = $('#tableBelumIsiBody');
    const locationFilter = $('#filterLokasiBelumIsi');

    tbody.empty();
    locationFilter.empty().append('<option value="">-- Semua Lokasi --</option>');

    if (!list || list.length === 0) {
        tbody.append('<tr><td colspan="5" class="text-center text-muted py-4">Semua unit telah mengisi data untuk shift ini.</td></tr>');
    } else {
        const locations = new Set();
        list.forEach(item => locations.add(item.lokasi));
        Array.from(locations).sort().forEach(loc => {
            locationFilter.append(`<option value="${loc}">${loc}</option>`);
        });

        const renderRows = (filterLoc = '') => {
            tbody.empty();
            let i = 1;
            let found = false;

            list.forEach((entry, index) => {
                const matchLoc = filterLoc === '' || entry.lokasi === filterLoc;
                if (matchLoc) {
                    found = true;
                    // Always use badge-danger for missing data summary as requested
                    tbody.append(`
                        <tr class="rekap-row">
                            <td class="text-muted text-center align-middle">${i++}</td>
                            <td class="align-middle font-weight-bold text-dark">${entry.lokasi}</td>
                            <td class="align-middle">${entry.form}</td>
                            <td class="text-center align-middle">
                                <span class="text-danger font-weight-bold" style="font-size: 0.9rem;">
                                    ${entry.count} Hari Belum Isi
                                </span>
                            </td>
                            <td class="text-center align-middle">
                                <button class="btn btn-sm btn-primary shadow-none px-3" style="border-radius: 6px;" onclick="openRekapDetail(${index}, '${type}')">
                                    Detail <i class="fas fa-arrow-right ml-1"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                }
            });

            if (!found) {
                tbody.append('<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data yang sesuai dengan filter.</td></tr>');
            }
        };

        renderRows();

        locationFilter.off('change').on('change', function () {
            renderRows($(this).val());
        });
    }

    $('#modalBelumIsi').modal('show');
};

/**
 * Menampilkan modal detail unit/form/parameter yang melebihi standar
 */
window.showMelebihiStandar = function () {
    $('#modalMelebihiStandarTitle').text('Rekap Suhu Tidak Sesuai Standar');

    // Reset Side Panel
    closeSidePanel('melebihi', true);

    const tbody = $('#tableMelebihiStandarBody');
    const locationFilter = $('#filterLokasiMelebihi');
    const list = window.listMelebihiStandar;

    tbody.empty();
    locationFilter.empty().append('<option value="">-- Semua Lokasi --</option>');

    if (!list || list.length === 0) {
        tbody.append('<tr><td colspan="5" class="text-center text-muted py-4">Semua unit berada dalam batas standar suhu.</td></tr>');
    } else {
        const locations = new Set();
        list.forEach(item => locations.add(item.lokasi));
        Array.from(locations).sort().forEach(loc => {
            locationFilter.append(`<option value="${loc}">${loc}</option>`);
        });

        const renderRows = (filterLoc = '') => {
            tbody.empty();
            let i = 1;
            let found = false;

            list.forEach((entry, index) => {
                const matchLoc = filterLoc === '' || entry.lokasi === filterLoc;
                if (matchLoc) {
                    found = true;
                    tbody.append(`
                        <tr class="rekap-row">
                            <td class="text-muted text-center align-middle">${i++}</td>
                            <td class="align-middle font-weight-bold text-dark">${entry.lokasi}</td>
                            <td class="align-middle">${entry.form}</td>
                            <td class="text-center align-middle">
                                <span class="text-danger font-weight-bold" style="font-size: 0.9rem;">
                                    ${entry.count} Kejadian
                                </span>
                            </td>
                            <td class="text-center align-middle">
                                <button class="btn btn-sm btn-primary shadow-none px-3" style="border-radius: 6px;" onclick="openRekapDetail(${index}, 'melebihi')">
                                    Detail <i class="fas fa-arrow-right ml-1"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                }
            });

            if (!found) {
                tbody.append('<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data yang sesuai dengan filter.</td></tr>');
            }
        };

        renderRows();

        locationFilter.off('change').on('change', function () {
            renderRows($(this).val());
        });
    }

    $('#modalMelebihiStandar').modal('show');
};

/**
 * Menampilkan rincian detail (tanggal & parameter) ke Side Panel
 * @param {number} index Index dari array data
 * @param {string} type 'pagi', 'sore', atau 'melebihi'
 */
window.openRekapDetail = function (index, type) {
    let entry;
    let isMelebihi = type === 'melebihi';
    const prefix = isMelebihi ? 'melebihi' : 'belumIsi';

    if (type === 'pagi') entry = window.listBelumPagi[index];
    else if (type === 'sore') entry = window.listBelumSore[index];
    else if (isMelebihi) entry = window.listMelebihiStandar[index];

    if (!entry) return;

    // Set Title & Subtitle
    if (isMelebihi) {
        $('#rdTitleMelebihi').text(entry.form);
        $('#rdSubtitleMelebihi').text(entry.lokasi);
    } else {
        $('#rdTitlePagiSore').text(entry.form);
        $('#rdSubtitlePagiSore').text(entry.lokasi);
    }

    const container = $(`#tableRekapDetailBody${isMelebihi ? 'Melebihi' : 'PagiSore'}`);
    container.empty();

    entry.details.forEach(det => {
        if (isMelebihi) {
            // Flatten each parameter into its own row for tabular clarity
            det.parameter_details.forEach(p => {
                container.append(`
                    <tr class="rekap-row">
                        <td class="px-3 py-3 font-weight-bold text-dark align-middle" style="width: 120px;">${det.tanggal}</td>
                        <td class="px-3 py-3 align-middle">
                            <div class="text-dark font-weight-600">${p.nama}</div>
                            <div class="text-xs text-muted uppercase opacity-7" style="font-size: 0.6rem;">${p.waktu}</div>
                        </td>
                        <td class="px-3 py-3 align-middle text-center text-danger font-weight-bold" style="font-size: 0.95rem;">
                            ${p.nilai}${p.satuan}
                        </td>
                        <td class="px-3 py-3 align-middle text-center text-muted" style="font-size: 0.85rem;">
                            ${p.standar}
                        </td>
                    </tr>
                `);
            });
        } else {
            container.append(`
                <tr class="rekap-row">
                    <td class="px-3 py-3 font-weight-bold text-dark align-middle" style="width: 120px;">${det.tanggal}</td>
                    <td class="px-3 py-3 align-middle">
                        <div class="text-dark font-weight-600">${det.parameter}</div>
                    </td>
                </tr>
            `);
        }
    });

    // Animation Logic
    const prefix_id = isMelebihi ? 'melebihi' : 'belumIsi';
    const dialog = $(`#modal${isMelebihi ? 'MelebihiStandar' : 'BelumIsi'}Dialog`);
    const tableCol = $(`#${prefix_id}TableCol`);
    const detailCol = $(`#${prefix_id}DetailCol`);
    const isMobile = window.innerWidth < 768;

    if (isMobile) {
        // Mobile: Switch visibility (Replace summary with detail)
        tableCol.addClass('d-none');
        detailCol.removeClass('d-none');
        setTimeout(() => {
            detailCol.css({ 'transform': 'translateX(0)', 'opacity': '1' });
        }, 50);
    } else {
        // Desktop: Parallel layout
        dialog.css('max-width', '1270px');
        detailCol.removeClass('d-none');
        setTimeout(() => {
            detailCol.css({ 'transform': 'translateX(0)', 'opacity': '1' });
        }, 50);
    }
};

/**
 * Menutup side panel dan mengembalikan modal ke ukuran semula
 */
window.closeSidePanel = function (prefix, instant = false) {
    const detailCol = $(`#${prefix}DetailCol`);
    const tableCol = $(`#${prefix}TableCol`);
    const dialog = $(`#modal${prefix === 'melebihi' ? 'MelebihiStandar' : 'BelumIsi'}Dialog`);
    const isMobile = window.innerWidth < 768;

    if (instant) {
        detailCol.addClass('d-none').css({ 'transform': 'translateX(50px)', 'opacity': '0' });
        tableCol.removeClass('d-none');
        dialog.css('max-width', '800px');
        return;
    }

    detailCol.css({
        'transform': 'translateX(50px)',
        'opacity': '0'
    });

    setTimeout(() => {
        detailCol.addClass('d-none');
        if (isMobile) {
            tableCol.removeClass('d-none');
        } else {
            dialog.css('max-width', '800px');
        }
    }, 400);
};

/**
 * Redirect ke URL export PDF dengan filter yang sedang aktif
 * Sekarang menyertakan gambar chart (Base64) untuk disertakan di PDF
 */
window.exportDashboardPdf = function (event) {
    const btn = event.currentTarget;
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mempersiapkan...';

    // Ambil SEMUA data grafik tanpa terpengaruh pagination (limit=all)
    $.ajax({
        url: CHART_URL,
        data: {
            bulan: currentBulan,
            tahun: currentTahun,
            titik_pantau_id: currentTitik,
            unit_id: currentUnit,
            lokasi_id: currentLokasi,
            limit: 'all'
        },
        success: function (json) {
            try {
                let chartImages = {};

                // Buat container tersembunyi yang cukup besar untuk merender Chart.js
                const container = document.createElement('div');
                container.style.position = 'absolute';
                container.style.left = '-9999px';
                container.style.top = '-9999px';
                container.style.width = '1200px';
                document.body.appendChild(container);

                if (json.indikators && json.indikators.length > 0) {
                    json.indikators.forEach(ind => {
                        const canvasWrapper = document.createElement('div');
                        // Turunkan resolusi dasar menjadi 900x250 untuk mengurangi ukuran payload dan mempercepat export
                        canvasWrapper.innerHTML = `<canvas id="temp-chart-${ind.id}" width="900" height="250"></canvas>`;
                        container.appendChild(canvasWrapper);

                        const canvas = document.getElementById(`temp-chart-${ind.id}`);
                        const ctx = canvas.getContext('2d');

                        const bounds = calculateChartBounds(ind);
                        const strictMin = bounds.min;
                        const strictMax = bounds.max;

                        const datasetConfig = buildDataset(ind, currentChartType);

                        new Chart(ctx, {
                            type: currentChartType,
                            data: {
                                labels: labelsDates,
                                datasets: datasetConfig
                            },
                            options: {
                                devicePixelRatio: 2, // Turunkan dari 3 ke 2 untuk performa yang jauh lebih cepat namun tetap tajam
                                animation: false,
                                responsive: false,
                                maintainAspectRatio: false,
                                layout: { padding: { left: 10, right: 10, top: 10, bottom: 10 } },
                                scales: {
                                    yAxes: [{
                                        gridLines: { display: true, color: '#adb5bd', zeroLineColor: '#adb5bd', drawOnChartArea: true, borderDash: [4, 4], lineWidth: 1, zeroLineWidth: 1 },
                                        ticks: { display: true, min: strictMin, max: strictMax, stepSize: 10, fontColor: '#495057', padding: 10, fontSize: 13, fontStyle: 'bold' }
                                    }],
                                    xAxes: [{
                                        // Pastikan drawOnChartArea true agar garis vertikal (bawah ke atas) muncul
                                        gridLines: { display: true, color: '#adb5bd', zeroLineColor: '#adb5bd', drawOnChartArea: true, borderDash: [4, 4], lineWidth: 1, zeroLineWidth: 1 },
                                        ticks: { fontColor: '#495057', padding: 10, fontSize: 13, fontStyle: 'bold' }
                                    }, {
                                        id: 'x-axis-line',
                                        type: 'category',
                                        display: false,
                                        offset: false
                                    }]
                                },
                                legend: { display: false }
                            },
                            plugins: [whiteBackgroundPlugin]
                        });

                        // Gunakan JPEG agar tidak membutuhkan ekstensi GD di server (native PDF support via CPDF).
                        // JPEG tidak mendukung transparansi, oleh karena itu ditambahkan whiteBackgroundPlugin di atas.
                        chartImages[ind.id] = canvas.toDataURL('image/jpeg', 0.8);
                    });
                }

                // Hapus container tersembunyi
                document.body.removeChild(container);

                // Buat form untuk submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = EXPORT_URL;
                form.target = '_blank';

                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken.content;
                    form.appendChild(csrfInput);
                }

                const fields = {
                    bulan: currentBulan,
                    tahun: currentTahun,
                    titik_pantau_id: currentTitik,
                    unit_id: currentUnit,
                    lokasi_id: currentLokasi
                };

                for (const [key, value] of Object.entries(fields)) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    form.appendChild(input);
                }

                const chartInput = document.createElement('textarea');
                chartInput.name = 'charts';
                chartInput.style.display = 'none';
                chartInput.value = JSON.stringify(chartImages);
                form.appendChild(chartInput);

                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);

            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan saat membuat gambar grafik. Silakan coba lagi.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }
        },
        error: function () {
            alert('Gagal mengambil data keseluruhan grafik dari server.');
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    });
};