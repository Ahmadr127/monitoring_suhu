@extends('layout.auth')

@section('title', 'Register | Sistem Informasi Monitoring Suhu')

@section('content')
  <!-- Main content wrapper with Full Screen Background -->
  <div class="header d-flex flex-column justify-content-center align-items-center" 
       style="min-height: 100vh; background: linear-gradient(135deg, #007774 0%, #005d5a 100%); position: relative; overflow: hidden; padding: 3rem 0;">
    
    <!-- Azra Branding Pattern -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; opacity: 0.15; pointer-events: none;
                background-image: 
                    radial-gradient(circle at 2px 2px, rgba(255,255,255,0.4) 1px, transparent 0);
                background-size: 32px 32px;">
    </div>
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; opacity: 0.1; pointer-events: none;
                background: linear-gradient(45deg, transparent 48%, rgba(255,255,255,0.5) 50%, transparent 52%),
                            linear-gradient(-45deg, transparent 48%, rgba(255,255,255,0.5) 50%, transparent 52%);
                background-size: 60px 60px;">
    </div>
    
    <div class="container" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
          <div class="card bg-secondary shadow-lg border-0" style="border-radius: 1rem;">
            <div class="card-body px-lg-5 py-lg-5">
              <div class="text-center mb-4">
                 <img src="{{ asset('img/logo azra.png') }}" style="max-height: 4rem; margin-bottom: 1rem;" alt="Logo Azra">
                 <h3 class="text-dark font-weight-bold mb-1">Buat Akun Baru</h3>
                 <p class="text-muted mb-3" style="font-size: 0.9rem;">Sistem Informasi Monitoring Suhu</p>
              </div>
              
              @if($errors->any())
                  <div class="alert alert-danger" style="font-size: 0.9rem;">
                      <ul class="mb-0 pl-3">
                          @foreach($errors->all() as $err)
                              <li>{{ $err }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif

              <form role="form" method="POST" action="{{ route('register.process') }}">
                @csrf
                
                <div class="form-group mb-3">
                  <div class="input-group input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-badge"></i></span>
                    </div>
                    <input class="form-control" placeholder="Nama Lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus>
                  </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                        <div class="input-group input-group-alternative">
                            <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ni ni-credit-card"></i></span>
                            </div>
                            <input class="form-control" placeholder="NIP (Opsional)" type="text" name="nip" value="{{ old('nip') }}">
                        </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                        <div class="input-group input-group-alternative">
                            <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ni ni-single-02"></i></span>
                            </div>
                            <input class="form-control" placeholder="Username" type="text" name="username" value="{{ old('username') }}" required>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                  <div class="input-group input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-email-83"></i></span>
                    </div>
                    <input class="form-control" placeholder="Email" type="email" name="email" value="{{ old('email') }}" required>
                  </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                        <div class="input-group input-group-alternative">
                            <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                            </div>
                            <input class="form-control" placeholder="Password" type="password" name="password" required>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                        <div class="input-group input-group-alternative">
                            <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                            </div>
                            <input class="form-control" placeholder="Ulangi Password" type="password" name="password_confirmation" required>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                <span class="input-group-text"><i class="ni ni-hat-3"></i></span>
                                </div>
                                <select class="form-control" name="profesi" required>
                                    <option value="" disabled selected>Pilih Profesi</option>
                                    <option value="Medis" {{ old('profesi') == 'Medis' ? 'selected' : '' }}>Medis</option>
                                    <option value="Non Medis" {{ old('profesi') == 'Non Medis' ? 'selected' : '' }}>Non Medis</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <div class="input-group input-group-alternative">
                                <div class="input-group-prepend">
                                <span class="input-group-text"><i class="ni ni-tie-bow"></i></span>
                                </div>
                                <input class="form-control" placeholder="Atasan Langsung" type="text" name="atasan_langsung" value="{{ old('atasan_langsung') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary my-4 w-100">Daftar Akun</button>
                </div>
                
                <div class="text-center mt-3">
                  <small class="text-muted">Sudah punya akun?</small>
                  <a href="{{ route('login') }}" class="text-primary font-weight-bold"><small>Login di sini</small></a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
