<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mie Ayam FS</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Poppins', sans-serif;
}

body{
    background:#0f172a;
    color:white;
}

/* HEADER */
header{
    display:flex;
    align-items:center;
    padding:15px 40px;
    background:#020617;
    gap:15px;
}

header img{
    width:50px;
    height:50px;
    border-radius:50%;
    object-fit:cover;
}

header h1{
    color:#facc15;
    font-size:24px;
}

/* HERO */
.hero{
    height:70vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    background:url('https://images.unsplash.com/photo-1604908176997-125f25cc6f3d') center/cover;
}

.hero h2{
    font-size:45px;
    background:rgba(0,0,0,0.6);
    padding:20px 30px;
    border-radius:10px;
}

/* SECTION */
.section{
    padding:60px 50px;
}

/* MENU */
.menu-container{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
    gap:20px;
}

.card{
    background:#1e293b;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.card h3{
    padding:10px;
}

.card p{
    padding:0 10px 10px;
    color:#94a3b8;
}

/* BUTTON */
button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#facc15;
    font-weight:bold;
}

button:hover{
    background:#eab308;
}

/* FOOTER */
footer{
    text-align:center;
    padding:20px;
    background:#020617;
}
</style>
</head>

<body>

<header>
    <!-- GANTI DENGAN LOGO KAMU -->
    <img src="/images/Mie_ayam.jpeg" alt="Logo">
    <h1>Mie Ayam FS</h1>
</header>

<section class="hero">
    <h2>Nikmati Mie Ayam & Bakso Terbaik 🍜</h2>
</section>

<section class="section">
    <h2 style="text-align:center;margin-bottom:30px;">Menu Kami</h2>

<div style="text-align:center; margin-bottom:30px;">
    <button onclick="filterMenu('all')">All</button>
    <button onclick="filterMenu('Mie')">Mie</button>
    <button onclick="filterMenu('Minuman')">Minuman</button>
</div>

<div class="menu-container">

    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" data-kategori="<?php echo e($m->kategori); ?>">

        <?php if($m->gambar): ?>
            <img src="<?php echo e(asset('images/'.$m->gambar)); ?>">
        <?php endif; ?>

        <h3><?php echo e($m->nama); ?></h3>
        <p>Rp <?php echo e(number_format($m->harga)); ?></p>

    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>

<div style="text-align:center; margin-top:40px;">
    <a href="https://wa.me/6281273396237" target="_blank" 
       style="background:#25D366; color:white; padding:15px 25px; border-radius:10px; text-decoration:none; font-weight:bold;">
        📱 Order via WhatsApp
    </a>
</div>

</section>

<footer>
    <p>© 2026 Mie Ayam FS</p>
</footer>

<script>
function filterMenu(kategori){
    let cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        if(kategori === 'all' || card.dataset.kategori === kategori){
            card.style.display = 'block';
        }else{
            card.style.display = 'none';
        }
    });
}
</script>

</body>
</html><?php /**PATH C:\Users\ferry\cafe-app\resources\views/home.blade.php ENDPATH**/ ?>