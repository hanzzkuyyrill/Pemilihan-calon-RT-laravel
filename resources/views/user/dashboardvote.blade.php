<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Daftar Kandidat — Vote</title>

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

    .card {
      background: white;
      border-radius: 14px;
      transition: .2s;
      border: 1px solid rgba(0, 0, 0, 0.04);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
    }
  </style>
</head>

<body>
  <div class="max-w-7xl mx-auto py-10 px-6">

    {{-- HEADER GLOBAL --}}
    <header class="relative flex items-center justify-between mb-10">

      {{-- Logo --}}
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

      {{-- User --}}
      <div class="text-right">
        <div class="font-semibold text-slate-900">{{ $warga->nama ?? 'Warga' }}</div>
        <div class="text-xs text-gray-500">{{ $warga->nik ?? '-' }}</div>
      </div>

    </header>



    {{-- ALERT --}}
    @if(session('success'))
    <div class="mb-4 p-3 bg-green-50 text-green-700 border border-green-200 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="mb-4 p-3 bg-red-50 text-red-700 border border-red-200 rounded">{{ session('error') }}</div>
    @endif

    <h1 class="text-2xl font-bold mb-6">Daftar Kandidat</h1>

    {{-- LIST KANDIDAT --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

      @foreach($kandidats as $c)
      <article class="card p-6 flex flex-col items-center text-center">

        <img src="{{ $c->foto ? asset('storage/'.$c->foto) : 'https://ui-avatars.com/api/?name='.urlencode($c->nama) }}"
          class="w-28 h-28 rounded-full object-cover mb-4">

        <h3 class="font-semibold text-gray-800">{{ $c->nama }}</h3>

        <p class="text-sm text-gray-500 mt-2 mb-1">
          {{ \Illuminate\Support\Str::limit($c->visi ?? '-', 100) }}
        </p>
        <p class="text-xs text-gray-400 mb-4">Blok: {{ $c->blok_rumah ?? '-' }}</p>

        <div class="w-full flex gap-3">
          <a href="{{ route('user.vote.show', $c->id) }}"
            class="w-1/2 text-center py-2 rounded-lg border hover:bg-gray-50 text-sm">
            Lihat Detail
          </a>

          <form action="{{ route('user.vote.submit', $c->id) }}" method="POST" class="w-1/2">
            @csrf

            @php
            $hasVoted = DB::table('votes')->where('user_id', session('warga_id'))->exists();
            @endphp

            @if(!$hasVoted)
            <button class="w-full btn-accent py-2 rounded-lg text-sm font-semibold">Pilih</button>
            @else
            <div class="w-full text-center py-2 rounded-lg border border-amber-300 text-amber-600 text-sm">
              Sudah memilih
            </div>
            @endif
          </form>
        </div>
      </article>
      @endforeach
    </div>

    <footer class="text-xs text-gray-400 text-center mt-8">
      © {{ date('Y') }} Sistem Pemilihan RT
    </footer>

  </div>
</body>

</html>