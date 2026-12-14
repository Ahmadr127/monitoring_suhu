@extends('layout.app')
@section('title', 'Hak Akses Parameter Suhu')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Penugasan Parameter Suhu</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Halaman untuk menentukan jenis-jenis
                            indikator suhu yang wajib diisi pada tiap Form.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PAGE CONTENT ===== --}}
    <div class="container-fluid mt--7">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card shadow border-0">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Atur Indikator Suhu per Form</h3>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- PILIH LOKASI --}}
                        <form action="{{ route('master-data.pengaturan-suhu') }}" method="GET">
                            <div class="form-group mb-4">
                                <label class="form-control-label font-weight-bold" for="titik_pantau_id">Pilih Form</label>
                                <select class="form-control" name="titik_pantau_id" id="titik_pantau_id"
                                    onchange="this.form.submit()">
                                    @foreach ($titikPantaus->sortBy('nama_titik') as $tp)
                                        <option value="{{ $tp->id }}"
                                            @if ($selectedTitikId == $tp->id) selected @endif>
                                            {{ $tp->nama_titik }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>

                        <hr class="my-3">

                        {{-- FORM HAK AKSES PARAMETER --}}
                        @if ($selectedTitikId)
                            @php
                                $selectedTp = $titikPantaus->where('id', $selectedTitikId)->first();
                            @endphp
                            <div class="alert bg-secondary border-0 mb-4 py-3 shadow-none d-flex align-items-center flex-wrap"
                                style="gap: 15px;">
                                <div class="mr-2">
                                    <small class="text-muted text-uppercase d-block mb-1"
                                        style="font-size:0.65rem; letter-spacing: 0.05em; font-weight:700;">Lokasi
                                        Fisik</small>
                                    @php
                                        $locations =
                                            $selectedTp && $selectedTp->lokasies->isNotEmpty()
                                                ? $selectedTp->lokasies->pluck('nama_lokasi')
                                                : collect();
                                        $displayLimit = 5;
                                        $count = $locations->count();
                                        $displayLocations = $locations->take($displayLimit)->join(', ');
                                        $remaining = $count - $displayLimit;
                                        $fullList = $locations->join(', ');
                                    @endphp
                                    <h4 class="mb-0 text-dark font-weight-bold"
                                        @if ($remaining > 0) data-toggle="tooltip" data-placement="bottom" title="{{ $fullList }}" style="cursor: pointer;" @endif>
                                        <i class="fas fa-map-marker-alt text-primary mr-2"></i>
                                        {{ $displayLocations ?: 'N/A' }}
                                        @if ($remaining > 0)
                                            <span class="text-muted ml-1" style="font-size: 0.8rem;">+{{ $remaining }}
                                                lagi</span>
                                        @endif
                                    </h4>
                                </div>
                                <div class="mr-2 border-left pl-3">
                                    <small class="text-muted text-uppercase d-block mb-1"
                                        style="font-size:0.65rem; letter-spacing: 0.05em; font-weight:700;">FORM</small>
                                    <h4 class="mb-0 text-dark font-weight-bold"><i class="ni ni-pin-3 text-info mr-2"></i>
                                        {{ $selectedTp ? $selectedTp->nama_titik : 'N/A' }}</h4>
                                </div>
                            </div>

                            <form action="{{ route('master-data.pengaturan-suhu.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="titik_pantau_id" value="{{ $selectedTitikId }}">

                                <div class="bg-secondary rounded p-4 mb-4">
                                    <h5 class="mb-3 text-muted text-uppercase font-weight-bold"
                                        style="font-size:0.75rem; letter-spacing:0.05em;">
                                        <i class="ni ni-bullet-list-67 mr-1"></i> Daftar Master Jenis Suhu
                                    </h5>
                                    <div class="row">
                                        @foreach ($parameters as $param)
                                            <div class="col-md-6 col-sm-6 mb-3">
                                                <div
                                                    class="border bg-white rounded p-3 d-flex align-items-center shadow-sm">
                                                    <div
                                                        class="custom-control custom-checkbox m-0 d-flex align-items-center w-100">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="param_{{ $param->id }}" name="parameters[]"
                                                            value="{{ $param->id }}"
                                                            @if (in_array($param->id, $assignedParameters)) checked @endif>
                                                        <label
                                                            class="custom-control-label font-weight-bold d-flex flex-column justify-content-center w-100"
                                                            for="param_{{ $param->id }}" style="padding-top: 3px;">
                                                            {{ $param->nama }}
                                                            <div style="margin-top: 4px;">
                                                                <span class="badge badge-dot">
                                                                    <i class="bg-info"></i>
                                                                    <span class="text-dark small font-weight-bold">Satuan:
                                                                        {{ $param->satuan ?? '-' }}</span>
                                                                </span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($parameters->isEmpty())
                                        <div class="text-center text-muted">Belum ada master data indikator jenis suhu.
                                            Tambahkan dulu di master data.</div>
                                    @endif
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="ni ni-check-bold mr-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-5">
                                <i class="ni ni-pin-3 text-muted mb-3" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Silakan pilih lokasi atau form pada dropdown di atas untuk
                                    mulai menyetel indikator suhu.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
@endpush
