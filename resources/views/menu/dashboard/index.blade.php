@extends('layout.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    @php
        $globalRoleIds = [1, 5, 6];
        $isGlobal = in_array((int) $roleId, $globalRoleIds);
    @endphp

    <!-- Header -->
    <div class="header bg-gradient-primary pb-7 pt-4 pt-md-6">
        <div class="container-fluid">
            <div class="header-body">
                <!-- Card stats -->
                <!-- Card stats -->
                {{-- Notification Banner for Regular Users --}}
                @if (!$isGlobal)
                    @php
                        $pagiBelum = $stats['status_pagi'] === 'Belum';
                        $soreBelum = $stats['status_sore'] === 'Belum' && ($stats['is_sore_time'] ?? false);
                    @endphp

                    <div id="banner-container">
                        @if ($pagiBelum || $soreBelum)
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="alert alert-warning border-0 shadow-sm mb-0 d-flex align-items-center"
                                        id="status-alert" style="border-radius: 1rem; background: #fb6340 !important;">
                                        <div class="icon icon-shape bg-white text-warning rounded-circle shadow mr-3"
                                            id="status-icon-container">
                                            <i class="ni ni-bell-55" id="status-icon"></i>
                                        </div>
                                        <div class="text-white">
                                            <h4 class="text-white mb-1 font-weight-bold" id="status-title">Pengingat
                                                Pengisian Suhu</h4>
                                            <p class="mb-0 opacity-9" id="status-text">Halo {{ Auth::user()->name }}, hari
                                                ini Anda
                                                {{ $pagiBelum ? 'belum mengisi suhu pagi' : '' }}{{ $pagiBelum && $soreBelum ? ' dan ' : '' }}{{ $soreBelum ? 'belum mengisi suhu sore' : '' }}.
                                                Mohon segera dilengkapi.</p>
                                        </div>
                                        <div class="ml-auto" id="status-action-container">
                                            <a href="{{ route('data-suhu.index') }}"
                                                class="btn btn-sm btn-white text-warning font-weight-bold px-4"
                                                style="border-radius: 0.5rem;">Isi Sekarang</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="alert alert-success border-0 shadow-sm mb-0 d-flex align-items-center"
                                        id="status-alert" style="border-radius: 1rem; background: #2dce89 !important;">
                                        <div class="icon icon-shape bg-white text-success rounded-circle shadow mr-3"
                                            id="status-icon-container">
                                            <i class="ni ni-check-bold" id="status-icon"></i>
                                        </div>
                                        <div class="text-white">
                                            <h4 class="text-white mb-1 font-weight-bold" id="status-title">Status Pengisian
                                                Lengkap</h4>
                                            <p class="mb-0 opacity-9" id="status-text">Terima kasih
                                                {{ Auth::user()->name }}, Anda telah
                                                menyelesaikan pengisian suhu pagi dan sore untuk hari ini.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="row" id="top-stats-container">
                    {{-- Card 1: Total Parameter Suhu (Wajib) --}}
                    <div class="{{ $isGlobal ? 'col-xl-3' : 'col-xl-4' }} col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 shadow rounded">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0" id="stat-label-total">
                                            {{ $isGlobal ? 'Total Form' : 'Form Pemantauan' }}
                                        </h5>
                                        <span class="h2 font-weight-bold mb-0"
                                            id="stat-total-suhu">{{ $stats['total_suhu'] }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                            <i class="ni ni-atom"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-muted text-sm">
                                    <span class="text-nowrap" id="stat-unit-name-1">
                                        {{ $isGlobal ? 'Jumlah form pemantauan' : 'Jumlah form pemantauan (Hari ini)' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 2: Status Isi Pagi --}}
                    @php
                        $pagiVal = $stats['status_pagi'];
                        $isSuccessPagi = $isGlobal ? $pagiVal == 0 : $pagiVal === 'Sudah';
                    @endphp
                    <div class="{{ $isGlobal ? 'col-xl-3' : 'col-xl-4' }} col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 shadow rounded {{ $isGlobal ? 'cursor-pointer' : '' }}"
                            @if ($isGlobal) onclick="showBelumIsi('pagi')" title="Klik untuk lihat detail" @endif>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0 {{ $isSuccessPagi ? 'text-success' : 'text-danger' }}"
                                            id="stat-label-pagi">
                                            {{ $isGlobal ? 'Suhu Pagi' : 'Status Isi Pagi' }}
                                        </h5>
                                        <span class="h2 font-weight-bold mb-0"
                                            id="stat-status-pagi">{{ $pagiVal }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape {{ $isSuccessPagi ? 'bg-success' : 'bg-danger' }} text-white rounded-circle shadow"
                                            id="stat-icon-pagi">
                                            <i class="ni ni-notification-70"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-sm d-flex justify-content-between align-items-center">
                                    <span class="text-muted" id="stat-unit-name-pagi">
                                        {{ $isGlobal ? 'List suhu pagi yang belum terisi bulan ini' : 'Input shift pagi (Hari ini)' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 3: Status Isi Sore --}}
                    @php
                        $soreVal = $stats['status_sore'];
                        $isSuccessSore = $isGlobal
                            ? $soreVal == 0
                            : $soreVal === 'Sudah' || !($stats['is_sore_time'] ?? false);
                    @endphp
                    <div class="{{ $isGlobal ? 'col-xl-3' : 'col-xl-4' }} col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 shadow rounded {{ $isGlobal ? 'cursor-pointer' : '' }}"
                            @if ($isGlobal) onclick="showBelumIsi('sore')" title="Klik untuk lihat detail" @endif>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0 {{ $isSuccessSore ? 'text-success' : 'text-danger' }}"
                                            id="stat-label-sore">
                                            {{ $isGlobal ? 'Suhu Sore' : 'Status Isi Sore' }}
                                        </h5>
                                        <span class="h2 font-weight-bold mb-0"
                                            id="stat-status-sore">{{ $soreVal }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape {{ $isSuccessSore ? 'bg-success' : 'bg-danger' }} text-white rounded-circle shadow"
                                            id="stat-icon-sore">
                                            <i class="ni ni-notification-70"></i>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-3 mb-0 text-sm d-flex justify-content-between align-items-center">
                                    <span class="text-muted" id="stat-unit-name-sore">
                                        {{ $isGlobal ? 'List suhu sore yang belum terisi bulan ini' : 'Input shift sore (Hari ini)' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 4: Pegawai Unit / Total Unit --}}
                    @if ($isGlobal)
                        @php
                            $melebihiVal = $stats['status_melebihi'] ?? 0;
                        @endphp
                        <div class="col-xl-3 col-lg-6">
                            <div class="card card-stats mb-4 mb-xl-0 shadow rounded cursor-pointer"
                                onclick="showMelebihiStandar()" title="Klik untuk lihat detail">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            <h5 class="card-title text-uppercase text-muted mb-0 {{ $melebihiVal > 0 ? 'text-danger' : 'text-success' }}"
                                                id="stat-label-last">
                                                Suhu Tidak Sesuai Standar
                                            </h5>
                                            <span class="h2 font-weight-bold mb-0"
                                                id="stat-total-user">{{ $melebihiVal }}</span>
                                        </div>
                                        <div class="col-auto">
                                            <div
                                                class="icon icon-shape {{ $melebihiVal > 0 ? 'bg-danger' : 'bg-warning' }} text-white rounded-circle shadow">
                                                <i class="ni ni-sound-wave"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-3 mb-0 text-muted text-sm">
                                        <span class="text-nowrap" id="stat-unit-name-2">
                                            Data suhu tidak sesuai standar bulan ini
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--6">
        <!-- Toolbar Sesuai Request: Filter + Buttons Line/Bar + Export Sejajar (Tanpa Box Card Besar) -->
        <!-- Simmutu-Style Toolbar -->
        <div class="row mb-4">
            <div class="col-12">

                {{-- ── Control Bar Row ── --}}
                <div id="dashboard-filter-form"
                    class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center mb-4 px-1 px-md-0"
                    style="gap: 1rem;">

                    {{-- Left: Filter Group --}}
                    <div class="d-flex align-items-center flex-wrap gap-2" style="gap: 1rem;">

                        {{-- Unified Filter Titik Pantau (Lokasi) --}}
                        <select id="titikFilter" name="titik_pantau_id"
                            class="form-control form-control-sm font-weight-bold text-dark"
                            style="min-width: 250px; width: auto; cursor: pointer;">
                            @if (in_array((int) $roleId, [1, 5, 6]))
                                @foreach ($allTitikPantaus as $formName => $items)
                                    <optgroup label="FORM: {{ $formName }}">
                                        @foreach ($items as $item)
                                            <option
                                                value="{{ $item['titik_pantau_id'] }}|{{ $item['unit_id'] }}|{{ $item['lokasi_id'] }}"
                                                {{ $item['titik_pantau_id'] == $defaultTitikId ? 'selected' : '' }}>
                                                {{ $item['lokasi_nama'] }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            @else
                                @foreach ($titikPantaus as $item)
                                    <option
                                        value="{{ $item['titik_pantau_id'] }}|{{ $item['unit_id'] }}|{{ $item['lokasi_id'] }}"
                                        {{ $item['titik_pantau_id'] == $defaultTitikId ? 'selected' : '' }}>
                                        {{ $item['titik_nama'] }} - {{ $item['lokasi_nama'] }}
                                    </option>
                                @endforeach
                            @endif

                            @if (count($allTitikPantaus ?? []) == 0 && count($titikPantaus ?? []) == 0)
                                <option value="">-- No Location --</option>
                            @endif
                        </select>

                        {{-- Filter Bulan --}}
                        <select id="bulanFilter" class="form-control form-control-sm font-weight-bold text-dark"
                            style="width: 140px; cursor: pointer;">
                            @foreach ($months as $num => $name)
                                <option value="{{ $num }}" {{ $num == $currentMonth ? 'selected' : '' }}>
                                    {{ $name }}</option>
                            @endforeach
                        </select>

                        {{-- Filter Tahun --}}
                        <select id="tahunFilter" class="form-control form-control-sm font-weight-bold text-dark"
                            style="width: 100px; flex: 1; min-width: 100px; cursor: pointer;">
                            @foreach ($daftarTahun as $t)
                                <option value="{{ $t }}" {{ $t == $currentYear ? 'selected' : '' }}>
                                    {{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Right: Actions Group --}}
                    <div class="d-flex align-items-center justify-content-between justify-content-md-end ml-md-auto gap-2"
                        style="gap: 0.75rem;">

                        {{-- Tipe Chart --}}
                        <div class="btn-group btn-group-sm rounded border overflow-hidden shadow-sm" role="group"
                            aria-label="Tipe Grafik">
                            <button id="btn-line" class="btn btn-primary active px-3" onclick="changeChartType('line')"
                                title="Line Chart">
                                <i class="fas fa-chart-line"></i><span class="d-none d-md-inline ml-1"> Line</span>
                            </button>
                            <button id="btn-bar" class="btn btn-white border-left px-3"
                                onclick="changeChartType('bar')" title="Bar Chart">
                                <i class="fas fa-chart-bar"></i><span class="d-none d-md-inline ml-1"> Bar</span>
                            </button>
                        </div>

                        {{-- Export PDF --}}
                        <button class="btn btn-sm btn-danger px-3 shadow-sm" onclick="exportDashboardPdf(event)">
                            <i class="fas fa-file-pdf"></i><span class="d-none d-sm-inline ml-1"> Export PDF</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1 Baris Kiri-Kanan (Grid Multiple Chart Cards) -->
        <div class="row" id="chart-container-row" style="min-height: 300px;">
            <div class="col-12 text-center py-5" id="chart-loader">
                <div class="spinner-border text-white" role="status"></div>
                <div class="mt-2 text-white font-weight-bold">Memuat visualisasi...</div>
            </div>
        </div>
    </div>

    <!-- Modal Belum Isi (Pagi/Sore) -->
    <div class="modal shadow-none" id="modalBelumIsi" tabindex="-1" role="dialog" aria-hidden="true">
        <div id="modalBelumIsiDialog" class="modal-dialog modal-dialog-centered" role="document"
            style="transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1); max-width: 800px;">
            <div class="modal-content border-0 shadow-none bg-transparent">
                <div class="row no-gutters justify-content-center align-items-start flex-md-nowrap">
                    <!-- Kolom Tabel Rekap Utama -->
                    <div id="belumIsiTableCol" class="col-12 transition-all p-2" style="width: 800px; flex: 0 0 auto;">
                        <div class="card shadow-lg border-0" style="border-radius: 12px; height: 100%;">
                            <div class="card-header border-0 py-3 bg-white d-flex justify-content-between align-items-center"
                                style="border-bottom: 1px solid #e9ecef !important;">
                                <div>
                                    <h4 class="card-title font-weight-bold text-dark mb-0" id="modalBelumIsiTitle">Rekap
                                        Belum Isi Suhu</h4>
                                </div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="bg-light p-3 border-bottom d-flex align-items-center"
                                style="background: #f8f9fe !important;">
                                <div class="input-group input-group-sm shadow-sm" style="max-width: 220px;">
                                    <select id="filterLokasiBelumIsi" class="form-control font-weight-bold text-center"
                                        style="text-align-last: center; border-radius: 8px;">
                                        <option value="">-- Semua Lokasi --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive" style="overflow-y: auto; height: 500px;">
                                <table class="table table-flush align-items-center mb-0 table-hover">
                                    <thead class="thead-light" style="position: sticky; top: 0; z-index: 10;">
                                        <tr>
                                            <th style="width: 50px;" class="text-center">No</th>
                                            <th>Lokasi</th>
                                            <th>Nama Form</th>
                                            <th class="text-center">Belum Isi</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBelumIsiBody"></tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-secondary py-3 text-right">
                                <button type="button" class="btn btn-sm btn-white" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Detail (Muncul di Samping) -->
                    <div id="belumIsiDetailCol" class="col-12 d-none transition-all p-2"
                        style="width: 450px; flex: 0 0 auto; opacity: 0; transform: translateX(50px);">
                        <div class="card shadow-lg border-0" style="border-radius: 12px; height: auto;">
                            <div class="modal-header bg-white pb-3"
                                style="border-radius: 12px 12px 0 0; border-bottom: 1px solid #e9ecef;">
                                <div class="d-flex align-items-center">
                                    <div class="icon icon-sm icon-shape bg-info text-white rounded-circle shadow-sm mr-2">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <h4 class="modal-title font-weight-bold text-dark mb-0">Rincian</h4>
                                </div>
                                <button type="button" class="close" onclick="closeSidePanel('belumIsi')">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="card-body bg-secondary p-0"
                                style="background-color: #f7f9fe !important; max-height: 500px; height: auto; overflow-y: auto;">
                                <div class="p-3 border-bottom bg-white sticky-top shadow-sm" style="z-index: 5;">
                                    <h5 class="font-weight-bold mb-1 text-primary" id="rdTitlePagiSore"
                                        style="font-size: 0.95rem;">Nama Form</h5>
                                    <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt mr-1"></i> <span
                                            id="rdSubtitlePagiSore">Lokasi</span></p>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-flush align-items-center mb-0 table-hover"
                                        style="font-size: 0.85rem;">
                                        <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="px-3 py-2">Tanggal</th>
                                                <th class="px-3 py-2">Parameter</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tableRekapDetailBodyPagiSore"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer py-3 bg-white text-right border-top">
                                <button class="btn btn-sm btn-primary px-4 shadow-none"
                                    style="background-color: #007774; border-radius: 8px; border: none;"
                                    onclick="closeSidePanel('belumIsi')">Selesai</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal shadow-none" id="modalMelebihiStandar" tabindex="-1" role="dialog" aria-hidden="true">
        <div id="modalMelebihiStandarDialog" class="modal-dialog modal-dialog-centered" role="document"
            style="transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1); max-width: 800px;">
            <div class="modal-content border-0 shadow-none bg-transparent">
                <div class="row no-gutters justify-content-center align-items-start flex-md-nowrap">
                    <!-- Kolom Tabel Rekap Utama -->
                    <div id="melebihiTableCol" class="col-12 transition-all p-2" style="width: 800px; flex: 0 0 auto;">
                        <div class="card shadow-lg border-0" style="border-radius: 12px; height: 100%;">
                            <div class="card-header border-0 py-3 bg-white d-flex justify-content-between align-items-center"
                                style="border-bottom: 1px solid #e9ecef !important;">
                                <div>
                                    <h4 class="card-title font-weight-bold text-dark mb-0" id="modalMelebihiStandarTitle">
                                        Suhu Tidak Sesuai</h4>
                                </div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="bg-light p-3 border-bottom d-flex align-items-center"
                                style="background: #f8f9fe !important;">
                                <div class="input-group input-group-sm shadow-sm" style="max-width: 220px;">
                                    <select id="filterLokasiMelebihi" class="form-control font-weight-bold text-center"
                                        style="text-align-last: center; border-radius: 8px;">
                                        <option value="">-- Semua Lokasi --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive" style="overflow-y: auto; height: 500px;">
                                <table class="table table-flush align-items-center mb-0 table-hover">
                                    <thead class="thead-light" style="position: sticky; top: 0; z-index: 10;">
                                        <tr>
                                            <th style="width: 50px;" class="text-center">No</th>
                                            <th>Lokasi</th>
                                            <th>Nama Form</th>
                                            <th class="text-center">Kejadian</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableMelebihiStandarBody"></tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-secondary py-3 text-right">
                                <button type="button" class="btn btn-sm btn-white" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Detail (Muncul di Samping) -->
                    <div id="melebihiDetailCol" class="col-12 d-none transition-all p-2"
                        style="width: 450px; flex: 0 0 auto; opacity: 0; transform: translateX(50px);">
                        <div class="card shadow-lg border-0" style="border-radius: 12px; height: auto;">
                            <div class="modal-header bg-white pb-3"
                                style="border-radius: 12px 12px 0 0; border-bottom: 1px solid #e9ecef;">
                                <div class="d-flex align-items-center">
                                    <div class="icon icon-sm icon-shape bg-info text-white rounded-circle shadow-sm mr-2">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <h4 class="modal-title font-weight-bold text-dark mb-0">Rincian</h4>
                                </div>
                                <button type="button" class="close" onclick="closeSidePanel('melebihi')">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="card-body bg-secondary p-0"
                                style="background-color: #f7f9fe !important; max-height: 500px; height: auto; overflow-y: auto;">
                                <div class="p-3 border-bottom bg-white sticky-top shadow-sm" style="z-index: 5;">
                                    <h5 class="font-weight-bold mb-1 text-primary" id="rdTitleMelebihi"
                                        style="font-size: 0.95rem;">Nama Form</h5>
                                    <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt mr-1"></i> <span
                                            id="rdSubtitleMelebihi">Lokasi</span></p>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-flush align-items-center mb-0 table-hover"
                                        style="font-size: 0.85rem;">
                                        <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="px-3 py-2">Tanggal</th>
                                                <th class="px-3 py-2">Parameter</th>
                                                <th class="px-3 py-2 text-center">Nilai</th>
                                                <th class="px-3 py-2 text-center">Standar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tableRekapDetailBodyMelebihi"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer py-3 bg-white text-right border-top">
                                <button class="btn btn-sm btn-danger px-4 shadow-none"
                                    style="border-radius: 8px; border: none;"
                                    onclick="closeSidePanel('melebihi')">Selesai</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal (Simmutu Style) -->
    <div class="modal fade" id="modalDetailChart" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document"
            style="max-width: calc(100vw - 320px); width: 1200px;">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header pb-3 bg-white"
                    style="border-radius: .5rem .5rem 0 0; border-bottom: 1px solid #e9ecef;">
                    <div>
                        <h4 class="modal-title mb-1 font-weight-bold text-dark" id="mdIndikatorTitle">Nama Parameter</h4>
                        <div class="d-flex text-muted small mt-1" style="font-size: 0.85rem;">
                            <span id="mdIndikatorUnit" class="mr-3"><i class="fas fa-map-marker-alt mr-1"></i>
                                Lokasi</span>
                        </div>
                    </div>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close"
                        style="opacity: 0.8; text-shadow: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-0 bg-secondary" style="background-color: #f8f9fa !important;">
                    <div id="mdContent" class="p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="font-weight-bold mb-0 text-dark" id="mdIndikatorTitleBody">—</h5>
                            </div>
                            <div class="btn-group btn-group-sm rounded border overflow-hidden shadow-sm" role="group">
                                <button class="btn btn-primary active px-3" id="md-btn-line"
                                    onclick="changeMdChartType('line')"><i
                                        class="fas fa-chart-line mr-1"></i>Line</button>
                                <button class="btn btn-white border-left px-3" id="md-btn-bar"
                                    onclick="changeMdChartType('bar')"><i class="fas fa-chart-bar mr-1"></i>Bar</button>
                            </div>
                        </div>

                        <!-- Kiri: Chart (70%) | Kanan: Table (30%) -->
                        <div class="row">
                            <!-- LEFT: Chart -->
                            <div class="col-lg-8 mb-2 mb-lg-0" style="display:flex; flex-direction:column;">
                                <div class="bg-white p-3 h-100 rounded shadow-sm border d-flex flex-column">
                                    <div class="d-flex justify-content-end align-items-center mb-2">
                                        <div class="d-flex small align-items-center"
                                            style="gap:15px; background: rgba(255,255,255,0.7); padding: 4px 12px; border-radius: 20px; border: 1px solid #e9ecef;">
                                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span
                                                    class="badge badge-dot mr-1"><i
                                                        style="background:#007774"></i></span>Pagi</span>
                                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span
                                                    class="badge badge-dot mr-1"><i
                                                        style="background:#ffd60a"></i></span>Sore</span>
                                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span
                                                    class="badge badge-dot mr-1"><i
                                                        style="background:#5e72e4"></i></span>Standar</span>
                                            <span class="text-dark font-weight-bold" style="font-size: 0.75rem;"><span
                                                    class="badge badge-dot mr-1"><i
                                                        style="background:#d90429"></i></span>Abnormal</span>
                                        </div>
                                    </div>
                                    <!-- Scrollable chart sama seperti dashboard -->
                                    <div class="grow chart-container-height" style="position: relative;">
                                        <div class="chart-container-height"
                                            style="position: absolute; left: 0; top: 0; width: 75px; background: white; z-index: 5;">
                                            <canvas id="mdChartCanvasAxis" class="chart-canvas-height"
                                                style="width: 75px !important;"></canvas>
                                        </div>
                                        <div class="chart-scroll-wrapper chart-container-height"
                                            style="position: absolute; left: 75px; top: 0; right: 0; overflow-x: scroll !important; overflow-y: hidden; -webkit-overflow-scrolling: touch;">
                                            <div style="min-width: 1000px;" class="chart-canvas-height">
                                                <canvas id="mdChartCanvasMain" class="chart-canvas-height"
                                                    style="width: 1000px !important;"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT: Matrix Table -->
                            <div class="col-lg-4" style="display:flex; flex-direction:column;">
                                <div class="bg-white p-3 h-100 rounded shadow-sm border d-flex flex-column">
                                    <h6 class="font-weight-bold mb-3 text-dark"><i
                                            class="fas fa-table text-primary mr-2"></i>Rincian Monitoring</h6>
                                    <div class="table-responsive grow md-table-container"
                                        style="overflow-y: auto; overflow-x: scroll !important; max-height: 320px;">
                                        <table class="table table-bordered table-sm text-center mb-0 align-items-center"
                                            style="font-size: 0.85rem;">
                                            <thead class="thead-light" style="position: sticky; top:0; z-index:10;">
                                                <tr>
                                                    <th class="align-middle text-left" style="width: 80px;">Tanggal</th>
                                                    <th class="align-middle font-weight-bold" style="color:#007774">Pagi
                                                    </th>
                                                    <th class="align-middle font-weight-bold"
                                                        style="color:#ffd60a; text-shadow: 0 0 1px rgba(0,0,0,0.2);">Sore
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="mdMatrixBody">
                                                <!-- Injected via JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom Scrollbar for better visibility */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #adb5bd;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6c757d;
        }

        .transition-all {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        /* Mobile Adjustments for Split-Modal */
        @media (max-width: 767.98px) {

            #belumIsiTableCol,
            #melebihiTableCol,
            #belumIsiDetailCol,
            #melebihiDetailCol {
                width: 100% !important;
                max-width: 100% !important;
                flex: 0 0 100% !important;
            }

            .modal-dialog {
                margin: 0.5rem !important;
                max-width: calc(100% - 1rem) !important;
            }
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .card-stats {
            transition: all 0.2s ease;
        }

        .card-stats:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .shadow-soft {
            box-shadow: 0 15px 35px rgba(50, 50, 93, 0.1), 0 5px 15px rgba(0, 0, 0, 0.07) !important;
        }

        .badge-soft-danger {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .badge-soft-warning {
            background-color: #fef3c7;
            color: #d97706;
        }

        /* Twin Card Modal Styling */
        #modalBelumIsi .modal-dialog,
        #modalMelebihiStandar .modal-dialog {
            transition: max-width 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        /* Custom Scrollbar */
        .table-responsive::-webkit-scrollbar,
        .card-body::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .table-responsive::-webkit-scrollbar-thumb,
        .card-body::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-track,
        .card-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .chart-container-height {
            height: 280px;
        }

        .chart-canvas-height {
            height: 255px !important;
        }

        /* Force scrollbar visibility on all devices */
        .chart-scroll-wrapper::-webkit-scrollbar,
        .table-responsive::-webkit-scrollbar {
            height: 8px !important;
            width: 8px !important;
            display: block !important;
        }

        .chart-scroll-wrapper::-webkit-scrollbar-track,
        .table-responsive::-webkit-scrollbar-track {
            background: #f8f9fe !important;
            border-radius: 4px;
        }

        .chart-scroll-wrapper::-webkit-scrollbar-thumb,
        .table-responsive::-webkit-scrollbar-thumb {
            background: #dee2e6 !important;
            border-radius: 4px;
            border: 2px solid #f8f9fe !important;
        }

        .chart-scroll-wrapper::-webkit-scrollbar-thumb:hover,
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #adb5bd !important;
        }


        @media (max-width: 768px) {
            .chart-container-height {
                height: 235px !important;
            }

            .chart-canvas-height {
                height: 215px !important;
            }

            .container-fluid {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }

            #dashboard-filter-form>div {
                width: 100%;
            }

            #titikFilter {
                min-width: 100% !important;
            }

            .chart-scroll-inner {
                min-width: 800px !important;
            }

            .header-body {
                margin-left: 0;
                margin-right: 0;
            }

            .card-stats {
                margin-left: 10px;
                margin-right: 10px;
            }
        }
    </style>
@endsection



@push('scripts')
    <script>
        const CHART_URL = "{{ route('dashboard.chart-data') }}";
        const EXPORT_URL = "{{ route('dashboard.export-pdf') }}";
        const ROLE_ID = {{ $roleId }};
        const DEFAULT_UNIT_ID = "{{ $defaultUnitId ?? '' }}";
        const USER_UNIT_NAME = "{{ Auth::user()->unit->nama ?? 'Unit Terpilih' }}";

        let listBelumPagi = @json($stats['list_belum_pagi'] ?? []);
        let listBelumSore = @json($stats['list_belum_sore'] ?? []);
    </script>
    <script src="{{ asset('js/dashboard.js') }}?v=1.0.1"></script>
@endpush
