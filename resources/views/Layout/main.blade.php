<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Warga Bulian</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Poppins', sans-serif;
    }

    thead.table-primary th,
    thead.table-header-custom th {
      background-color: #3495EC !important;
      color: black !important;
    }



    /* Sidebar */
    .sidebar {
      background-color: #42A5F5;
      color: white;
      height: 100vh;
      width: 220px;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
    }

    .sidebar h2 {
      text-align: center;
      font-size: 18px;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background-color: #ff7a00;
    }

    /* Active menu */
    .sidebar a.active {
      background-color: #ff7a00 !important;
      font-weight: bold;
      border-left: 5px solid #fff;
    }

    /* Content area */
    .content {
      margin-left: 230px;
      padding: 20px;
    }

    /* Topbar */
    .topbar {
      background-color: #3495EC;
      color: white;
      padding: 10px 20px;
      margin-bottom: 20px;
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>
      <img src="/images/logo1.png" alt="Logo" style="width:35px; height:35px; object-fit:cover; border-radius:50%;">
      Admin RT
    </h2>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      📊 Dashboard
    </a>

    <a href="{{ route('admin.data-calon') }}" class="{{ request()->routeIs('admin.data-calon') ? 'active' : '' }}">
      👥 Data Calon RT
    </a>

    <a href="{{ route('admin.jumlah-voting') }}"
      class="{{ request()->routeIs('admin.jumlah-voting') ? 'active' : '' }}">
      📈 Jumlah Voting
    </a>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="topbar">
      <h4>Dashboard Data Warga </h4>
    </div>

    @yield('content')
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SweetAlert Delete Confirmation -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const deleteForms = document.querySelectorAll('form.delete-form');

      deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
          e.preventDefault();

          Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data ini akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
              popup: 'swal2-popup-centered',
              title: 'fw-bold',
              icon: 'text-warning'
            }
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit();
            }
          });
        });
      });
    });
  </script>

  <style>
    .swal2-popup-centered {
      top: 50% !important;
      transform: translateY(-50%) !important;
    }
  </style>

  <!-- Stack tambahan -->
  @stack('scripts')

</body>

</html>