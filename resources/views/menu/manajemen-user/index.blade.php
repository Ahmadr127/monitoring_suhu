@extends('layout.app')
@section('title', 'Manajemen User')

@section('content')

    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Manajemen User</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Halaman master data untuk mengelola
                            daftar pengguna dan kredensial akses ke dalam sistem.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-6">
                        <div class="card card-stats mb-4 mb-xl-0 border-0 shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Total User</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $total_user }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-gradient-red text-white rounded-circle shadow">
                                            <i class="ni ni-circle-08"></i>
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
                                        <h5 class="card-title text-uppercase text-muted mb-0">User Aktif</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $user_aktif }}</span>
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
                                        <h5 class="card-title text-uppercase text-muted mb-0">User Pending</h5>
                                        <span class="h2 font-weight-bold mb-0">{{ $user_nonaktif }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                                            <i class="ni ni-time-alarm"></i>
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
                <div class="card shadow border-0" style="border-top: 5px solid #5e72e4;">
                    <div class="card-header border-0 bg-white pb-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0 text-primary"><i class="fas fa-user-plus mr-2"></i>Tambah User</h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-3 compact-form">
                        <form action="{{ route('manajemen-user.store') }}" method="POST">
                            @csrf
                            <h6 class="heading-small text-muted font-weight-bold"><i class="fas fa-id-card mr-2"></i>Akun</h6>
                            
                            <div class="form-group">
                                <label class="form-control-label">NIP</label>
                                <input type="text" name="nip" class="form-control form-control-alternative form-control-sm" placeholder="2024001" value="{{ old('nip') }}">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-control-label">Username</label>
                                <input type="text" name="username" class="form-control form-control-alternative form-control-sm" required placeholder="budi.s" value="{{ old('username') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Nama Lengkap & Gelar</label>
                                <input type="text" name="nama_lengkap" class="form-control form-control-alternative form-control-sm" required placeholder="Nama Lengkap Sertijab" value="{{ old('nama_lengkap') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Email</label>
                                <input type="email" name="email" class="form-control form-control-alternative form-control-sm" required placeholder="email@rsazra.co.id" value="{{ old('email') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Password</label>
                                <input type="password" name="password" class="form-control form-control-alternative form-control-sm" required placeholder="••••••••">
                            </div>

                            <hr>
                            <h6 class="heading-small text-muted font-weight-bold"><i class="fas fa-briefcase mr-2"></i>Penempatan</h6>
                            
                            <div class="form-group">
                                <label class="form-control-label">Role Akses</label>
                                <select name="role_id" class="form-control form-control-alternative form-control-sm" required>
                                    <option value="">Pilih Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Unit Kerja</label>
                                <select name="unit_id" class="form-control form-control-alternative form-control-sm" required>
                                    <option value="">Pilih Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Profesi</label>
                                <select name="profesi" class="form-control form-control-alternative form-control-sm">
                                    <option value="">Pilih Profesi</option>
                                    <option value="Medis">Medis</option>
                                    <option value="Non Medis">Non Medis</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Atasan Langsung</label>
                                <input type="text" name="atasan_langsung" class="form-control form-control-alternative form-control-sm" placeholder="Nama Atasan">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">Status User</label>
                                <select name="status_user" class="form-control form-control-alternative form-control-sm font-weight-bold" required>
                                    <option value="aktif" class="text-success">AKTIF</option>
                                    <option value="pending" class="text-warning">PENDING</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block shadow mt-4">
                                <i class="fas fa-plus-circle mr-2"></i>SIMPAN USER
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
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <h3 class="mb-0 text-primary"><i class="fas fa-users mr-2"></i>Daftar User</h3>
                            </div>
                            <div class="col-12 col-md-8">
                                <form id="ajax-filter-form" action="{{ route('manajemen-user.index') }}" method="GET" class="form-inline justify-content-md-end">
                                    <div class="input-group input-group-merge input-group-alternative input-group-sm mr-md-2 mb-2 mb-md-0 shadow-none border" style="width: 200px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-filter text-muted"></i></span>
                                        </div>
                                        <select name="unit_filter" id="unit-filter-select" class="form-control text-dark border-0 pl-2 pr-4">
                                            <option value="">Semua Unit</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->id }}" {{ request('unit_filter') == $unit->id ? 'selected' : '' }}>{{ $unit->nama }}</option>
                                            @endforeach
                                        </select>
                                        <div id="clear-unit-filter" class="input-group-append d-none" style="cursor: pointer;">
                                            <span class="input-group-text px-2"><i class="fas fa-times-circle text-danger"></i></span>
                                        </div>
                                    </div>
                                    <div class="input-group input-group-merge input-group-alternative input-group-sm shadow-none border" style="width: 250px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
                                        </div>
                                        <input type="text" name="search" id="search-input" class="form-control text-dark border-0 pl-2 pr-4" placeholder="Cari user..." value="{{ request('search') }}">
                                        <div id="clear-search-input" class="input-group-append d-none" style="cursor: pointer;">
                                            <span class="input-group-text px-2"><i class="fas fa-times-circle text-danger"></i></span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div id="user-table-container" class="position-relative">
                        @fragment('user-table')
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col" width="10" class="sticky-col">No</th>
                                        <th scope="col">Data Karyawan</th>
                                        <th scope="col">Username / Email</th>
                                        <th scope="col">Akses</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $index => $user)
                                        <tr>
                                            <td class="sticky-col">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                                            <td>
                                                <div class="media align-items-center" style="min-width: 200px;">
                                                    <div class="media-body">
                                                        <span class="name mb-0 text-sm font-weight-bold">{{ $user->nama_lengkap }}</span>
                                                        <div class="text-muted text-xs">NIP: {{ $user->nip ?? '-' }} | {{ $user->profesi ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-sm"><b>{{ $user->username ?? '-' }}</b></div>
                                                <div class="text-muted text-xs">{{ $user->email }}</div>
                                            </td>
                                            <td>
                                                <span class="badge badge-dot mr-4">
                                                    <i class="bg-info"></i>
                                                    <span class="status">{{ $user->role_name ?? '-' }}</span>
                                                </span>
                                                <div class="text-xs text-muted">{{ $user->unit_nama ?? '-' }}</div>
                                            </td>
                                            <td>
                                                @if($user->status_user == 'aktif')
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="flex-center justify-content-center gap-1">
                                                    <button type="button" class="btn btn-sm btn-info px-3 shadow-none" 
                                                            data-toggle="modal" data-target="#editModal-{{ $user->id }}" 
                                                            title="Edit User">
                                                        <i class="fas fa-edit mr-1"></i>
                                                    </button>
                                                    <form action="{{ route('manajemen-user.destroy', $user->id) }}" method="POST" 
                                                        class="d-inline mb-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger px-3 shadow-none" 
                                                                title="Hapus User">
                                                            <i class="fas fa-trash mr-1"></i>
                                                        </button>
                                                    </form>
                                                </div>

                                                <!-- Edit Modal -->
                                                <div class="modal fade text-left" id="editModal-{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel-{{ $user->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                                        <div class="modal-content border-0">
                                                            <div class="modal-header bg-primary py-3">
                                                                <h5 class="modal-title text-white" id="editModalLabel-{{ $user->id }}"><i class="fas fa-user-edit mr-2"></i>Edit Data User</h5>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('manajemen-user.update', $user->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body bg-secondary compact-form text-left">
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">NIP</label>
                                                                        <input type="text" name="nip" class="form-control form-control-sm" value="{{ $user->nip }}">
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Username</label>
                                                                        <input type="text" name="username" class="form-control form-control-sm" required value="{{ $user->username }}">
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Nama Lengkap & Gelar</label>
                                                                        <input type="text" name="nama_lengkap" class="form-control form-control-sm" required value="{{ $user->nama_lengkap }}">
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Email</label>
                                                                        <input type="email" name="email" class="form-control form-control-sm" required value="{{ $user->email }}">
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Password <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
                                                                        <input type="password" name="password" class="form-control form-control-sm">
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Role Akses</label>
                                                                        <select name="role_id" class="form-control form-control-sm" required>
                                                                            @foreach ($roles as $role)
                                                                                <option value="{{ $role->id }}" @if ($user->role_id == $role->id) selected @endif>{{ $role->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Unit Kerja</label>
                                                                        <select name="unit_id" class="form-control form-control-sm" required>
                                                                            @foreach ($units as $unit)
                                                                                <option value="{{ $unit->id }}" @if ($user->unit_id == $unit->id) selected @endif>{{ $unit->nama }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Status User</label>
                                                                        <select name="status_user" class="form-control form-control-sm" required>
                                                                            <option value="aktif" @if($user->status_user == 'aktif') selected @endif>Aktif</option>
                                                                            <option value="pending" @if($user->status_user == 'pending') selected @endif>Pending</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Profesi</label>
                                                                        <select name="profesi" class="form-control form-control-sm">
                                                                            <option value="Medis" @if($user->profesi == 'Medis') selected @endif>Medis</option>
                                                                            <option value="Non Medis" @if($user->profesi == 'Non Medis') selected @endif>Non Medis</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group mb-0 text-left">
                                                                        <label class="form-control-label text-primary d-block text-left">Atasan Langsung</label>
                                                                        <input type="text" name="atasan_langsung" class="form-control form-control-sm" value="{{ $user->atasan_langsung }}">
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
                                            <td colspan="6" class="text-center py-5">
                                                <i class="fas fa-user-slash fa-3x text-muted mb-3 d-block"></i>
                                                <span class="text-muted">Tidak ada data user yang ditemukan.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($users->hasPages())
                            <div class="card-footer py-3 border-0">
                                <div class="d-flex justify-content-center mt-2">
                                    {{ $users->onEachSide(0)->links() }}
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
                                <div class="mt-2 text-primary font-weight-bold">Memuat Data...</div>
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
            containerId: 'user-table-container',
            baseUrl: "{{ route('manajemen-user.index') }}",
            filterId: 'unit-filter-select',
            filterParam: 'unit_filter',
            clearFilterId: 'clear-unit-filter'
        });
    });
</script>
@endpush
