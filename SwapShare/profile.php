<?php
session_start();

// DB CONNECTION
$db_host='localhost';
$db_user='root';
$db_pass='4444';
$db_name='swapshare_db';

$conn = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
if(!$conn){
    die("DB Connection Failed: ".mysqli_connect_error());
}

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = intval($_SESSION['user_id']);

// FETCH USER DETAILS
$user = [];
$q = mysqli_query($conn, "SELECT * FROM users WHERE id=$uid LIMIT 1");
if($q){
    $user = mysqli_fetch_assoc($q);
}

// FETCH ITEMS LISTED BY USER
$items = [];
$iQ = mysqli_query($conn, "SELECT * FROM items WHERE user_id=$uid ORDER BY created_at DESC");
if($iQ){
    while($row = mysqli_fetch_assoc($iQ)){
        $items[] = $row;
    }
}

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>EasySwap — Profile</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- UNIQUE PROFILE PAGE STYLE -->
<style>
:root{
  --p1:#004e92;
  --p2:#000428;
  --cardBg: rgba(255,255,255,0.12);
}

body{
  background: linear-gradient(135deg,var(--p1),var(--p2));
  padding-top: 80px;
  font-family: "Inter", sans-serif;
  color:white;
}

/* NAVBAR */
.navbar{
  background: linear-gradient(90deg,#7F00FF,#56CCF2);
  backdrop-filter: blur(10px);
  box-shadow: 0 5px 25px rgba(0,0,0,.4);
}

/* HEADER BANNER */
.profile-header{
  height: 170px;
  background: linear-gradient(135deg, #7F00FF, #00F5A0);
  border-radius: 20px;
  position: relative;
  box-shadow: 0 15px 45px rgba(0,0,0,0.35);
}

/* AVATAR */
.avatar{
  width: 120px;
  height: 120px;
  border-radius: 50%;
  border: 5px solid white;
  position: absolute;
  bottom: -55px;
  left: 40px;
  object-fit: cover;
  background:white;
}

/* PROFILE INFO CARD */
.info-card{
  margin-top: 80px;
  background: var(--cardBg);
  backdrop-filter: blur(12px);
  border-radius: 18px;
  padding: 25px;
  box-shadow: 0 15px 50px rgba(0,0,0,0.3);
}

/* ITEM CARDS */
.item-card{
  background: var(--cardBg);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 15px;
  box-shadow: 0 10px 35px rgba(0,0,0,0.35);
  transition: .2s;
}
.item-card:hover{
  transform: translateY(-5px);
}
.item-img{
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 12px;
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

        <li class="nav-item">
            <a class="nav-link active text-warning fw-bold" href="profile.php">Profile</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="login.php?logout=1">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>


<div class="container" style="max-width:900px;">

  <!-- HEADER -->
  <div class="profile-header mb-5">
    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=User<?= $uid ?>" class="avatar">
  </div>

  <!-- INFO BOX -->
  <div class="info-card">
    <h3 class="fw-bold"><?= htmlspecialchars($user['username']) ?></h3>
    <p class="mb-1"><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
    <p class="mb-1"><b>Contact:</b> <?= htmlspecialchars($user['contact']) ?></p>
    <p><b>Member since:</b> <?= date("d M Y", strtotime($user['created_at'])) ?></p>
  </div>

  <h3 class="fw-bold mt-4 mb-2">Your Items 📦</h3>

  <div class="row g-3">

    <?php if(empty($items)): ?>
      <div class="alert alert-light text-dark fw-bold">
        You have not listed any items yet.
      </div>
    <?php endif; ?>

    <?php foreach($items as $it): ?>
      <div class="col-sm-6">
        <div class="item-card">

          <img src="<?= $it['image'] ?: 'https://images.unsplash.com/photo-1526312426976-3d0bd0e0d2e7?q=80' ?>" 
               class="item-img">

          <h5 class="mt-2 fw-bold"><?= htmlspecialchars($it['title']) ?></h5>
          <small><?= htmlspecialchars($it['category']) ?></small>
          <p class="mt-1"><?= substr(htmlspecialchars($it['description']), 0, 60) ?>...</p>

        </div>
      </div>
    <?php endforeach; ?>

  </div>

</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
