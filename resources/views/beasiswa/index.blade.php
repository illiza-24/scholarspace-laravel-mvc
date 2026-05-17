<!DOCTYPE html>
<html>
<head>
    <title>Data Beasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f5f1e6;">

<div class="container py-5">

    <!-- Judul -->
    <h1 class="mb-4" style="color:#1e5aa8;">
        📚 Daftar Beasiswa
    </h1>

    <!-- Tombol tambah -->
    <a href="{{ url('/beasiswa/create') }}" class="btn btn-success mb-3">
        + Tambah Beasiswa
    </a>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover table-bordered mb-0">
                <thead>
                    <tr class="table-primary">
                        <th>Nama Beasiswa</th>
                        <th>Penyelenggara</th>
                        <th>Jenjang</th>
                        <th>Deadline</th>
                        <th>Link</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($beasiswas as $b)
                    <tr>
                        <td>{{ $b->nama_beasiswa }}</td>
                        <td>{{ $b->penyelenggara }}</td>
                        <td>{{ $b->jenjang }}</td>
                        <td>{{ $b->deadline }}</td>
                        <td>
                            <a href="{{ $b->link }}" target="_blank" class="btn btn-sm btn-info text-white">
                                Info
                            </a>
                        </td>
                        <td>
                            <a href="{{ url('/beasiswa/'.$b->id.'/edit') }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="{{ url('/beasiswa/'.$b->id.'/delete') }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin mau hapus?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>