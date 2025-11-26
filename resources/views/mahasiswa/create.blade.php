@extends('layout.template')
@section('content')
    <h3>Tambah Mahasiswa</h3>
    <a href="{{ route('mahasiswa.index') }}"><< Kembali</a>
    <br><br>
    <form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <label>NIM:</label><br>
    <input type="text" name="nim">
    <br>
    @error('nim') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>
    <label>Nama:</label><br>
    <input type="text" name="nama">
    <br>
    @error('nama') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>

    <label>Jurusan:</label><br>
    <select name="jurusan">
    <option value="">-- Pilih Jurusan --</option>
    <option value="SIKC">SIKC</option>
    <option value="TI">TI</option>
    <option value="TKr">TK</option>
    </select>
    <br>
    @error('jurusan') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>
    <label>Alamat:</label><br>
    <textarea name="alamat" rows="4"></textarea>
    <br>
    @error('alamat') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>
    <button type="submit">SIMPAN DATA</button>
</form>
@endsection