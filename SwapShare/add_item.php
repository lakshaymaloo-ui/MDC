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

// Only logged-in users can add items
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$msg="";

// SUBMIT FORM
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user_id = intval($_SESSION['user_id']);

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $condition_text = mysqli_real_escape_string($conn, $_POST['condition_text']);
    $swap_preference = mysqli_real_escape_string($conn, $_POST['swap_preference']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

    $sql = "INSERT INTO items (user_id,title,category,description,condition_text,swap_preference,image)
            VALUES ($user_id,'$title','$category','$description','$condition_text','$swap_preference','$image_url')";

    if(mysqli_query($conn,$sql)){
        $msg = "Item listed successfully! Go to Browse to view it.";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>EasySwap — Add Item</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- UNIQUE DESIGN FOR ADD ITEM PAGE -->
<style>
:root{
  --bg1:#56CCF2;
  --bg2:#00F5A0;
  --dark:#0f1a1a;
  --glass:rgba(255,255,255,0.15);
}

body{
    background: linear-gradient(135deg,var(--bg1),var(--bg2));
    padding-top: 80px;
    font-family: 'Inter', sans-serif;
    color:white;
}

/* Navbar */
.navbar{
    background: linear-gradient(90deg,#7F00FF,#56CCF2);
    backdrop-filter: blur(8px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.3);
}

/* Card */
.form-card{
    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(10px);
    border-radius: 18px;
    padding: 25px;
    width: 90%;
    max-width: 650px;
    margin: auto;
    box-shadow: 0 25px 60px rgba(0,0,0,0.25);
    animation: fadeIn .5s ease;
}
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* Input */
input, textarea, select{
    background: rgba(255,255,255,0.15);
    border: none !important;
    color: white;
    border-radius: 10px !important;
}
input::placeholder, textarea::placeholder{
    color: rgba(255,255,255,0.7);
}

/* Neon Button */
.btn-add{
    background: linear-gradient(90deg,#7F00FF,#00F5A0);
    color: black;
    font-weight: 700;
    border-radius: 12px;
    border: none;
    padding: 12px;
    transition: 0.2s;
}
.btn-add:hover{
    transform: scale(1.05);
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
        <li class="nav-item"><a class="nav-link active text-warning fw-bold" href="add_item.php">Add Item</a></li>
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

<div class="container">

  <h2 class="fw-bold mb-3 text-center">List an Item 📦</h2>

  <?php if($msg): ?>
    <div class="alert alert-success text-dark text-center fw-bold">
        <?= $msg ?>
    </div>
  <?php endif; ?>

  <div class="form-card">

    <form method="POST">

      <div class="mb-3">
        <label class="form-label">Item Name</label>
        <input type="text" name="title" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" placeholder="Books / Gadgets / Accessories">
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Condition</label>
        <select name="condition_text" class="form-control">
          <option>New</option>
          <option>Like New</option>
          <option>Good</option>
          <option>Used</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Swap Preference</label>
        <input type="text" name="swap_preference" class="form-control" placeholder="What will you accept in exchange?">
      </div>

      <div class="mb-3">
        <label class="form-label">Image URL</label>
        <input type="text" name="image_url" class="form-control" placeholder="Paste an image link">
      </div>

      <button class="btn-add w-100">List Item</button>

    </form>

  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

