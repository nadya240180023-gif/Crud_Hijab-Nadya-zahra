<h1>Edit Hijab</h1>

<form action="/hijab/{{ $hijab->id }}" method="POST">
    @csrf
    @method('PUT')

    Nama: <input type="text" name="nama" value="{{ $hijab->nama }}"><br>
    Harga: <input type="number" name="harga" value="{{ $hijab->harga }}"><br>
    Stok: <input type="number" name="stok" value="{{ $hijab->stok }}"><br>
    Deskripsi: <textarea name="deskripsi">{{ $hijab->deskripsi }}</textarea><br>

    <button type="submit">Update</button>
</form>