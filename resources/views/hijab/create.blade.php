<h1>Tambah Hijab</h1>

<form action="/hijab" method="POST">
    @csrf
    Nama: <input type="text" name="nama"><br>
    Harga: <input type="number" name="harga"><br>
    Stok: <input type="number" name="stok"><br>
    Deskripsi: <textarea name="deskripsi"></textarea><br>

    <button type="submit">Simpan</button>
</form>