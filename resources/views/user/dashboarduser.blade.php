<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Gunakan Hak Pilih Anda — Dashboard Pemilih</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      --accent-start: #ff9a2a;
      --accent-end: #ff7a00;
    }

    body {
      font-family: "Poppins";
      background: linear-gradient(180deg, #f7fbff, #eef7ff);
    }

    nav a {
      transition: .22s;
      padding: 6px 12px;
      border-radius: 10px;
      color: #475569;
    }

    nav a:hover {
      background: rgba(255, 154, 42, 0.12);
      color: var(--accent-end);
    }

    nav a.active {
      background: rgba(255, 154, 42, 0.14);
      color: var(--accent-end);
      font-weight: 600;
    }

    .btn-accent {
      background: linear-gradient(180deg, var(--accent-start), var(--accent-end));
      color: white;
    }
  </style>
</head>

<body class="min-h-screen">
  <div class="max-w-7xl mx-auto py-10 px-6">

    {{-- HEADER GLOBAL --}}
    <header class="relative flex items-center justify-between mb-10">

      {{-- Logo Kiri --}}
      <div class="text-orange-500 font-extrabold text-xl">VoteIn</div>

      {{-- Menu Tengah --}}
      @php
        $isDashboard = request()->routeIs('user.dashboard');
        $isVote = request()->routeIs('user.vote') || request()->routeIs('user.vote.*');
        $isJumlah = request()->routeIs('user.jumlahvote');
      @endphp

      <nav class="absolute left-1/2 -translate-x-1/2 flex gap-8 text-sm font-medium text-gray-700">
        <a href="{{ route('user.dashboard') }}" class="{{ $isDashboard ? 'active' : '' }}">Home</a>
        <a href="{{ route('user.vote') }}" class="{{ $isVote ? 'active' : '' }}">Vote</a>
        <a href="{{ route('user.jumlahvote') }}" class="{{ $isJumlah ? 'active' : '' }}">Jumlah Vote</a>
      </nav>

      {{-- User Info + Logout --}}
      <div class="flex items-center gap-4">
        <div class="text-right">
          <div class="font-semibold text-slate-900">{{ $warga->nama ?? 'Warga' }}</div>
          <div class="text-xs text-gray-500">{{ $warga->nik ?? '-' }}</div>
        </div>

        <form action="{{ route('auth.logout') }}" method="POST">
          @csrf
          <button class="px-4 py-2 bg-orange-500 text-white rounded-full text-sm">
            Logout
          </button>
        </form>
      </div>

    </header>



    {{-- HERO --}}
    <section class="mb-12">
      <div class="bg-white rounded-2xl p-10 shadow w-full">
        <div class="flex flex-col md:flex-row items-center gap-8">
          <div class="md:flex-1">
            <h1 class="text-4xl font-extrabold">
              Gunakan Hak <span class="text-orange-500">Pilih Anda</span>
            </h1>

            <p class="text-gray-600 mt-3 max-w-lg" style="margin-bottom: 25px; padding-bottom: 50px;">
              Wujudkan lingkungan yang lebih baik lewat pilihanmu hari ini.
            </p>

            <div class="mt-6 flex gap-4">
              <a href="{{ route('user.vote') }}" class="btn-accent px-5 py-2 rounded-lg">Mulai Vote</a>
              <a href="{{ route('user.jumlahvote') }}" class="px-5 py-2 rounded-lg border">Lihat Jumlah Vote</a>
            </div>
          </div>

          <img src="/images/votes.jpg" width="220" style="margin-right: 25px;" alt="Voting Illustration">
        </div>
      </div>
    </section>

    {{-- KANDIDAT --}}
    <section class="mb-12">
      <h2 class="text-xl font-semibold mb-6">Kandidat</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($kandidats as $c)
          <div class="bg-white p-6 text-center rounded-xl shadow">
            <img
              src="{{ $c->foto ? asset('storage/' . $c->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($c->nama) }}"
              class="w-28 h-28 rounded-full object-cover mx-auto mb-4" />

            <h3 class="font-semibold">{{ $c['nama'] }}</h3>
            <p class="text-sm text-gray-500">{{ $c['keterangan'] }}</p>
            <p class="text-xs text-gray-400 mb-4">Blok {{ $c['blok_rumah'] }}</p>

            <form action="{{ route('user.vote.submit', $c['id']) }}" method="POST">
              @csrf
              <button class="btn-accent w-full py-2 rounded-lg font-semibold">Pilih</button>
            </form>
          </div>
        @endforeach
      </div>
    </section>
  </div>
</body>

</html>