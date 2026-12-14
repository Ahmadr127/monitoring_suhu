@extends('layout.app')

@section('title', 'Master Satuan')

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Master Satuan</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Kelola seluruh satuan pengukuran suhu/kelembapan secara terpusat (contoh: °C, %, °F).</p>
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
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Gagal!</strong> {{ session('error') }}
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
                                <h3 class="mb-0">Daftar Master Satuan</h3>
                            </div>
                            <div class="col-12 col-md-5 text-md-right mt-2 mt-md-0">
                                <button type="button" class="btn btn-sm btn-primary w-100-mobile" data-toggle="modal" data-target="#modalTambah">
                                    <i class="fas fa-plus mr-2"></i> Tambah Data
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <!-- Projects table -->
                        <table class="table align-items-center table-flush table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col" width="10%" class="text-center">No</th>
                                    <th scope="col">Nama Satuan</th>
                                    <th scope="col" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($satuans as $index => $satuan)
                                    <tr>
                                        <td class="text-center">{{ ($satuans->currentPage() - 1) * $satuans->perPage() + $loop->iteration }}</td>
                                        <th scope="row">
                                            <span class="mb-0 text-sm font-weight-bold text-dark">{{ $satuan->nama_satuan }}</span>
                                        </th>
                                        <td class="text-center">
                                            <div class="flex-center gap-1">
                                                <button class="btn btn-sm btn-info btn-edit" 
                                                    data-id="{{ $satuan->id }}" 
                                                    data-nama="{{ $satuan->nama_satuan }}" 
                                                    data-toggle="modal" 
                                                    data-target="#modalEdit"
                                                    title="Edit Satuan">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                
                                                <form action="{{ route('master-data.satuan.destroy', $satuan->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus sistem satuan ini?');" title="Hapus Satuan">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">Belum ada master satuan yang ditambahkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($satuans->hasPages())
                        <div class="card-footer py-2">
                            <div class="d-flex justify-content-center">
                                {{ $satuans->links() }}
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
                    <form action="{{ route('master-data.satuan.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary"><i class="fas fa-plus"></i> Tambah Master Satuan</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary text-left">
                            <div class="form-group mb-0">
                                <label class="form-control-label">Nama Satuan / Simbol <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" name="nama_satuan" placeholder="Contoh: °C, %, Derajat..." required>
                                <small class="text-muted mt-2 d-block">Satuan ini akan muncul sebagai opsi saat Anda membuat Master Suhu baru.</small>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save mr-2"></i> Simpan Satuan</button>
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
                            <h5 class="modal-title text-primary"><i class="fas fa-edit"></i> Edit Master Satuan</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary text-left">
                            <div class="form-group mb-0">
                                <label class="form-control-label">Nama Satuan / Simbol <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" id="editNamaSatuan" name="nama_satuan" required>
                                <small class="text-danger mt-2 d-block">Peringatan: Jika Anda mengedit nama satuan ini, maka tulisan satuan di seluruh aplikasi akan ikut berubah.</small>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save mr-2"></i> Update Satuan</button>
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
        $('.btn-edit').on('click', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            
            $('#editNamaSatuan').val(nama);
            
            var url = "{{ url('/master-data/satuan') }}/" + id;
            $('#formEdit').attr('action', url);
        });
    });
</script>
@endpush
