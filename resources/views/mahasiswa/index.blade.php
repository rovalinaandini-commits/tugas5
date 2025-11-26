@extends('layout.template')

@section('content')
<h3>Daftar Mahasiswa</h3>

<a href="{{ route('mahasiswa.create') }}">[ + Tambah Data Baru ]</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($data as $key => $mhs)
            <tr>
                <td>{{ $data->firstItem() + $key }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->jurusan }}</td>
                <td>
                    <a href="{{ route('mahasiswa.show', $mhs->id) }}">Lihat</a> |
                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}">Edit</a> |

                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" 
                          method="POST" 
                          style="display:inline;" 
                          onsubmit="return confirm('Yakin hapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Data tidak tersedia.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $data->links() }}

@endsection
