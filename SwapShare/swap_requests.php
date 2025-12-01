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
$msg = "";

// ACCEPT / DECLINE REQUEST
if($_SERVER['REQUEST_METHOD']==='POST'){
    $reqId = intval($_POST['req_id']);
    $action = $_POST['action'];

    if($action === 'accept'){
        mysqli_query($conn, "UPDATE swap_requests SET status='accepted' WHERE id=$reqId AND receiver_id=$uid");
        $msg = "Request Accepted!";
    }
    else if($action === 'decline'){
        mysqli_query($conn, "UPDATE swap_requests SET status='declined' WHERE id=$reqId AND receiver_id=$uid");
        $msg = "Request Declined.";
    }
}

// FETCH REQUESTS SENT TO CURRENT USER
$requests = [];

$sql = "SELECT sr.*, i.title, u.username AS sender_name
        FROM swap_requests sr
        JOIN items i ON sr.item_id = i.id
        JOIN users u ON sr.sender_id = u.id
        WHERE sr.receiver_id = $uid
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
<title>EasySwap — Incoming Requests</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- UNIQUE STYLE FOR THIS PAGE -->
<style>
:root{
  --c1:#6a11cb;
  --c2:#2575fc;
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
  backdrop-filter: blur(10px);
  box-shadow:0 5px 25px rgba(0,0,0,0.3);
}

/* TABLE CARD */
.req-card{
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(10px);
  border-radius: 18px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow:0 10px 45px rgba(0,0,0,0.25);
  transition:0.2s;
}
.req-card:hover{
  transform: translateY(-3px);
}

/* BUTTONS */
.btn-accept{
  background:#00F5A0;
  color:black;
  font-weight:700;
  border:none;
  padding:8px 14px;
  border-radius:10px;
}
.btn-decline{
  background:#ff4f4f;
  color:white;
  font-weight:700;
  border:none;
  padding:8px 14px;
  border-radius:10px;
}

.badge-status{
  font-size:14px;
  padding:6px 10px;
  border-radius:12px;
}
.badge-pending{background:#ffc107;color:black;}
.badge-accepted{background:#00F5A0;color:black;}
.badge-declined{background:#ff4f4f;color:white;}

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

        <li class="nav-item">
            <a class="nav-link active text-warning fw-bold" href="swap_requests.php">Requests</a>
        </li>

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


<div class="container" style="max-width:900px;">

  <h2 class="fw-bold mb-3 text-center">Incoming Swap Requests 📥</h2>

  <?php if($msg): ?>
    <div class="alert alert-info text-dark fw-bold text-center"><?= $msg ?></div>
  <?php endif; ?>

  <?php if(empty($requests)): ?>
    <div class="alert alert-light text-dark text-center fw-bold">
      No incoming swap requests yet.
    </div>
  <?php endif; ?>

  <?php foreach($requests as $r): ?>
    <div class="req-card">

      <h5 class="fw-bold"><?= htmlspecialchars($r['title']) ?></h5>
      <p class="mb-1">
        <b>Requested by:</b> <?= htmlspecialchars($r['sender_name']) ?>
      </p>

      <p>
        <b>Status:</b>
        <?php if($r['status']=='pending'): ?>
            <span class="badge-status badge-pending">Pending</span>
        <?php elseif($r['status']=='accepted'): ?>
            <span class="badge-status badge-accepted">Accepted</span>
        <?php else: ?>
            <span class="badge-status badge-declined">Declined</span>
        <?php endif; ?>
      </p>

      <?php if($r['status']=='pending'): ?>
      <form method="POST" class="d-flex gap-2 mt-2">
         <input type="hidden" name="req_id" value="<?= $r['id'] ?>">
         
         <button name="action" value="accept" class="btn-accept">Accept</button>
         <button name="action" value="decline" class="btn-decline">Decline</button>
      </form>
      <?php endif; ?>

    </div>
  <?php endforeach; ?>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
