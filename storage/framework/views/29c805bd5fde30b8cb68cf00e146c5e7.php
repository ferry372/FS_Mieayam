<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin Mie Ayam FS</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg, #0f172a, #020617);
    overflow:hidden;
}

/* ANIMASI MASUK */
.login-box{
    background:#1e293b;
    padding:40px;
    border-radius:15px;
    width:350px;
    text-align:center;
    box-shadow:0 20px 50px rgba(0,0,0,0.5);

    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* LOGO */
.logo img{
    width:70px;
    height:70px;
    border-radius:50%;
    border:2px solid #facc15;
    margin-bottom:10px;
    animation:glow 2s infinite alternate;
}

@keyframes glow{
    from{
        box-shadow:0 0 5px #facc15;
    }
    to{
        box-shadow:0 0 20px #facc15;
    }
}

.logo h2{
    color:#facc15;
    margin-bottom:20px;
}

/* INPUT */
.input-group{
    position:relative;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

/* FOCUS EFFECT */
input:focus{
    box-shadow:0 0 10px #facc15;
}

/* SHOW PASSWORD */
.toggle-password{
    position:absolute;
    right:10px;
    top:12px;
    cursor:pointer;
    font-size:14px;
    color:#555;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    background:#facc15;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#eab308;
    transform:scale(1.05);
}

/* ERROR */
.error{
    background:#ef4444;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    animation:shake 0.3s;
}

@keyframes shake{
    0%{transform:translateX(-5px);}
    50%{transform:translateX(5px);}
    100%{transform:translateX(0);}
}

/* FOOTER */
.footer{
    margin-top:15px;
    font-size:12px;
    color:#94a3b8;
}
</style>
</head>

<body>

<div class="login-box">

    <div class="logo">
        <img src="<?php echo e(asset('images/Mie_ayam.jpeg')); ?>">
        <h2>Admin Mie Ayam FS</h2>
    </div>

    <?php if(session('error')): ?>
        <div class="error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <form action="/login" method="POST">
        <?php echo csrf_field(); ?>

        <input type="text" name="username" placeholder="Username" required>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="footer">
        © 2026 Mie Ayam FS
    </div>

</div>

<script>
function togglePassword(){
    let pass = document.getElementById("password");

    if(pass.type === "password"){
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html><?php /**PATH C:\Users\ferry\cafe-app\resources\views/login.blade.php ENDPATH**/ ?>