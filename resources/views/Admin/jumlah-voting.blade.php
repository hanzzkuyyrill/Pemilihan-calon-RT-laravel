@extends('layout.main')

@section('title', 'Jumlah Voting')
@section('page-title', 'Jumlah Voting')

@section('content')

  <style>
    .kandidat-item {
      display: flex;
      align-items: center;
      padding: 15px;
      border-bottom: 1px solid #e9ecef;
      transition: 0.2s ease;
    }

    .kandidat-item:hover {
      background: #f8f9fa;
    }

    .kandidat-img {
      width: 65px;
      height: 65px;
      border-radius: 50%;
      object-fit: cover;
    }

    .vote-count {
      font-size: 26px;
      font-weight: bold;
      color: #0d47a1;
      text-align: right;
    }
  </style>

  <div class="container-fluid">

    {{-- TITLE --}}
    <div class="mb-4">
      <h3 class="fw-bold text-primary mb-1">Hasil Jumlah Voting</h3>
      <small class="text-muted">Urut berdasarkan jumlah suara terbanyak.</small>
    </div>


    <div class="row g-4">

      {{-- BAGIAN KIRI --}}
      <div class="col-md-8">

        {{-- CARD TOTAL SUARA --}}
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body d-flex justify-content-between align-items-center">

            <div>
              <p class="text-uppercase text-muted small mb-1">Total Suara</p>
              <h1 class="fw-bold text-primary">{{ $totalVotes ?? 0 }}</h1>
            </div>

            <div class="text-muted small">
              (Area Chart)
            </div>

          </div>
        </div>

      </div>


      {{-- BAGIAN KANAN: LIST KANDIDAT --}}
      <div class="col-md-4">

        <h6 class="text-uppercase text-muted mb-2">Data Kandidat</h6>

        <div class="card shadow-sm border-0">
          <div class="list-group list-group-flush">

            @forelse($calons as $c)
              <div class="kandidat-item">

                {{-- FOTO --}}
                <img src="{{ $c->foto_url }}" class="kandidat-img" alt="{{ $c->nama }}">

                {{-- INFO --}}
                <div class="ms-3 flex-grow-1">
                  <div class="fw-semibold">{{ $c->nama }}</div>
                  <small class="text-muted">Kandidat 0{{ $c->id }}</small>
                </div>

                {{-- JUMLAH SUARA --}}
                <div class="text-end">
                  <div class="vote-count">{{ $c->votes_count }}</div>
                  <small class="text-muted">Suara</small>
                </div>

              </div>
            @empty

              <div class="text-center text-muted py-4">
                Belum ada kandidat.
              </div>

            @endforelse

          </div>
        </div>

      </div>

    </div>
  </div>

@endsection