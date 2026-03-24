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

    <form action="/update/<?php echo e($menu->id); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <!-- Nama -->
        <label>Nama Menu</label>
        <input type="text" name="nama" value="<?php echo e($menu->nama); ?>" required>

        <!-- Harga -->
        <label>Harga</label>
        <input type="number" name="harga" value="<?php echo e($menu->harga); ?>" required>

        <!-- Kategori -->
        <label>Kategori</label>
        <select name="kategori">
            <option value="Mie" <?php echo e($menu->kategori == 'Mie' ? 'selected' : ''); ?>>Mie</option>
            <option value="Minuman" <?php echo e($menu->kategori == 'Minuman' ? 'selected' : ''); ?>>Minuman</option>
        </select>

        <!-- Gambar lama -->
        <?php if($menu->gambar): ?>
            <p>Gambar Saat Ini:</p>
            <img src="<?php echo e(asset('images/'.$menu->gambar)); ?>">
        <?php endif; ?>

        <!-- Upload gambar baru -->
        <label>Ganti Gambar</label>
        <input type="file" name="gambar">

        <button type="submit">Update Menu</button>
    </form>
</div>

</body>
</html><?php /**PATH C:\Users\ferry\cafe-app\resources\views/admin/edit.blade.php ENDPATH**/ ?>