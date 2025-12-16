@extends('layout.auth')

@section('title', 'Login Admin')


@section('content')
  <div class="auth-left">
    <div class="hero">
      <img src="/images/voteinfix.png" width="175" alt="Voting Illustration">
      <h2>Welcome, Admin!</h2>
      <p>Silakan masuk untuk mengelola sistem pemilihan dan data warga</p>
    </div>
  </div>

  <div class="auth-right">
    <h3>Login Admin</h3>
    <p class="lead">Masukkan username dan password khusus Admin</p>

    {{-- Pesan error --}}
    @if (session('error'))
      <div class="alert-auth">
        {{ session('error') }}
      </div>
    @endif

    <form action="{{ route('auth.login.admin.process') }}" method="POST">
      @csrf

      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input id="username" name="username" type="text" class="form-control" placeholder="Masukkan username" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan password"
          required>
      </div>

      <button type="submit" class="btn-auth" style="background:#009cff">Masuk</button>
    </form>

    <p class="auth-back">
      <a href="{{ route('auth.choose') }}">← Kembali</a>
    </p>
  </div>

@endsection