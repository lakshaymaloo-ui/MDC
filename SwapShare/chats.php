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

// USER MUST BE LOGGED IN
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$uid = intval($_SESSION['user_id']);
$selected_user = isset($_GET['user']) ? intval($_GET['user']) : 0;
$error = "";

/* ----------------------------------------------------
   USER SEARCH (ENTER ID TO START CHAT)
-----------------------------------------------------*/
if(isset($_POST['search_user'])){
    $search_id = intval($_POST['search_user']);

    // Check if user exists (not yourself)
    $check = mysqli_query($conn, "SELECT id FROM users WHERE id=$search_id AND id!=$uid");

    if(mysqli_num_rows($check) == 0){
        $error = "User ID not found!";
        $selected_user = 0;
    } else {
        header("Location: chats.php?user=".$search_id);
        exit;
    }
}

/* ----------------------------------------------------
   SEND MESSAGE
-----------------------------------------------------*/
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['message'])){
    $receiver = intval($_POST['receiver_id']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    if(!empty($msg)){
        mysqli_query($conn, "INSERT INTO chats (sender_id,receiver_id,message)
                             VALUES ($uid,$receiver,'$msg')");
    }

    header("Location: chats.php?user=".$receiver);
    exit;
}

/* ----------------------------------------------------
   LOAD CHAT MESSAGES
-----------------------------------------------------*/
$messages = [];

if($selected_user){
    $sql = "
        SELECT * FROM chats
        WHERE (sender_id=$uid AND receiver_id=$selected_user)
        OR (sender_id=$selected_user AND receiver_id=$uid)
        ORDER BY created_at ASC";

    $q = mysqli_query($conn,$sql);

    while($row = mysqli_fetch_assoc($q)){
        $messages[] = $row;
    }
}
?>
<!doctype html>
<html lang="en">

<head>
<meta charset="utf-8">
<title>EasySwap — Chat</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- CHAT PAGE DESIGN -->
<style>
:root{
    --bg1:#0f2027;
    --bg2:#203a43;
    --bg3:#2c5364;
    --bubbleMe:#00F5A0;
    --bubbleThem:#7F00FF;
}

body{
    background: linear-gradient(135deg,var(--bg1),var(--bg3));
    padding-top: 80px;
    height:100vh;
    font-family:"Inter",sans-serif;
    color:white;
    overflow:hidden;
}

/* NAVBAR */
.navbar{
  background: linear-gradient(90deg,#7F00FF,#56CCF2);
  box-shadow:0 5px 25px rgba(0,0,0,.4);
}

/* MAIN CHAT WRAPPER */
.chat-container{
    width:100%;
    height: calc(100vh - 110px);
    display:flex;
    flex-direction:column;
    padding:20px;
}

/* SEARCH USER */
.search-box{
    background: rgba(255,255,255,0.15);
    padding:15px;
    border-radius:15px;
    display:flex;
    gap:10px;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
}
.search-box input{
    flex:1;
    background:transparent;
    border:none;
    outline:none;
    color:white;
    font-size:16px;
}
.search-btn{
    background:linear-gradient(90deg,#7F00FF,#00F5A0);
    border:none;
    padding:10px 18px;
    border-radius:12px;
    font-weight:700;
    color:black;
}

/* CHAT MESSAGES */
.messages-area{
    flex:1;
    overflow-y:auto;
    margin-top:15px;
    padding:12px;
}
.msg{
    max-width:65%;
    padding:10px 15px;
    border-radius:12px;
    margin-bottom:12px;
    font-size:15px;
    line-height:1.3;
    word-wrap:break-word;
}
.msg.me{
    background:var(--bubbleMe);
    color:black;
    margin-left:auto;
    border-bottom-right-radius:2px;
}
.msg.them{
    background:rgba(255,255,255,0.18);
    margin-right:auto;
    border-bottom-left-radius:2px;
}

/* SEND BOX */
.send-box{
    display:flex;
    gap:10px;
    margin-top:10px;
}
.send-box input{
    flex:1;
    background:rgba(255,255,255,0.15);
    border:none;
    padding:12px;
    border-radius:12px;
    color:white;
}
.send-btn{
    background:linear-gradient(90deg,#00F5A0,#7F00FF);
    border:none;
    padding:12px 22px;
    border-radius:12px;
    color:black;
    font-weight:700;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand text-white fw-bold fs-3" href="index.php">⚡ EasySwap</a>
    </div>
</nav>

<!-- GAP BELOW NAV -->
<div style="height:20px;"></div>

<!-- MAIN CHAT AREA -->
<div class="chat-container">

    <!-- ENTER USER ID BOX -->
    <form class="search-box" method="POST">
        <input type="number" name="search_user" placeholder="Enter User ID to chat..." required>
        <button class="search-btn">Chat</button>
    </form>

    <?php if($error): ?>
        <div class="alert alert-danger mt-2"><?= $error ?></div>
    <?php endif; ?>

    <!-- CHAT WINDOW -->
    <?php if($selected_user): ?>
        <div class="messages-area" id="scrollBox">
            <?php foreach($messages as $m): ?>

                <?php if($m['sender_id'] == $uid): ?>
                    <div class="msg me"><?= htmlspecialchars($m['message']) ?></div>
                <?php else: ?>
                    <div class="msg them"><?= htmlspecialchars($m['message']) ?></div>
                <?php endif; ?>

            <?php endforeach; ?>
        </div>

        <!-- SEND MESSAGE BAR -->
        <form method="POST" class="send-box">
            <input type="hidden" name="receiver_id" value="<?= $selected_user ?>">
            <input type="text" name="message" placeholder="Type your message..." required>
            <button class="send-btn">Send</button>
        </form>
    <?php endif; ?>

</div>

<script>
// Auto-scroll to bottom
let box = document.getElementById("scrollBox");
if(box){
    box.scrollTop = box.scrollHeight;
}
</script>

</body>
</html>
