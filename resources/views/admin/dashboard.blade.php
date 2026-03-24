<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Mie Ayam FS</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#0f172a;
    color:white;
}

/* HEADER */
header{
    background:#020617;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo img{
    width:45px;
    height:45px;
    border-radius:50%;
    border:2px solid #facc15;
}

.logo h1{
    color:#facc15;
    font-size:20px;
}

/* CONTAINER */
.container{
    padding:30px;
}

/* FORM */
form{
    background:#1e293b;
    padding:20px;
    border-radius:10px;
    margin-bottom:30px;
}

form h2{
    margin-bottom:15px;
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border:none;
    border-radius:6px;
}

button{
    background:#facc15;
    border:none;
    padding:12px;
    width:100%;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#eab308;
}

/* MENU GRID */
.menu{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:160px;
    object-fit:cover;
}

.card-content{
    padding:15px;
}

.card h3{
    margin-bottom:5px;
}

.price{
    color:#94a3b8;
    margin-bottom:5px;
}

.kategori{
    color:#facc15;
    font-size:13px;
    margin-bottom:10px;
}

/* ACTION */
.action a{
    text-decoration:none;
    padding:6px 10px;
    border-radius:5px;
    font-size:13px;
}

.edit{
    background:#3b82f6;
    color:white;
}

.delete{
    background:#ef4444;
    color:white;
}
</style>

</head>

<body>

<header>
    <div class="logo">
        <img src="{{ asset('images/Mie_ayam.jpeg') }}">
        <h1>Admin Mie Ayam FS</h1>
    </div>

    <a href="/logout" style="color:white;">Logout</a>
</header>

<div class="container">

<form action="/tambah" method="POST" enctype="multipart/form-data">
    @csrf

    <h2>Tambah Menu</h2>

    <input type="text" name="nama" placeholder="Nama Menu" required>

    <select name="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Mie">Mie</option>
        <option value="Minuman">Minuman</option>
    </select>

    <input type="number" name="harga" placeholder="Harga" required>

    <input type="file" name="gambar">

    <button type="submit">Tambah Menu</button>
</form>

<h2 style="margin-bottom:20px;">Daftar Menu</h2>

<div class="menu">
@foreach($menu as $m)
    <div class="card">

        @if($m->gambar)
            <img src="{{ asset('images/'.$m->gambar) }}">
        @endif

        <div class="card-content">
            <h3>{{ $m->nama }}</h3>
            <p class="price">Rp {{ number_format($m->harga) }}</p>
            <p class="kategori">{{ $m->kategori }}</p>

            <div class="action">
                <a href="/edit/{{ $m->id }}" class="edit">Edit</a>
                <a href="/delete/{{ $m->id }}" class="delete" onclick="return confirm('Hapus menu ini?')">Delete</a>
            </div>
        </div>

    </div>
@endforeach
</div>

</div>

</body>
</html>