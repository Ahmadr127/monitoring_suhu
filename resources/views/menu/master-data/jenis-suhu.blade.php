@extends('layout.app')

@section('title', 'Master Suhu')

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Master Suhu</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Kelola seluruh jenis suhu (indikator) yang bisa dipakai dalam sistem aplikasi pemantauan ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--7">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <span class="alert-icon"><i class="ni ni-like-2"></i></span>
                <span class="alert-text"><strong>Berhasil!</strong> {{ session('success') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <span class="alert-icon"><i class="fas fa-exclamation-triangle"></i></span>
                <span class="alert-text"><strong>Gagal!</strong> {{ session('error') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0 bg-white">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-7">
                                <h3 class="mb-0">Daftar Master Suhu</h3>
                            </div>
                            <div class="col-12 col-md-5 text-md-right mt-2 mt-md-0">
                                <button type="button" class="btn btn-sm btn-primary w-100-mobile" data-toggle="modal" data-target="#modalTambah">
                                    <i class="fas fa-plus mr-1"></i> Tambah Suhu
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center" scope="col" width="10%">NO</th>
                                    <th scope="col">NAMA SUHU</th>
                                    <th class="text-center" scope="col">STANDAR SUHU</th>
                                    <th class="text-center" scope="col">SATUAN</th>
                                    <th class="text-center" scope="col">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($parameters as $index => $param)
                                    <tr>
                                        <td class="text-center">{{ ($parameters->currentPage() - 1) * $parameters->perPage() + $loop->iteration }}</td>
                                        <td><strong>{{ $param->nama }}</strong></td>
                                        <td class="text-center">
                                            @if(!is_null($param->standar_min) && !is_null($param->standar_max))
                                                Min {{ $param->standar_min }} | Max {{ $param->standar_max }}
                                            @elseif(!is_null($param->standar_min))
                                                Min {{ $param->standar_min }}
                                            @elseif(!is_null($param->standar_max))
                                                Max {{ $param->standar_max }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($param->satuan)
                                                <span>{{ $param->satuan }}</span>
                                            @else
                                                <span>-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="flex-center gap-1">
                                                <button type="button" class="btn btn-sm btn-info btn-edit" 
                                                        data-toggle="modal" data-target="#modalEdit"
                                                        data-id="{{ $param->id }}" 
                                                        data-nama="{{ $param->nama }}" 
                                                        data-satuan="{{ $param->satuan }}"
                                                        data-standar_min="{{ $param->standar_min }}"
                                                        data-standar_max="{{ $param->standar_max }}"
                                                        title="Edit Suhu">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('master-data.jenis-suhu.destroy', $param->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Suhu"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data master jenis suhu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($parameters->hasPages())
                        <div class="card-footer py-2">
                            <div class="d-flex justify-content-center">
                                {{ $parameters->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Modal Tambah --}}
        <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0">
                    <form action="{{ route('master-data.jenis-suhu.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary"><i class="fas fa-plus"></i> Tambah Master Suhu</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary">
                            <div class="form-group mb-3">
                                <label class="form-control-label">Nama Jenis Suhu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" name="nama" placeholder="Contoh: Suhu Chiller, Suhu Ruangan..." required>
                            </div>
                            <div class="form-group mb-0">
                                <label class="form-control-label">Satuan (Unit)</label>
                                <select class="form-control form-control-alternative" name="satuan">
                                    <option value="">-- Tanpa Satuan --</option>
                                    @foreach($satuans as $sat)
                                        <option value="{{ $sat->nama_satuan }}">{{ $sat->nama_satuan }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted text-xs mt-1 d-block"><i class="fas fa-info-circle mr-1"></i> Data di atas diambil dari <a href="{{ route('master-data.satuan') }}">Master Satuan</a>.</small>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label class="form-control-label">Standar Min</label>
                                    <input type="number" step="0.01" class="form-control form-control-alternative" name="standar_min" placeholder="Contoh: 2">
                                </div>
                                <div class="col-6">
                                    <label class="form-control-label">Standar Max</label>
                                    <input type="number" step="0.01" class="form-control form-control-alternative" name="standar_max" placeholder="Contoh: 8">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Edit --}}
        <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0">
                    <form id="formEdit" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header bg-white">
                            <h5 class="modal-title text-primary"><i class="fas fa-edit"></i> Edit Master Jenis Suhu</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body bg-secondary">
                            <div class="form-group mb-3">
                                <label class="form-control-label">Nama Jenis Suhu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-alternative" id="editNama" name="nama" required>
                            </div>
                            <div class="form-group mb-0">
                                <label class="form-control-label">Satuan (Unit)</label>
                                <select class="form-control form-control-alternative" id="editSatuan" name="satuan">
                                    <option value="">-- Tanpa Satuan --</option>
                                    @foreach($satuans as $sat)
                                        <option value="{{ $sat->nama_satuan }}">{{ $sat->nama_satuan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label class="form-control-label">Standar Min</label>
                                    <input type="number" step="0.01" class="form-control form-control-alternative" id="editStandarMin" name="standar_min">
                                </div>
                                <div class="col-6">
                                    <label class="form-control-label">Standar Max</label>
                                    <input type="number" step="0.01" class="form-control form-control-alternative" id="editStandarMax" name="standar_max">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-0">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Update</button>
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
            var satuan = $(this).data('satuan');

            $('#editNama').val(nama);
            $('#editSatuan').val(satuan);
            $('#editStandarMin').val($(this).data('standar_min'));
            $('#editStandarMax').val($(this).data('standar_max'));
            
            var url = "{{ url('master-data/jenis-suhu') }}/" + id;
            $('#formEdit').attr('action', url);
        });
    });
</script>
@endpush
