<?php
session_start();
require_once 'connect_database.php';

$res = $conn->query("SELECT * FROM `6730202441_stock` ORDER BY ID DESC");

if(isset($_GET['add'])){
    $id = intval($_GET['add']);

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]++;
    }else{
        $_SESSION['cart'][$id] = 1;
    }

    header("Location: showproduct.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Product List</title>

<style>
body { 
    font-family: Arial; 
    background:#111; 
    color:#fff; 
    padding:30px; 
}

/* ===== Topbar ===== */
.topbar{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

.cart-icon{
    position:relative;
    font-size:30px;
    text-decoration:none;
    color:#ff0000;
    transition:0.3s;
}

.cart-icon:hover{
    transform:scale(1.2);
}

.cart-count{
    position:absolute;
    top:-8px;
    right:-10px;
    background:red;
    color:white;
    font-size:12px;
    padding:4px 7px;
    border-radius:50%;
}

/* ===== Product Grid ===== */
.grid { 
    display:flex; 
    gap:20px; 
    flex-wrap:wrap; 
}

.card {
    background:#1a1a1a;
    padding:15px;
    width:220px;
    border-radius:12px;
    transition: all 0.3s ease;
    cursor:pointer;
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
}

.card:hover {
    transform: translateY(-12px);
    box-shadow: 0 20px 40px rgba(255,0,0,0.35);
}

.card img {
    width:100%;
    height:150px;
    object-fit:cover;
    border-radius:8px;
    transition: 0.3s;
}

.card:hover img {
    transform: scale(1.07);
}

.price { 
    color:#ff0000; 
    font-weight:bold; 
    margin:10px 0; 
}

a.button {
    display:block;
    text-align:center;
    background:#ff0000;
    padding:8px;
    color:white;
    text-decoration:none;
    border-radius:5px;
    transition:0.3s;
}

a.button:hover{
    background:#cc0000;
}
</style>
</head>

<body>

<!-- ===== Cart Icon ===== -->
<div class="topbar">
    <a href="cart.php" class="cart-icon">
        🛒
        <?php if(isset($_SESSION['cart']) && array_sum($_SESSION['cart']) > 0): ?>
            <span class="cart-count">
                <?= array_sum($_SESSION['cart']) ?>
            </span>
        <?php endif; ?>
    </a>
</div>

<h2>Product List</h2>

<div class="grid">
<?php while($p = $res->fetch_assoc()): ?>
    <div class="card">
        <img src="<?= htmlspecialchars($p['img']) ?>">
        <h4><?= htmlspecialchars($p['productname']) ?></h4>
        <div class="price">฿<?= number_format($p['price'],2) ?></div>
        <a class="button" href="?add=<?= $p['ID'] ?>">Add to Cart</a>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
