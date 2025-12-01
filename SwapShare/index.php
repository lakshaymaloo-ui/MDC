<?php
session_start();
$db_host='localhost';
$db_user='root';
$db_pass='4444';
$db_name='swapshare_db';

$conn = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
if(!$conn){ die("DB Connection Failed: ".mysqli_connect_error()); }

// Fetch recent 6 items
$items = [];
$q = mysqli_query($conn, "SELECT items.*, users.username 
                          FROM items 
                          JOIN users ON items.user_id = users.id
                          ORDER BY items.created_at DESC 
                          LIMIT 6");
if($q){
    while($row = mysqli_fetch_assoc($q)){
        $items[] = $row;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>EasySwap — Home</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- STYLE -->
<style>
:root{
    --v1:#7F00FF;
    --v2:#56CCF2;
    --mint:#00F5A0;
}
body{
    background: linear-gradient(135deg,var(--v1),var(--v2));
    font-family: 'Inter', sans-serif;
    color: #f5f5f5;
    padding-top: 80px;
}
.navbar{
    background: linear-gradient(90deg,var(--v1),var(--v2));
    backdrop-filter: blur(10px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}
.hero{
    background: rgba(255,255,255,0.05);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}
.btn-neon{
    background: linear-gradient(90deg,var(--v2),var(--mint));
    border: none;
    padding: 12px 20px;
    font-weight: 700;
    color: #000;
    border-radius: 12px;
    transition: .2s;
}
.btn-neon:hover{
    transform: scale(1.05);
}
.card-glass{
    background: rgba(255,255,255,0.08);
    padding: 12px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.item-img{
    height: 160px;
    width: 100%;
    object-fit: cover;
    border-radius: 10px;
}
.footer{
    margin-top: 30px;
    text-align: center;
    color: rgba(255,255,255,0.8);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand text-white fw-bold fs-3" href="index.php">⚡ EasySwap</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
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


<!-- CONTENT -->
<div class="container" style="max-width:1100px;">
  
  <!-- HERO -->
  <div class="hero mt-3">
    <div class="row align-items-center">
      
      <div class="col-md-7">
        <h1 class="display-5 fw-bold">Swap Smart. Save Money. Share Happiness.</h1>
        <p class="lead">EasySwap connects you with students looking to exchange useful items — books, gadgets, accessories & more.</p>

        <a href="browse.php" class="btn-neon me-2">Browse Items</a>
        <a href="add_item.php" class="btn btn-outline-light">List an Item</a>
      </div>

      <div class="col-md-5 text-end">
        <img src="https://images.unsplash.com/photo-1545235617-1f6a39ffb1b2?q=80&w=400" 
             style="max-width:260px;border-radius:15px;box-shadow:0 15px 40px rgba(0,0,0,0.4)">
      </div>

    </div>
  </div>

  <!-- FEATURED ITEMS -->
  <h3 class="mt-4 fw-bold">Featured Items</h3>
  <div class="row g-3 mt-1">

    <?php if(empty($items)): ?>
      <div class="col-12"><div class="card-glass">No items yet. Add something!</div></div>
    
    <?php else: foreach($items as $i): ?>
      
      <div class="col-sm-6 col-md-4">
        <div class="card-glass">
          
          <img class="item-img" 
               src="<?= $i['image'] ?: 'https://images.unsplash.com/photo-1526312426976-3d0bd0e0d2e7?q=80' ?>" >

          <h5 class="mt-2"><?= htmlspecialchars($i['title']) ?></h5>

          <small>By <?= htmlspecialchars($i['username']) ?></small><br>
          <small class="text-white-50"><?= htmlspecialchars($i['category']) ?></small>

        </div>
      </div>

    <?php endforeach; endif; ?>

  </div>

  <div class="footer">© 2025 EasySwap • Built with ❤️ by Lakshay</div>

</div>


<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
