<!DOCTYPE html>
<html>
<head>
    <title>Tambah Beasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f5f1e6;">

<div class="container py-5">

    <h1 class="mb-4" style="color:#1e5aa8;">
        ➕ Tambah Beasiswa
    </h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ url('/beasiswa') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Beasiswa</label>
                    <input type="text" name="nama_beasiswa" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Penyelenggara</label>
                    <input type="text" name="penyelenggara" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jenjang</label>
                    <input type="text" name="jenjang" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Deadline</label>
                    <input type="date" name="deadline" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Link</label>
                    <input type="text" name="link" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ url('/beasiswa') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>