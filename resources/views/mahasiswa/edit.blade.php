@extends('layout.template')
@section('content')
    <h3>Edit Mahasiswa</h3>
    <a href="{{ route('mahasiswa.index') }}"><< Kembali</a>
    <br><br>
    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>NIM:</label><br>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}">
    <br>
    @error('nim') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>
    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}">
    <br>
    @error('nama') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>

    <label>Jurusan:</label><br>
    <select name="jurusan">
    <option value="SIKC" {{ $mahasiswa->jurusan == 'SIKC' ? 'selected' : '' }}>SIKC</option>
    <option value="TI" {{ $mahasiswa->jurusan == 'TI' ? 'selected' : '' }}>TI</option>
    <option value="TK" {{ $mahasiswa->jurusan == 'TK' ? 'selected' : '' }}>TK</option>
    </select>
    <br>
    @error('jurusan') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>
    <label>Alamat:</label><br>
    <textarea name="alamat" rows="4">{{ $mahasiswa->alamat }}</textarea>
    <br>
    @error('alamat') <small style="color:red">{{ $message }}</small><br> @enderror
    <br>
    <button type="submit">UPDATE DATA</button>
    </form>
@endsection