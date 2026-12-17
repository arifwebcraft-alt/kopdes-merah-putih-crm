<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kopdes Merah Putih CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #b91c1c 0%, #dc2626 45%, #f8fafc 45%, #ffffff 100%);
            min-height: 100vh;
        }
        .card-login {
            border: none;
            border-top: 6px solid #dc2626;
            border-radius: 12px;
        }
        .text-kopdes {
            color: #dc2626;
        }
        .btn-kopdes {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            font-weight: 600;
        }
        .btn-kopdes:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
            color: #ffffff;
        }
        .btn-demo {
            border: 1px solid #fecaca;
            background-color: #fef2f2;
            color: #991b1b;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .btn-demo:hover {
            background-color: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card card-login shadow-lg p-4 bg-white" style="width: 100%; max-width: 420px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 56px; height: 56px; background-color: #fef2f2; border: 2px solid #dc2626;">
                <span class="fw-bold text-kopdes fs-5">MP</span>
            </div>
            <h4 class="fw-bold text-kopdes mb-1">Kopdes Merah Putih</h4>
            <p class="text-muted small mb-0">Sistem Informasi & CRM Anggota</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@kopdes.test" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-kopdes w-100 py-2">Masuk</button>
        </form>

        <hr class="my-4">

        <div class="text-center">
            <p class="text-muted small mb-2 fw-semibold">Pilih Akun Demo (Klik untuk isi otomatis):</p>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-demo py-2" onclick="isiAkun('admin@kopdes.test', 'password')">
                    <strong>Admin Pengurus</strong> — admin@kopdes.test
                </button>
                <button type="button" class="btn btn-demo py-2" onclick="isiAkun('budi@kopdes.test', 'password')">
                    <strong>Anggota (Budi)</strong> — budi@kopdes.test
                </button>
            </div>
        </div>
    </div>

    <script>
        function isiAkun(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>