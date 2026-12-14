@extends('layout.app')

@section('title', 'Master Form')

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Master Form</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Halaman Master Form dipergunakan untuk membuat jenis/nama form pemantauan (contoh: Form Suhu Kulkas, Suhu Lemari) yang nantinya akan ditugaskan ke satu atau lebih Lokasi Fisik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 mb-5 mb-xl-0">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Gagal!</strong> Silakan periksa kembali isian Anda.
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-header border-0 bg-white">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-7">
                                <h3 class="mb-0">Daftar Form</h3>
                            </div>
                            <div class="col-12 col-md-5 text-md-right mt-2 mt-md-0">
                                <button type="button" class="btn btn-sm btn-primary w-100-mobile" data-toggle="modal" data-target="#modalTambah">
                                    <i class="fas fa-plus mr-2"></i> Tambah Form
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col" width="5%">No</th>
                                    <th scope="col">Nama Form</th>
                                    <th scope="col" class="text-center">Lokasi</th>
                                    <th scope="col" class="text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $index => $item)
                                    <tr>
                                        <td class="text-center">{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                                        <th scope="row">
                                            <span class="mb-0 text-sm font-weight-bold text-dark">{{ $item->nama_titik }}</span>
                                        </th>
                                        <td class="text-center">
                                            @php 
                                                $countLokasies = $item->lokasies->count();
                                                $firstLokasies = $item->lokasies->take(2);
                                                $allLokasiesNames = $item->lokasies->pluck('nama_lokasi')->join(', ');
                                            @endphp
                                            @forelse ($firstLokasies as $l)
                                                <span class="badge-custom">
                                                    {{ $l->nama_lokasi }}
                                                </span>
                                            @empty
                                                <span class="text-muted small"><i>Belum diset</i></span>
                                            @endforelse
                                            @if($countLokasies > 2)
                                                <span class="badge-custom" style="cursor: help;" 
                                                      data-toggle="tooltip" data-placement="top" title="{{ $allLokasiesNames }}">
                                                    +{{ $countLokasies - 2 }} lagi
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="flex-center gap-1">
                                                <button class="btn btn-sm btn-info btn-edit"
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama_titik }}"
                                                    data-lokasi-ids="{{ $item->lokasies->pluck('id')->toJson() }}"
                                                    data-toggle="modal"
                                                    data-target="#modalEdit"
                                                    title="Edit Form">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <form action="{{ route('master-data.lokasi.destroy', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus form ini?');" title="Hapus Form">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">Belum ada lokasi yang ditambahkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($data->hasPages())
                        <div class="card-footer py-4 border-0">
                            <div class="d-flex justify-content-center">
                                {{ $data->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal Tambah Data -->
        <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0">
                    <form action="{{ route('master-data.lokasi.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary"><i class="fas fa-plus"></i> Tambah Form</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary">
                            <div class="form-group mb-3">
                                <label class="form-control-label font-weight-bold">Nama Form <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" name="nama_titik" placeholder="Contoh: Suhu Kulkas A, Suhu Ruangan..." required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-control-label font-weight-bold">Lokasi Fisik <span class="text-danger">*</span></label>
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <small class="text-muted d-block">Pilih satu atau lebih lokasi fisik.</small>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 select-all-btn" data-target="tambahLokasiIds" data-all-values="{{ $lokasies->pluck('id')->toJson() }}" style="font-size: 0.7rem; min-width: 80px;">Pilih Semua</button>
                                </div>
                                <select name="lokasi_ids[]" id="tambahLokasiIds" class="choices-multi" multiple required>
                                    @foreach($lokasies as $l)
                                        <option value="{{ $l->id }}">{{ $l->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save mr-2"></i> Simpan Lokasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Data -->
        <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0">
                    <form id="formEdit" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary"><i class="fas fa-edit"></i> Edit Form</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary">
                            <div class="form-group mb-3">
                                <label class="form-control-label font-weight-bold">Nama Form <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" id="editNamaTitik" name="nama_titik" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-control-label font-weight-bold">Lokasi Fisik <span class="text-danger">*</span></label>
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <small class="text-muted d-block">Pilih satu atau lebih lokasi fisik.</small>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 select-all-btn" data-target="editLokasiIds" data-all-values="{{ $lokasies->pluck('id')->toJson() }}" style="font-size: 0.7rem; min-width: 80px;">Pilih Semua</button>
                                </div>
                                <select name="lokasi_ids[]" id="editLokasiIds" class="choices-multi" multiple required>
                                    @foreach($lokasies as $l)
                                        <option value="{{ $l->id }}">{{ $l->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save mr-2"></i> Update Lokasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



@push('scripts')
<script src="{{ asset('js/master-data.js') }}"></script>
<script>
    $(document).ready(function() {
        window.choicesInstances = {};

        // Init Tambah when modal opens
        $('#modalTambah').on('shown.bs.modal', function () {
            if (!window.choicesInstances['tambahLokasiIds']) {
                window.choicesInstances['tambahLokasiIds'] = initChoicesMulti(document.getElementById('tambahLokasiIds'), []);
            } else {
                window.choicesInstances['tambahLokasiIds'].removeActiveItems();
            }
        });

        // Init Edit when modal opens
        $('#modalEdit').on('show.bs.modal', function (e) {
            var btn       = $(e.relatedTarget);
            var id        = btn.data('id');
            var nama      = btn.data('nama');
            var lokasiIds = btn.data('lokasi-ids');

            $('#formEdit').attr('action', "{{ url('/master-data/lokasi') }}/" + id);
            $('#editNamaTitik').val(nama);
            
            if (window.choicesInstances['editLokasiIds']) {
                window.choicesInstances['editLokasiIds'].destroy();
            }
            window.choicesInstances['editLokasiIds'] = initChoicesMulti(document.getElementById('editLokasiIds'), lokasiIds);
        });

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        $('#modalEdit, #modalTambah').on('hidden.bs.modal', function() {
            $('[data-toggle="tooltip"]').tooltip('hide');
        });
    });
</script>
@endpush
