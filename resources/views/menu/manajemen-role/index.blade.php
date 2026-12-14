@extends('layout.app')
@section('title', 'Manajemen Role')

@section('content')

    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Manajemen Role</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Halaman master data untuk mengelola
                            peran (role) pengguna di dalam sistem.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 border-0 shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total Role</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $total_role }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-gradient-red text-white rounded-circle shadow">
                                            <i class="ni ni-badge"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-stats shadow border-0 mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Role Terpakai</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $role_terpakai }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-gradient-green text-white rounded-circle shadow">
                                            <i class="ni ni-check-bold"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="card card-stats shadow border-0 mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Role Kosong</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $role_kosong }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                                            <i class="ni ni-settings-gear-65"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page content -->
    <div class="container-fluid mt--7">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <!-- Input Form -->
            <div class="col-md-4 mb-4">
                <div class="card shadow border-0 px-1 py-1" style="border-top: 5px solid #5e72e4;">
                    <div class="card-header border-0 bg-white pb-3">
                        <h3 class="mb-0 text-primary"><i class="fas fa-plus-circle mr-2"></i>Tambah Role</h3>
                    </div>
                    <div class="card-body pt-0 compact-form">
                        <form action="{{ route('manajemen-role.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-control-label">Nama Role</label>
                                <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: Administrator" value="{{ old('name') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control form-control-sm" rows="4" placeholder="Keterangan mengenai peran ini..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block shadow mt-3">
                                <i class="fas fa-save mr-2"></i>SIMPAN DATA
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="col-md-8 mb-4">
                <div class="card shadow border-0">
                    <div class="card-header border-0 bg-secondary-lighter">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-5">
                                <h3 class="mb-0 text-primary"><i class="fas fa-shield-alt mr-2"></i>Daftar Role</h3>
                            </div>
                            <div class="col-12 col-md-7">
                                <form id="ajax-filter-form" action="{{ route('manajemen-role.index') }}" method="GET" class="form-inline justify-content-md-end">
                                    <div class="input-group input-group-merge input-group-alternative input-group-sm shadow-none border" style="width: 280px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
                                        </div>
                                        <input type="text" name="search" id="search-input" class="form-control text-dark border-0 pl-2 pr-4" placeholder="Cari role..." value="{{ request('search') }}">
                                        <div id="clear-search-input" class="input-group-append d-none" style="cursor: pointer;">
                                            <span class="input-group-text px-2"><i class="fas fa-times-circle text-danger"></i></span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div id="role-table-container" class="position-relative">
                        @fragment('role-table')
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col" width="10" class="sticky-col">No</th>
                                        <th scope="col">Nama Role</th>
                                        <th scope="col">Deskripsi</th>
                                        <th scope="col" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($roles as $index => $role)
                                        <tr>
                                            <td class="sticky-col text-center">{{ ($roles->currentPage() - 1) * $roles->perPage() + $loop->iteration }}</td>
                                            <td>
                                                <div class="media align-items-center">
                                                    <div class="media-body">
                                                        <span class="name mb-0 text-sm font-weight-bold text-primary">{{ $role->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="white-space: normal !important; max-width: 180px; min-width: 100px; word-break: break-word;">
                                                <div class="text-sm">
                                                    {{ $role->deskripsi ?? '-' }}
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="flex-center justify-content-center gap-1">
                                                    <button type="button" class="btn btn-sm btn-info px-3 shadow-none" 
                                                            data-toggle="modal" data-target="#editModal-{{ $role->id }}" 
                                                            title="Edit Role">
                                                        <i class="fas fa-edit mr-1"></i>
                                                    </button>
                                                    <form action="{{ route('manajemen-role.destroy', $role->id) }}" method="POST" 
                                                        class="d-inline mb-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini? Hak Akses terkait juga bisa terhapus!');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger px-3 shadow-none" 
                                                                title="Hapus Role">
                                                            <i class="fas fa-trash mr-1"></i>
                                                        </button>
                                                    </form>
                                                </div>

                                                <!-- Edit Modal -->
                                                <div class="modal text-left" id="editModal-{{ $role->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel-{{ $role->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                                        <div class="modal-content border-0">
                                                            <div class="modal-header bg-primary py-3">
                                                                <h5 class="modal-title text-white" id="editModalLabel-{{ $role->id }}"><i class="fas fa-badge mr-2"></i>Edit Role</h5>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('manajemen-role.update', $role->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body bg-secondary compact-form text-left px-4 pt-4">
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Nama Role</label>
                                                                        <input type="text" name="name" class="form-control form-control-sm" required value="{{ $role->name }}">
                                                                    </div>
                                                                    <div class="form-group text-left mb-0">
                                                                        <label class="form-control-label text-primary d-block text-left">Deskripsi</label>
                                                                        <textarea name="deskripsi" class="form-control form-control-sm" rows="3" style="transition: none !important;">{{ $role->deskripsi }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer bg-secondary-lighter">
                                                                    <button type="button" class="btn btn-link text-primary ml-auto" data-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-primary shadow">Simpan Perubahan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="fas fa-shield-alt fa-3x text-muted mb-3 d-block"></i>
                                                <span class="text-muted">Tidak ada data role yang ditemukan.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($roles->hasPages())
                            <div class="card-footer py-3 border-0">
                                <div class="d-flex justify-content-center mt-2">
                                    {{ $roles->onEachSide(0)->links() }}
                                </div>
                            </div>
                        @endif
                        @endfragment
                        
                        <!-- Loading Overlay -->
                        <div id="loading-overlay" class="position-absolute w-100 h-100 top-0 left-0 d-none" style="background: rgba(255,255,255,0.8); z-index: 100; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(2px);">
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <div class="mt-2 text-primary font-weight-bold text-sm">Memuat Data...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/manajemen.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initManajemenAjax({
            containerId: 'role-table-container',
            baseUrl: "{{ route('manajemen-role.index') }}"
        });
    });
</script>
@endpush
