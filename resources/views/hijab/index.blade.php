<h1>Data Hijab</h1>

<a href="/hijab/create">Tambah</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    @foreach($hijabs as $h)
    <tr>
        <td>{{ $h->nama }}</td>
        <td>{{ $h->harga }}</td>
        <td>{{ $h->stok }}</td>
        <td>{{ $h->deskripsi }}</td>
        <td>
            <a href="/hijab/{{ $h->id }}/edit">Edit</a>

            <form action="/hijab/{{ $h->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>