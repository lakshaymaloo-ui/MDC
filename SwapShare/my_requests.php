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

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = intval($_SESSION['user_id']);

// FETCH REQUESTS SENT BY CURRENT USER
$requests = [];

$sql = "SELECT sr.*, i.title, u.username AS receiver_name
        FROM swap_requests sr
        JOIN items i ON sr.item_id = i.id
        JOIN users u ON sr.receiver_id = u.id
        WHERE sr.sender_id = $uid
        ORDER BY sr.created_at DESC";

$res = mysqli_query($conn, $sql);

if($res){
    while($row = mysqli_fetch_assoc($res)){
        $requests[] = $row;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>EasySwap — My Requests</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- UNIQUE STYLE FOR THIS PAGE -->
<style>
:root{
  --c1:#09203f;
  --c2:#537895;
}
body{
  background: linear-gradient(135deg,var(--c1),var(--c2));
  padding-top: 80px;
  color:white;
  font-family:"Inter",sans-serif;
}

/* NAVBAR */
.navbar{
  background: linear-gradient(90deg,#7F00FF,#56CCF2);
  backdrop-filter: blur(8px);
  box-shadow:0 5px 25px rgba(0,0,0,0.3);
}

/* Request Row Card */
.req-row{
  background: rgba(255,255,255,0.13);
  backdrop-filter: blur(10px);
  border-radius: 16px;
  padding: 18px;
  margin-bottom: 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow:0 10px 45px rgba(0,0,0,0.25);
  transition:0.15s;
}
.req-row:hover{
  transform: translateY(-4px);
}

/* Info Section */
.req-info{
  max-width:70%;
}

/* Status Badges */
.badge-status{
  padding: 6px 12px;
  font-size: 14px;
  border-radius: 999px;
  font-weight:600;
}
.badge-pending{ background: #ffc107; color:black; }
.badge-accepted{ background: #00F5A0; color:black; }
.badge-declined{ background: #ff4f4f; color:white; }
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

        <li class="nav-item">
            <a class="nav-link active text-warning fw-bold" href="my_requests.php">My Requests</a>
        </li>

        <li class="nav-item"><a class="nav-link text-white" href="chats.php">Chat</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="profile.php">Profile</a></li>

        <li class="nav-item">
            <a class="nav-link text-warning fw-bold" href="login.php?logout=1">Logout</a>
        </li>

      </ul>
    </div>

  </div>
</nav>


<div class="container" style="max-width:900px;">

  <h2 class="fw-bold mb-3 text-center">Your Swap Requests 📨</h2>

  <?php if(empty($requests)): ?>
      <div class="alert alert-light text-dark text-center fw-bold">
          You haven't sent any swap requests yet.
      </div>
  <?php endif; ?>

  <?php foreach($requests as $r): ?>

    <div class="req-row">

      <div class="req-info">
         <h5 class="fw-bold mb-1"><?= htmlspecialchars($r['title']) ?></h5>
         <p class="mb-1">
            Sent to: <b><?= htmlspecialchars($r['receiver_name']) ?></b>
         </p>
      </div>

      <div>
         <!-- Status -->
         <?php if($r['status']=='pending'): ?>
             <span class="badge-status badge-pending">Pending</span>
         <?php elseif($r['status']=='accepted'): ?>
             <span class="badge-status badge-accepted">Accepted</span>
         <?php else: ?>
             <span class="badge-status badge-declined">Declined</span>
         <?php endif; ?>
      </div>

    </div>

  <?php endforeach; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
