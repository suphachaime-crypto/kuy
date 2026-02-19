<?php
require_once __DIR__ . '/connect_database.php';

$keyword = "";

// ตรวจสอบว่ามีการค้นหาหรือไม่
if(isset($_GET['search'])){
    $keyword = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM `6730202441_stock`
            WHERE productname LIKE '%$keyword%'
            ORDER BY ID DESC";
} else {
    $sql = "SELECT * FROM `6730202441_stock`
            ORDER BY ID DESC";
}

$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fitness Equipment Inventory</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #0a0a0a; 
    color: #eeeeee;
    padding: 40px 20px;
}
h1 {
    text-align: center;
    color: #ff0000; 
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-bottom: 20px;
    font-weight: 900;
}
.search-box {
    text-align: center;
    margin-bottom: 30px;
}
.search-box input {
    width: 300px;
    padding: 10px;
    border-radius: 5px;
    border: none;
    outline: none;
}
.search-box button {
    padding: 10px 15px;
    border: none;
    background: #ff0000;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}
.search-box button:hover {
    background: #cc0000;
}
.add {
    display: block;
    text-align: center;
    margin: 0 auto 40px;
    width: 200px;
    padding: 12px;
    background: #ff0000;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    text-transform: uppercase;
}
.grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    max-width: 1200px;
    margin: 0 auto;
}
.card {
    background: #151515; 
    width: 280px;
    border-radius: 12px;
    overflow: hidden; 
    border-bottom: 4px solid #ff0000;
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
}
.img-container {
    width: 100%;
    height: 200px;
    background: #222;
}
img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.content {
    padding: 20px;
}
.title {
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 8px;
    text-transform: uppercase;
}
.detail {
    font-size: 13px;
    color: #aaaaaa;
    height: 40px; 
    overflow: hidden;
}
.price {
    font-size: 22px;
    font-weight: 800;
    margin-top: 15px;
    color: #ff0000;
}
.currency {
    font-size: 14px;
}
</style>
</head>
<body>

<h1>Fitness Inventory</h1>

<!-- 🔎 Search Form -->
<div class="search-box">
    <form method="GET">
        <input type="text" name="search" 
               placeholder="Search product..."
               value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<a class="add" href="addproduct.php">+ Add New Equipment</a>

<div class="grid">
<?php if($res->num_rows > 0): ?>
<?php while($p = $res->fetch_assoc()): ?>
    <div class="card">
        <div class="img-container">
            <img src="<?= !empty($p['img']) ? htmlspecialchars($p['img']) : 'https://via.placeholder.com/300x200?text=No+Image' ?>">
        </div>

        <div class="content">
            <div class="title">
                <?= htmlspecialchars($p['productname']) ?>
            </div>

            <div class="detail">
                <?= htmlspecialchars($p['detail']) ?>
            </div>

            <div class="price">
                <span class="currency">฿</span>
                <?= number_format($p['price'], 2) ?>
            </div>

            <div style="margin-top:15px; display:flex; gap:10px;">
                <a href="editproduct.php?id=<?= $p['ID'] ?>" 
                   style="flex:1; text-align:center; padding:8px; background:#ff9900; color:#000; text-decoration:none; border-radius:5px; font-weight:bold;">
                   Edit
                </a>

                <a href="deleteproduct.php?id=<?= $p['ID'] ?>" 
                   onclick="return confirm('Are you sure?');"
                   style="flex:1; text-align:center; padding:8px; background:#ff0000; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
                   Delete
                </a>
            </div>
        </div>
    </div>
<?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; width:100%;">No products found.</p>
<?php endif; ?>
</div>

</body>
</html>
