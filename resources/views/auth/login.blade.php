<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ITBB Smart Learning AI</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

<style>

    /* CHARACTER SECTION */
.character-wrapper{
    display:flex;
    justify-content:center;
    align-items:flex-end;
    gap:40px;
    margin-top:40px;
    width:100%;
}

.character{
    width:230px;
    height:420px;
    object-fit:contain;
    display:block;

    transition:0.3s ease;
}

.character:hover{
    transform:translateY(-10px);
}


/* Optional sedikit beda ukuran */
.boy{
    height:300px;
}

.girl{
    height:270px;
}

/* Responsive */
@media(max-width:1100px){
    .character-wrapper{
        flex-direction:row;
        justify-content:center;
    }

    .character{
        height:220px;
    }

    .boy{
        height:240px;
    }

    .girl{
        height:210px;
    }
}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
width:100%;
min-height:100vh;
background:#edf2ff;
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

/* CONTAINER */
.container{
width:100%;
max-width:1200px;
min-height:700px;
background:white;
border-radius:35px;
overflow:hidden;
display:flex;
box-shadow:0 20px 60px rgba(0,0,0,0.08);
}

/* LEFT SIDE */
.left{
width:50%;
background:linear-gradient(180deg,#1325a8,#4f46e5);
padding:60px;
display:flex;
flex-direction:column;
justify-content:space-between;
color:white;
position:relative;
}

/* LOGO */
.logo{
display:flex;
align-items:center;
gap:15px;
}

.logo-icon{
width:65px;
height:65px;
border-radius:18px;
background:rgba(255,255,255,0.15);
display:flex;
justify-content:center;
align-items:center;
font-size:28px;
}

.logo h2{
font-size:30px;
font-weight:700;
}

.logo p{
font-size:16px;
opacity:0.9;
}

/* TITLE */
.title{
font-size:48px;
font-weight:800;
line-height:1.2;
margin-top:50px;
}

.title span{
color:#67e8f9;
}

.desc{
font-size:20px;
margin-top:20px;
opacity:0.9;
}

/* CENTER IMAGE */
.center{
text-align:center;
margin-top:40px;
}

.girl-image{
width:230px;
max-width:100%;
filter:drop-shadow(0 15px 30px rgba(0,0,0,0.25));
}

/* BOTTOM BOX */
.bottom-box{
background:rgba(255,255,255,0.15);
padding:25px;
border-radius:25px;
display:flex;
gap:18px;
align-items:flex-start;
margin-top:40px;
}

.bottom-icon{
width:60px;
height:60px;
border-radius:50%;
background:rgba(255,255,255,0.25);
display:flex;
justify-content:center;
align-items:center;
font-size:26px;
}

.bottom-box h3{
font-size:24px;
margin-bottom:8px;
}

.bottom-box p{
font-size:16px;
line-height:1.6;
}

/* RIGHT SIDE */
.right{
width:50%;
padding:60px 80px;
display:flex;
align-items:center;
justify-content:center;
}

.form-box{
width:100%;
max-width:400px;
}

/* WELCOME */
.welcome{
font-size:36px;
font-weight:800;
color:#1e293b;
display:flex;
align-items:center;
gap:10px;
}

.sub{
font-size:18px;
color:#64748b;
margin:15px 0 35px 0;
}

/* FORM */
.label{
display:block;
margin-bottom:8px;
font-size:16px;
font-weight:600;
}

.input{
width:100%;
height:60px;
border:2px solid #e2e8f0;
border-radius:18px;
padding:0 20px;
font-size:16px;
margin-bottom:20px;
outline:none;
transition:0.3s;
}

.input:focus{
border-color:#4f46e5;
}

/* BUTTON */
.button{
width:100%;
height:60px;
border:none;
border-radius:18px;
background:linear-gradient(90deg,#2f80ff,#8b5cf6);
color:white;
font-size:18px;
font-weight:700;
cursor:pointer;
margin-top:10px;
transition:0.3s;
}

.button:hover{
opacity:0.9;
}

/* DIVIDER */
.divider{
display:flex;
align-items:center;
margin:25px 0;
color:#94a3b8;
font-size:14px;
}

.divider::before,
.divider::after{
content:"";
flex:1;
height:1px;
background:#e2e8f0;
}

.divider span{
margin:0 10px;
}

/* SOCIAL BUTTON */
.social-btn{
width:100%;
height:55px;
border:none;
border-radius:16px;
background:#f8fafc;
font-size:15px;
font-weight:600;
cursor:pointer;
margin-bottom:15px;
display:flex;
justify-content:center;
align-items:center;
gap:12px;
transition:0.3s;
}

.social-btn:hover{
background:#eef2ff;
}

.social-btn img{
width:20px;
height:20px;
}

/* REGISTER LINK */
.register-link{
text-align:center;
font-size:15px;
color:#64748b;
margin-top:10px;
}

.register-link a{
color:#2563eb;
font-weight:600;
text-decoration:none;
}

/* RESPONSIVE */
@media(max-width:1100px){
.left{
display:none;
}
.right{
width:100%;
padding:40px;
}
}

</style>
</head>

<body>

<div class="container">

<!-- LEFT -->
<div class="left">

<div>
<div class="logo">
<div class="logo-icon">📘</div>
<div>
<h2>ITBB</h2>
<p>Smart Learning AI</p>
</div>
</div>

<div class="title">
Belajar Lebih Cerdas Bersama <span>AI</span>
</div>

<div class="desc">
Asisten belajar pintar modern untuk sekolah dan kampus.
</div>

<div class="character-wrapper">

    <img 
        src="/images/boy.png"
        alt="Boy"
        class="character"
    >

    <img 
        src="/images/girl.png"
        alt="Girl"
        class="character"
    >

</div>
</div>

<div class="bottom-box">
<div class="bottom-icon">🎓</div>
<div>
<h3>Tingkatkan Potensimu</h3>
<p>Belajar modern dengan AI multi bahasa dan voice assistant.</p>
</div>
</div>

</div>

<!-- RIGHT -->
<div class="right">
<div class="form-box">

<div class="welcome">
Selamat Datang 👋
</div>

<div class="sub">
Masuk untuk melanjutkan pembelajaran
</div>

<form method="POST" action="{{ route('login') }}">
@csrf

<label class="label">Email</label>
<input type="email" name="email" class="input" placeholder="Masukkan email" required>

<label class="label">Password</label>
<input type="password" name="password" class="input" placeholder="Masukkan password" required>

<button type="submit" class="button">Masuk</button>

<div class="divider"><span>atau</span></div>

<button type="button" class="social-btn">
<img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg">
Masuk dengan Google
</button>

<button type="button" class="social-btn">
<img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg">
Masuk dengan Microsoft
</button>

<div class="register-link">
Belum punya akun?
<a href="{{ route('register') }}">Daftar sekarang</a>
</div>

</form>

</div>
</div>

</div>

</body>
</html>