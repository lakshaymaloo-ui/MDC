<?php
session_start();

$db_host='localhost';
$db_user='root';
$db_pass='4444';
$db_name='swapshare_db';

$conn = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
if(!$conn){
    die("DB Connection Failed: ".mysqli_connect_error());
}

// Logout if ?logout=1
if(isset($_GET['logout'])){
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$error = "";

// LOGIN FORM SUBMIT
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id_or_email = mysqli_real_escape_string($conn, $_POST['id_or_email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users 
            WHERE (username='$id_or_email' OR email='$id_or_email')
            AND password='$password' LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) === 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid login. Try again (Ex: lakshay / 4444)";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>EasySwap — Login</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- UNIQUE LOGIN PAGE STYLE -->
<style>
:root{
  --v1:#0f0f1f; 
  --v2:#1f1f35;
  --neon1:#7F00FF;
  --neon2:#00F5A0;
}
body{
    background: radial-gradient(circle at top, var(--neon1), var(--v2));
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family: 'Inter', sans-serif;
    color:white;
}

/* Floating Card */
.login-card{
    width: 380px;
    padding: 28px;
    padding-top: 35px;
    border-radius: 18px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    animation: fadeIn .6s ease;
}
@keyframes fadeIn{
    from{opacity:0; transform: translateY(20px);}
    to{opacity:1; transform: translateY(0);}
}

/* Inputs */
input{
    background: rgba(255,255,255,0.15);
    border:none;
    color:white;
    border-radius: 10px;
    padding:12px;
    outline:none;
}
input::placeholder{color: rgba(255,255,255,0.7);}

/* Neon Button */
.btn-neon{
    background: linear-gradient(90deg,var(--neon1),var(--neon2));
    border:none;
    padding:12px;
    color:black;
    font-weight:700;
    border-radius:12px;
    transition: 0.2s;
}
.btn-neon:hover{
    transform:scale(1.05);
}

/* Navbar */
.navbar{
    background: linear-gradient(90deg,#7F00FF,#56CCF2);
    backdrop-filter: blur(10px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.4);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand text-white fw-bold fs-3" href="index.php">⚡ EasySwap</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="browse.php">Browse</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="add_item.php">Add Item</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="swap_requests.php">Requests</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="my_requests.php">My Requests</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="chats.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="profile.php">Profile</a></li>
        <li class="nav-item">
            <a class="nav-link text-warning fw-bold" href="login.php?logout=1">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- SPACE UNDER NAV -->
<div style="height:80px;"></div>

<!-- LOGIN CARD -->
<div class="login-card text-center">

    <h2 class="fw-bold mb-3">Welcome Back 👋</h2>
    <p style="opacity:.8;">Login to continue swapping</p>

    <?php if($error): ?>
      <div class="alert alert-danger py-1"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

      <input type="text" name="id_or_email" class="form-control mb-3"
             placeholder="Username or Email" required>

      <input type="password" name="password" class="form-control mb-3"
             placeholder="Password (e.g., 4444)" required>

      <button class="btn-neon w-100">Login</button>

    </form>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
