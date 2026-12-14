<h5 class="text-white text-uppercase ls-1 mb-1 ml-3" id="table-title">
    <i class="ni ni-bullet-list-67 mr-2"></i>Data Suhu Tanggal {{ $selectedDateFormatted ?? \Carbon\Carbon::parse($todayStr)->translatedFormat('d F Y') }}
</h5>
<div class="card shadow card-table-container">
    <div class="card-header border-0 bg-white pb-0">
        <div class="row align-items-center">
            <div class="col-12">
                <form action="{{ route('data-suhu.index') }}" method="GET" id="filter-form-suhu" class="d-flex flex-wrap align-items-end mb-3">
                    {{-- Titik Pantau Filter (Form) --}}
                    <div class="mr-2">
                        <small class="text-muted d-block font-weight-bold mb-1" style="font-size: 0.65rem; text-transform: uppercase;">1. Form Pemantauan</small>
                        <select class="form-control form-control-sm form-control-alternative border-primary" name="titik_pantau_id" id="titikFilter" onchange="this.form.submit()" style="width: auto; min-width: 200px; height: 32px;">
                            @forelse ($titikPantaus as $tp)
                                <option value="{{ $tp->id }}" @if ($selectedTitikId == $tp->id) selected @endif>
                                    {{ $tp->nama_titik }}
                                </option>
                            @empty
                                <option value="">-- Tidak ada form --</option>
                            @endforelse
                        </select>
                    </div>

                    {{-- Lokasi Fisik Filter --}}
                    <div class="mr-2">
                        <small class="text-muted d-block font-weight-bold mb-1" style="font-size: 0.65rem; text-transform: uppercase;">2. Lokasi Fisik</small>
                        <select class="form-control form-control-sm form-control-alternative border-primary" name="lokasi_id" id="lokasiFilter" onchange="this.form.submit()" style="width: auto; min-width: 180px; height: 32px;">
                            @forelse ($allLokasies as $l)
                                <option value="{{ $l->id }}" @if ($selectedLokasiId == $l->id) selected @endif>
                                    {{ $l->nama_lokasi }}
                                </option>
                            @empty
                                <option value="">-- Pilih Lokasi --</option>
                            @endforelse
                        </select>
                    </div>

                    <input type="hidden" name="year" value="{{ $year }}">
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="date" id="hiddenSelectedDate" value="{{ $selectedDateStr }}">
                </form>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th scope="col" class="font-weight-bold text-center" width="5%">NO</th>
                    <th scope="col" class="font-weight-bold">JENIS SUHU</th>
                    <th scope="col" class="text-center font-weight-bold">PAGI</th>
                    <th scope="col" class="text-center font-weight-bold">SORE</th>
                    <th scope="col" class="text-center font-weight-bold">STATUS</th>
                    <th scope="col" class="text-center font-weight-bold">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tableData as $index => $item)
                    <tr>
                        <td class="text-center">{{ ($paginatedParams->currentPage() - 1) * $paginatedParams->perPage() + $loop->iteration }}</td>
                        <th scope="row">
                            <span class="mb-0 text-sm font-weight-bold text-dark">{{ $item['nama'] }}</span>
                            <div class="text-muted" style="font-size: 0.7rem; font-weight: 500;">
                                Standar: {{ $item['standar_min'] ?? '-' }} s/d {{ $item['standar_max'] ?? '-' }} {{ $item['satuan'] }}
                            </div>
                        </th>
                        @php
                            $isErrorPagi = false;
                            $isErrorSore = false;
                            if ($item['pagi'] !== '-') {
                                $vP = floatval($item['pagi']);
                                if (!is_null($item['standar_min']) && $vP < $item['standar_min']) $isErrorPagi = true;
                                if (!is_null($item['standar_max']) && $vP > $item['standar_max']) $isErrorPagi = true;
                            }
                            if ($item['sore'] !== '-') {
                                $vS = floatval($item['sore']);
                                if (!is_null($item['standar_min']) && $vS < $item['standar_min']) $isErrorSore = true;
                                if (!is_null($item['standar_max']) && $vS > $item['standar_max']) $isErrorSore = true;
                            }
                        @endphp
                        <td class="text-center font-weight-bold {{ $isErrorPagi ? 'text-danger bg-secondary' : '' }}">
                            {{ $item['pagi'] !== '-' ? $item['pagi'] . ' ' . $item['satuan'] : '-' }}
                        </td>
                        <td class="text-center font-weight-bold {{ $isErrorSore ? 'text-danger bg-secondary' : '' }}">
                            {{ $item['sore'] !== '-' ? $item['sore'] . ' ' . $item['satuan'] : '-' }}
                        </td>
                        <td class="text-center">
                            @php
                                $badgeClass = 'badge-success';
                                $badgeStyle = '';
                                if ($item['statusColor'] == 'warning') {
                                    $badgeClass = 'text-dark border-0 shadow-sm';
                                    $badgeStyle = 'background-color: #ffd60a !important;';
                                } elseif ($item['statusColor'] == 'danger') {
                                    $badgeClass = 'text-white border-0 shadow-sm';
                                    $badgeStyle = 'background-color: #d90429 !important;';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }} badge-pill" @if($badgeStyle) style="{{ $badgeStyle }}" @endif>{{ $item['status'] }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center">
                                @if ($item['pagi'] !== '-' || $item['sore'] !== '-')
                                    <button class="btn btn-sm btn-info px-3 btn-isi-suhu" data-toggle="modal"
                                        data-target="#modalEditData" data-id="{{ $item['id'] }}"
                                        data-pagi="{{ $item['pagi'] !== '-' ? $item['pagi'] : '' }}"
                                        data-sore="{{ $item['sore'] !== '-' ? $item['sore'] : '' }}"
                                        data-param-name="{{ $item['nama'] }}" data-date="{{ $selectedDateStr }}"
                                        data-standar-min="{{ $item['standar_min'] }}" data-standar-max="{{ $item['standar_max'] }}"
                                        data-satuan="{{ $item['satuan'] }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @if (in_array($roleId, [1, 5, 6]))
                                        <form action="{{ route('data-suhu.destroy', $item['id']) }}" method="POST" class="d-inline-block ml-1" onsubmit="return confirm('Hapus data suhu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="titik_pantau_id" value="{{ $selectedTitikId }}">
                                            <input type="hidden" name="lokasi_id" value="{{ $selectedLokasiId }}">
                                            <input type="hidden" name="tanggal" value="{{ $selectedDateStr }}">
                                            <button type="submit" class="btn btn-sm btn-danger px-3"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                @else
                                    <button class="btn btn-sm btn-primary px-3 btn-isi-suhu" data-toggle="modal" data-target="#modalEditData"
                                        data-id="{{ $item['id'] }}" data-pagi="" data-sore=""
                                        data-param-name="{{ $item['nama'] }}" data-date="{{ $selectedDateStr }}" 
                                        data-standar-min="{{ $item['standar_min'] }}" data-standar-max="{{ $item['standar_max'] }}"
                                        data-satuan="{{ $item['satuan'] }}" title="Input Suhu">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-4 text-muted">Belum ada data suhu untuk tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if (isset($paginatedParams) && $paginatedParams && $paginatedParams->hasPages())
        <div class="card-footer py-2 border-0 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">Showing {{ $paginatedParams->firstItem() }} to {{ $paginatedParams->lastItem() }} of {{ $paginatedParams->total() }} entries</span>
                <div>{{ $paginatedParams->links() }}</div>
            </div>
        </div>
    @endif
</div>
