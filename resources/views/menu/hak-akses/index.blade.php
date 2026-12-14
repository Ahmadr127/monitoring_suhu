@extends('layout.app')
@section('title', 'Hak Akses')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="header-body">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12 col-12">
                        <h6 class="h2 text-white d-block mb-0">Manajemen Hak Akses</h6>
                        <p class="text-white opacity-8 mt-1 mb-0 d-none d-lg-block">Halaman untuk mengatur dan
                            mendistribusikan hak akses menu berdasarkan role dalam sistem.</p>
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
                                <h3 class="mb-0">Pengaturan Hak Akses</h3>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- PILIH ROLE --}}
                        <form action="{{ route('hak-akses.index') }}" method="GET">
                            <div class="form-group mb-4">
                                <label class="form-control-label font-weight-bold" for="role_id">Pilih Role</label>
                                <select class="form-control" name="role_id" id="role_id" onchange="this.form.submit()">
                                    <option value="">-- Pilih Role --</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            @if ($selectedRole && $selectedRole->id == $role->id) selected @endif>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>

                        <hr class="my-3">

                        {{-- FORM HAK AKSES --}}
                        @if ($selectedRole)
                            <h4 class="mb-4">
                                <i class="ni ni-key-25 mr-2"></i>
                                Hak Akses: <strong>{{ $selectedRole->name }}</strong>
                            </h4>

                            <form action="{{ route('hak-akses.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="role_id" value="{{ $selectedRole->id }}">

                                <div class="bg-secondary rounded p-4 mb-4">
                                    <h5 class="mb-3 text-muted text-uppercase font-weight-bold"
                                        style="font-size:0.75rem; letter-spacing:0.05em;">
                                        <i class="ni ni-bullet-list-67 mr-1"></i> Daftar Menu Sistem
                                    </h5>
                                    <div class="row">
                                        @php
                                            $assignedMenus = $assignedMenuIds;
                                        @endphp
                                        @foreach ($menus as $menu)
                                            <div class="col-md-6 col-sm-6 mb-3">
                                                <div
                                                    class="border bg-white rounded p-3 d-flex align-items-center shadow-sm">
                                                    <div class="custom-control custom-checkbox m-0">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="menu_{{ $menu->id }}" name="menus[]"
                                                            value="{{ $menu->id }}"
                                                            @if (in_array($menu->id, $assignedMenus) || ($selectedRole && $selectedRole->id == 1)) checked @endif>
                                                        <label class="custom-control-label font-weight-bold"
                                                            for="menu_{{ $menu->id }}">
                                                            {{ $menu->name }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="ni ni-check-bold mr-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-5">
                                <i class="ni ni-key-25 text-muted mb-3" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Silakan pilih role pada dropdown di atas untuk mulai
                                    mengatur hak akses menu.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
