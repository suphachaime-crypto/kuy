<?php
require_once 'connect_database.php';

if (!isset($_GET['id'])) {
    header("Location: showproduct.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM `6730202441_stock` WHERE ID=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['productname'];
    $detail = $_POST['detail'];
    $price = floatval($_POST['price']);
    $img = $_POST['img'];   // รับค่ารูป

    $update = $conn->prepare("UPDATE `6730202441_stock` 
                              SET productname=?, detail=?, price=?, img=? 
                              WHERE ID=?");
    $update->bind_param("ssdsi", $name, $detail, $price, $img, $id);
    $update->execute();

    header("Location: showproduct.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Product</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: radial-gradient(circle, #2c0000 0%, #000000 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #eeeeee;
}

.card {
    background: #1a1a1a;
    width: 450px;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 15px 35px rgba(255, 0, 0, 0.1);
    border-top: 5px solid #ff0000;
}

h2 {
    text-align: center;
    color: #ff0000;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 30px;
}

label {
    font-weight: 600;
    color: #ff4d4d;
    display: block;
    margin-top: 15px;
    font-size: 13px;
    text-transform: uppercase;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border-radius: 6px;
    border: 1px solid #333;
    background: #252525;
    color: #fff;
    font-size: 15px;
    box-sizing: border-box;
}

input:focus, textarea:focus {
    outline: none;
    border-color: #ff0000;
    box-shadow: 0 0 8px rgba(255, 0, 0, 0.3);
}

textarea {
    resize: none;
    height: 100px;
}

button {
    width: 100%;
    margin-top: 30px;
    padding: 15px;
    border: none;
    border-radius: 6px;
    background: #ff0000;
    color: white;
    font-size: 18px;
    font-weight: 800;
    text-transform: uppercase;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #cc0000;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 0, 0, 0.4);
}

.back {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #aaa;
    text-decoration: none;
}

.back:hover {
    color: #ff0000;
}
</style>
</head>

<body>

<div class="card">
    <h2>Edit Equipment</h2>

    <form method="post">

        <label>Name</label>
        <input name="productname" 
               value="<?= htmlspecialchars($product['productname']) ?>" required>

        <label>Description</label>
        <textarea name="detail"><?= htmlspecialchars($product['detail']) ?></textarea>

        <label>Price (THB)</label>
        <input type="number" step="0.01" name="price" 
               value="<?= $product['price'] ?>" required>

        <label>Image URL</label>
        <input type="text" name="img"
               value="<?= htmlspecialchars($product['img']) ?>"
               placeholder="Paste image link here">

        <?php if(!empty($product['img'])): ?>
            <div style="margin-top:15px; text-align:center;">
                <img src="<?= htmlspecialchars($product['img']) ?>" 
                     style="max-width:100%; height:150px; object-fit:cover; border-radius:8px;">
            </div>
        <?php endif; ?>

        <button type="submit">Update Product</button>
    </form>

    <a class="back" href="showproduct.php">← Back to Inventory</a>
</div>

</body>
</html>
