<?php
session_start();
$db=new mysqli("localhost","root","4444","swapshare_db");
if($db->connect_error) die("DB Error");

if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['action']) && $_POST['action']=="send_request"){
    header("Content-Type:application/json");

    if(!isset($_SESSION['user_id'])){
        http_response_code(401);
        echo json_encode(["status"=>"error","msg"=>"Please login first"]); exit;
    }

    $item=intval($_POST['item_id']);
    $me=intval($_SESSION['user_id']);

    if($item <= 0){
        http_response_code(400);
        echo json_encode(["status"=>"error","msg"=>"Invalid Item ID"]); exit;
    }

    $q=$db->query("SELECT user_id FROM items WHERE id=$item LIMIT 1");
    if($q->num_rows==0){
        http_response_code(404);
        echo json_encode(["status"=>"error","msg"=>"Item not found"]); exit;
    }

    $owner=$q->fetch_assoc()['user_id'];

    if($owner==$me){
        http_response_code(403);
        echo json_encode(["status"=>"error","msg"=>"You cannot request your own item"]); exit;
    }

    $ck=$db->query("SELECT id FROM swap_requests WHERE item_id=$item AND sender_id=$me AND status='pending'");
    if($ck->num_rows>0){
        http_response_code(409);
        echo json_encode(["status"=>"error","msg"=>"Request already pending"]); exit;
    }

    if($db->query("INSERT INTO swap_requests(item_id,sender_id,receiver_id,status,created_at)
                   VALUES($item,$me,$owner,'pending',NOW())")){
        http_response_code(200);
        echo json_encode(["status"=>"success","msg"=>"Swap request sent successfully!"]);
    } else {
        http_response_code(500);
        echo json_encode(["status"=>"error","msg"=>"Server error, try again later"]);
    }
    exit;
}

$items=[];
$r=$db->query("SELECT items.*,users.username FROM items JOIN users ON items.user_id=users.id ORDER BY items.created_at DESC");
while($row=$r->fetch_assoc()) $items[]=$row;
?>
<!doctype html><html><head>
<meta charset="utf-8">
<title>EasySwap — Browse</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:linear-gradient(135deg,#00DBDE,#FC00FF);padding-top:80px;color:#fff;font-family:Inter;}
.navbar{background:linear-gradient(90deg,#7F00FF,#56CCF2);}

.item-card{background:rgba(255,255,255,.12);border-radius:12px;padding:12px;backdrop-filter:blur(6px);transition:.3s;}
.item-card:hover{transform:translateY(-4px);}

.item-img{width:100%;height:180px;object-fit:cover;border-radius:12px;}

.btn-sw{
    background:linear-gradient(90deg,#56CCF2,#00F5A0);
    border:none;color:#000;font-weight:600;border-radius:10px;
    transition:0.2s;
}
.btn-sw:hover{transform:scale(1.05);}

.toast-container{position:fixed;right:20px;top:100px;z-index:999;width:300px;}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand text-white fw-bold fs-3" href="index.php">⚡ EasySwap</a>
</div>
</nav>

<div class="container" style="max-width:1100px;">
<h2 class="fw-bold mb-3">Explore Items 🔍</h2>

<div class="row g-3" id="grid">
<?php foreach($items as $i): ?>
<div class="col-sm-6 col-md-4">
<div class="item-card">
<img src="<?= $i['image'] ?>" class="item-img">
<h5 class="mt-2"><?= $i['title'] ?></h5>
<small>By <b><?= $i['username'] ?></b></small>
<p style="font-size:14px;"><?= substr($i['description'],0,50) ?>...</p>
<button class="btn-sw w-100 mt-2 req" data-id="<?= $i['id'] ?>">Request Swap</button>
</div>
</div>
<?php endforeach; ?>
</div>
</div>

<div id="toasts" class="toast-container"></div>

<script>
function toast(msg, ok=true){
 let t=$(`<div class="toast text-bg-${ok?"success":"danger"} show border-0">
            <div class="d-flex">
            <div class="toast-body">${msg}</div>
            <button class="btn-close btn-close-white me-2 m-auto"></button>
            </div>
          </div>`);
 $("#toasts").append(t.hide().fadeIn(300));
 setTimeout(()=> t.fadeOut(300,()=>t.remove()), 3000);
}

function sendReq(id){
 let x=new XMLHttpRequest();
 x.open("POST","browse.php",true);
 x.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
 x.timeout=5000;

 x.onreadystatechange=function(){
    if(x.readyState===4){

        if(x.status===200){
            let r=JSON.parse(x.responseText);
            toast(r.msg,true);
        }
        else if(x.status===400) toast("400: Invalid request",false);
        else if(x.status===401) toast("401: Login required",false);
        else if(x.status===403) toast("403: Forbidden (your own item)",false);
        else if(x.status===404) toast("404: Item not found",false);
        else if(x.status===409) toast("409: Request already pending",false);
        else if(x.status===500) toast("500: Server error",false);
        else toast("Unexpected Error: "+x.status,false);
    }
 };

 x.onerror=function(){
    toast("Network Error — Check your connection",false);
 };

 x.ontimeout=function(){
    toast("Request Timed Out",false);
 };

 x.send("action=send_request&item_id="+id);
}

document.addEventListener("click",e=>{
 if(e.target.classList.contains("req")){
    sendReq(e.target.dataset.id);
    e.target.disabled=true;
    e.target.textContent="Sending...";
 }
});
</script>

</body>
</html>

