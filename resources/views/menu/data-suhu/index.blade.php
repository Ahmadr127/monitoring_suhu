@extends('layout.app')

@section('title', 'Data Suhu')

@section('content')

    <!-- Header - Optimized Spacing -->
    <div class="header bg-gradient-primary pb-5 mb-4 pt-4 pt-md-6">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-3">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Manajemen Data Suhu</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Halaman untuk memonitoring dan menginput
                            data suhu serta kelembapan harian.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--5">
        <div class="row">
            <!-- Calendar Column -->
            <div class="col-xl-4 mb-5 mb-xl-0">
                <h5 class="text-white text-uppercase ls-1 mb-1 ml-3">
                    <i class="ni ni-calendar-grid-58 mr-2"></i>Kalender Monitoring
                </h5>
                <div class="card shadow border-0 card-calendar-container">
                    <div class="card-header bg-white border-0 pb-0 text-center">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <i class="ni ni-calendar-grid-58 mr-2"></i>
                            <form action="{{ route('data-suhu.index') }}" method="GET" class="d-flex align-items-center">
                                {{-- Tahun --}}
                                <select class="form-control form-control-sm border-white bg-white mr-1" name="year"
                                    onchange="this.form.submit()" style="width: auto; height: 30px; font-weight: bold;">
                                    @foreach ($yearsList as $y)
                                        <option value="{{ $y }}"
                                            @if ($year == $y) selected @endif>{{ $y }}</option>
                                    @endforeach
                                </select>

                                {{-- Bulan --}}
                                <select class="form-control form-control-sm border-white bg-white" name="month"
                                    onchange="this.form.submit()" style="width: auto; height: 30px; font-weight: bold;">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}"
                                            @if ($month == str_pad($m, 2, '0', STR_PAD_LEFT)) selected @endif>
                                            {{ Carbon\Carbon::create()->month((int) $m)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>

                                {{-- Hidden inputs to preserve selected unit/location --}}
                                @if ($selectedUnitId)
                                    <input type="hidden" name="unit_id" value="{{ $selectedUnitId }}">
                                @endif
                                @if ($selectedTitikId)
                                    <input type="hidden" name="titik_pantau_id" value="{{ $selectedTitikId }}">
                                @endif
                            </form>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="calendar-widget">
                            <div class="calendar-grid d-flex flex-wrap text-center">
                                @php $daysLabel = ['Mg', 'Sn', 'Sl', 'Rb', 'Km', 'Jm', 'Sb']; @endphp
                                @foreach ($daysLabel as $day)
                                    <div
                                        style="width: 14.28%; font-weight: bold; color: #adb5bd; font-size: 0.75rem; margin-bottom: 15px;">
                                        {{ $day }}</div>
                                @endforeach

                                @php
                                    $startDay = Carbon\Carbon::createFromDate((int) $year, (int) $month, 1)->dayOfWeek;
                                    $daysInMonth = count($dates);
                                    $currentDayInfo = 1;
                                @endphp

                                @for ($i = 0; $i < 42; $i++)
                                    @if ($i < $startDay || $currentDayInfo > $daysInMonth)
                                        <div class="p-1" style="width: 14.28%;"></div>
                                    @else
                                        @php
                                            $isoDate = $dates[$currentDayInfo - 1];
                                            $statusColor =
                                                $calendarStatuses[$isoDate]['color'] ??
                                                'bg-secondary text-muted border';
                                            $statusStyle =
                                                $calendarStatuses[$isoDate]['style'] ?? '';
                                            $fullDateStr =
                                                sprintf('%02d', $currentDayInfo) .
                                                ' ' .
                                                Carbon\Carbon::create()->month((int) $month)->translatedFormat('F') .
                                                ' ' .
                                                $year;
                                        @endphp
                                        <div class="calendar-day p-1 select-date" data-date="{{ $fullDateStr }}"
                                            data-iso="{{ $isoDate }}" style="width: 14.28%; cursor: pointer;">
                                            <div class="rounded-circle {{ $statusColor }} d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                                style="width: 32px; height: 32px; font-size: 0.8rem; transition: all 0.2s; {{ $statusStyle }}"
                                                onmouseover="this.style.transform='scale(1.15)';"
                                                onmouseout="this.style.transform='scale(1)';">
                                                {{ $currentDayInfo }}
                                            </div>
                                        </div>
                                        @php $currentDayInfo++; @endphp
                                    @endif
                                @endfor
                            </div>
                            <!-- Legend -->
                            <div class="mt-4 pt-3 border-top">
                                <div class="row no-gutters">
                                    <div class="col-6 mb-2 d-flex align-items-center">
                                        <div class="bg-success rounded-circle mr-2 shadow-sm"
                                            style="width: 12px; height: 12px;"></div><small
                                            class="text-xs font-weight-bold">Sudah Terisi Full</small>
                                    </div>
                                    <div class="col-6 mb-2 d-flex align-items-center">
                                        <div class="bg-primary rounded-circle mr-2 shadow-sm"
                                            style="width: 12px; height: 12px;"></div><small
                                            class="text-xs font-weight-bold">Hari Ini</small>
                                    </div>
                                    <div class="col-6 d-flex align-items-center">
                                        <div class="rounded-circle mr-2 shadow-sm border border-secondary"
                                            style="width: 12px; height: 12px; background-color: #ffd60a !important;"></div><small
                                            class="text-xs font-weight-bold">Belum Lengkap</small>
                                    </div>
                                    <div class="col-6 d-flex align-items-center">
                                        <div class="rounded-circle mr-2 shadow-sm"
                                            style="width: 12px; height: 12px; background-color: #d90429 !important;"></div><small
                                            class="text-xs font-weight-bold">Tidak Terisi</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Monitoring Table -->
            <div class="col-xl-8" id="monitoring-table">
                @include('menu.data-suhu.partials._table')
            </div>
        </div>

        <!-- Modal Input (Table Action) -->
        <div class="modal fade" id="modalEditData" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0">
                    <form action="{{ route('data-suhu.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="parameter_suhu_id" id="modalParamId">
                        <input type="hidden" name="unit_id" value="{{ $selectedUnitId }}">
                        <input type="hidden" name="tanggal" id="modalTanggal" value="{{ $todayStr }}">
                        @if ($selectedTitikId)
                            <input type="hidden" name="titik_pantau_id" value="{{ $selectedTitikId }}">
                        @endif
                        @if ($selectedLokasiId)
                            <input type="hidden" name="lokasi_id" value="{{ $selectedLokasiId }}">
                        @endif
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary" id="modalTitle"><i class="fas fa-edit"></i> Input/Update Log</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary">
                            <div id="modalStandardInfo" class="mb-3"></div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="form-control-label">Suhu Pagi</label>
                                    <input type="number" step="0.01" class="form-control form-control-alternative"
                                        id="inputPagi" name="suhu_pagi" placeholder="Cth: 22.4">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="form-control-label">Suhu Sore</label>
                                    <input type="number" step="0.01" class="form-control form-control-alternative"
                                        id="inputSore" name="suhu_sore" placeholder="Cth: 23.1">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Simpan Log Suhu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        window.configSuhu = {
            selectedTitikId: "{{ $selectedTitikId }}",
            selectedLokasiId: "{{ $selectedLokasiId }}",
            baseUrl: "{{ url('/') }}",
            csrfToken: "{{ csrf_token() }}"
        };
    </script>
    <script src="{{ asset('js/data-suhu.js') }}"></script>
@endsection
