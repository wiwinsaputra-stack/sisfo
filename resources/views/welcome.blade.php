<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      position: relative;
      overflow: hidden;
    }

    /* Background image dengan animasi */
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: url("{{ asset('images/kampus.JPG') }}") no-repeat center center/cover;
      opacity: 0.25;
      z-index: -1;
      animation: zoomMove 20s infinite alternate ease-in-out;
    }

    /* Animasi zoom + geser */
    @keyframes zoomMove {
      0% {
        transform: scale(1) translate(0, 0);
      }
      50% {
        transform: scale(1.1) translate(-10px, -10px);
      }
      100% {
        transform: scale(1.05) translate(10px, 10px);
      }
    }

    .welcome-card {
      background: linear-gradient(135deg, #4facfe, #00f2fe);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      text-align: center;
      max-width: 600px;
      width: 100%;
      z-index: 1;
      color: #000000ff;
    }

    .welcome-card h1 {
      font-weight: 700;
    }

    .welcome-card p {
      font-size: 1.1rem;
    }

    .btn-custom {
      border-radius: 30px;
      padding: 12px 25px;
      font-size: 1rem;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <div class="welcome-card">
    <h1 class="mb-3">🎓 Selamat Datang</h1>
    <p class="lead mb-4"><span>Sistem Informasi Akademik Kampus Belajar Laravel</p>

    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary btn-custom">
        <i class="fas fa-user-graduate me-2"></i> Data Mahasiswa
      </a>
      <a href="{{ route('matakuliah.index') }}" class="btn btn-success btn-custom">
        <i class="fas fa-book me-2"></i> Data Mata Kuliah
      </a>
      <a href="{{ route('dosen.index') }}" class="btn btn-warning btn-custom text-dark">
        <i class="fas fa-chalkboard-teacher me-2"></i> Data Dosen
      </a>
    </div>
  </div>

  <!-- Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
</body>
</html>
