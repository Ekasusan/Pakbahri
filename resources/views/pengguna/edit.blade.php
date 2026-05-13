<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengguna</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            color: white;
            padding: 15px;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>

<body>

<div class="container mt-5" style="max-width: 600px;">

    <div class="card">
        <div class="header text-center">
            <h4>✏️ Edit Pengguna</h4>
        </div>

        <div class="card-body p-4">

            <form action="/pengguna/{{ $pengguna->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" 
                           value="{{ $pengguna->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ $pengguna->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/pengguna" class="btn btn-secondary">⬅ Kembali</a>
                    <button class="btn btn-primary">💾 Update</button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>