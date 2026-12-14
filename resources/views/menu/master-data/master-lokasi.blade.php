@extends('layout.app')

@section('title', 'Master Lokasi')

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Master Lokasi</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Kelola daftar lokasi fisik (ruangan/lantai) di rumah sakit secara terpusat.</p>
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
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i> <strong>Gagal!</strong> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-header border-0 bg-white">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-7">
                                <h3 class="mb-0">Daftar Master Lokasi</h3>
                            </div>
                            <div class="col-12 col-md-5 text-md-right mt-2 mt-md-0">
                                <button type="button" class="btn btn-sm btn-primary w-100-mobile" data-toggle="modal" data-target="#modalTambah">
                                    <i class="fas fa-plus mr-2"></i> Tambah Lokasi
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col" width="10%" class="text-center">No</th>
                                    <th scope="col">Nama Lokasi</th>
                                    <th scope="col" class="text-center">Unit</th>
                                    <th scope="col" class="text-center">Deskripsi</th>
                                    <th scope="col" class="text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lokasies as $index => $lokasi)
                                    <tr>
                                        <td class="text-center">{{ ($lokasies->currentPage() - 1) * $lokasies->perPage() + $loop->iteration }}</td>
                                        <th scope="row">
                                            <span class="mb-0 text-sm font-weight-bold text-dark">{{ $lokasi->nama_lokasi }}</span>
                                        </th>
                                        <td class="text-center">
                                            @foreach($lokasi->units as $unit)
                                            <span class="badge badge-pill text-white mr-1 mb-1" style="background-color: #007774; font-size: 0.75rem; padding: 5px 10px;">{{ $unit->nama }}</span>
                                            @endforeach
                                        </td>
                                        <td class="text-center">{{ $lokasi->deskripsi ?? '-' }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-info btn-edit" 
                                                data-id="{{ $lokasi->id }}" 
                                                data-nama="{{ $lokasi->nama_lokasi }}" 
                                                data-deskripsi="{{ $lokasi->deskripsi }}" 
                                                data-units="{{ json_encode($lokasi->units->pluck('id')) }}"
                                                data-toggle="modal" 
                                                data-target="#modalEdit"
                                                title="Edit Lokasi">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <form action="{{ route('master-data.master-lokasi.destroy', $lokasi->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus lokasi ini? Ini akan mematikan Titik Pantau yang terhubung.');" title="Hapus Lokasi">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">Belum ada master lokasi yang ditambahkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($lokasies->hasPages())
                        <div class="card-footer py-2">
                            <div class="d-flex justify-content-center">
                                {{ $lokasies->links() }}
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
                    <form action="{{ route('master-data.master-lokasi.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary"><i class="fas fa-plus-circle"></i> Tambah Master Lokasi</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary text-left">
                            <div class="form-group">
                                <label class="form-control-label">Nama Lokasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" name="nama_lokasi" placeholder="Misal: Laboratorium 1, IGD, Farmasi..." required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Pilih Unit (Opsional)</label>
                                <select class="form-control form-control-alternative" name="units[]" multiple id="choices-units-add" data-placeholder="Pilih unit...">
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-0">
                                <label class="form-control-label">Deskripsi / Detail (Opsional)</label>
                                <textarea class="form-control form-control-alternative" name="deskripsi" rows="3" placeholder="Tambahkan keterangan jika perlu..."></textarea>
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
                            <h5 class="modal-title text-primary"><i class="fas fa-edit"></i> Edit Master Lokasi</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary text-left">
                            <div class="form-group">
                                <label class="form-control-label">Nama Lokasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" id="editNamaLokasi" name="nama_lokasi" required>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Pilih Unit (Opsional)</label>
                                <select class="form-control form-control-alternative" name="units[]" multiple id="choices-units-edit" data-placeholder="Pilih unit...">
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-0">
                                <label class="form-control-label">Deskripsi / Detail (Opsional)</label>
                                <textarea class="form-control form-control-alternative" id="editDeskripsi" name="deskripsi" rows="3"></textarea>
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
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

<script src="{{ asset('js/master-data.js') }}"></script>
<script>
    $(document).ready(function() {
        window.choicesInstances = {};
        
        ['units-add', 'units-edit'].forEach(id => {
            const el = document.getElementById('choices-' + id);
            if (el) {
                window.choicesInstances[id] = initChoicesMulti(el, []);
            }
        });

        $('.btn-edit').on('click', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var deskripsi = $(this).data('deskripsi');
            var units = $(this).data('units'); 
            
            $('#editNamaLokasi').val(nama);
            $('#editDeskripsi').val(deskripsi);
            
            if (window.choicesInstances['units-edit']) {
                window.choicesInstances['units-edit'].removeActiveItems();
                if (units && units.length > 0) {
                    window.choicesInstances['units-edit'].setChoiceByValue(units.map(String));
                }
            }
            
            var url = "{{ url('/master-data/master-lokasi') }}/" + id;
            $('#formEdit').attr('action', url);
        });
    });
</script>
@endpush
