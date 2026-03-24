<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Menu</title>

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#0f172a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:#1e293b;
    padding:30px;
    border-radius:15px;
    width:350px;
}

h1{
    text-align:center;
    margin-bottom:20px;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#facc15;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#eab308;
}

img{
    width:100px;
    margin-bottom:10px;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="container">
    <h1>Edit Menu</h1>

    <form action="/update/{{ $menu->id }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Nama -->
        <label>Nama Menu</label>
        <input type="text" name="nama" value="{{ $menu->nama }}" required>

        <!-- Harga -->
        <label>Harga</label>
        <input type="number" name="harga" value="{{ $menu->harga }}" required>

        <!-- Kategori -->
        <label>Kategori</label>
        <select name="kategori">
            <option value="Mie" {{ $menu->kategori == 'Mie' ? 'selected' : '' }}>Mie</option>
            <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
        </select>

        <!-- Gambar lama -->
        @if($menu->gambar)
            <p>Gambar Saat Ini:</p>
            <img src="{{ asset('images/'.$menu->gambar) }}">
        @endif

        <!-- Upload gambar baru -->
        <label>Ganti Gambar</label>
        <input type="file" name="gambar">

        <button type="submit">Update Menu</button>
    </form>
</div>

</body>
</html>