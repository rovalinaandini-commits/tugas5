@extends('layout.template')
@section('content')
    <h3>Detail Mahasiswa</h3>
    <a href="{{ route('mahasiswa.index') }}"><< Kembali</a>
    <br><br>
    <table border="0" cellpadding="10">
    <tr>
    <td><strong>NIM</strong></td>
    <td>: {{ $mahasiswa->nim }}</td>
    </tr>
    <tr>
    <td><strong>Nama</strong></td>
    <td>: {{ $mahasiswa->nama }}</td>
    </tr>
    <tr>
    <td><strong>Jurusan</strong></td>
    <td>: {{ $mahasiswa->jurusan }}</td>
    </tr>
    <tr>
    <td><strong>Alamat</strong></td>
    <td>: {{ $mahasiswa->alamat }}</td>
    </tr>
    </table>
    <br>
    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}">[ Edit Data Ini ]</a>
@endsection