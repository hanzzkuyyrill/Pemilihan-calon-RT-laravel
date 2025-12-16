@extends('layout.auth')

@section('title', 'Login Pemilih')


@section('content')
  <div class="auth-left1">
    <div class="hero">
      <img src="/images/voteinfix.png" width="175" alt="Voting Illustration">
      <h2>Welcome,Warga!</h2>
      <p>Silahkan masuk untuk melakukan pemilihan suara</p>
    </div>
  </div>



  <div class="auth-right">
    <h3>Login Pemilih</h3>
    <p class="lead">Masukkan No. NIK dan No. KK yang telah Anda laporkan ke pihak RT</p>

    {{-- Tampilkan pesan validasi umum --}}
    @if ($errors->any())
      <div class="alert-auth">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Tampilkan session('error') bila ada --}}
    @if (session('error'))
      <div class="alert-auth">{{ session('error') }}</div>
    @endif

    <form action="{{ route('auth.login.user.process') }}" method="POST" autocomplete="off" novalidate>
      @csrf

      <div class="form-group">
        <label class="form-label" for="nik">No. NIK</label>
        <input id="nik" name="nik" type="text" class="form-control @error('nik') is-invalid @enderror"
          value="{{ old('nik') }}" placeholder="Masukkan No.NIK" inputmode="numeric" maxlength="20" required>
        @error('nik')
          <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="no_kk">No. KK</label>
        <input id="no_kk" name="no_kk" type="text" class="form-control @error('no_kk') is-invalid @enderror"
          value="{{ old('no_kk') }}" placeholder="Masukkan No.KK" inputmode="numeric" maxlength="20" required>
        @error('no_kk')
          <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn-auth">Masuk</button>
    </form>

    <p class="auth-back">
      <a href="{{ route('auth.choose') }}">← Kembali</a>
    </p>
  </div>
@endsection