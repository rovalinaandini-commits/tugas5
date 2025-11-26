<!DOCTYPE html>
    <html>
        <head>
        <meta charset="UTF-8">
        <title>CRUD Mahasiswa</title>
        </head>
        <body>
        <h1>Sistem Informasi Mahasiswa</h1>
        <hr>
        @if(session('success'))
        <div style="background-color: lightgreen; padding: 5px;">
        <strong>BERHASIL:</strong> {{ session('success') }}
        </div>
        <br>
        @endif
        @yield('content')
        </body>
    </html>