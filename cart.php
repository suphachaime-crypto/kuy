<?php
session_start();
require_once 'connect_database.php';

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

/* --------- เพิ่ม / ลด / ลบ --------- */
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = intval($_GET['id']);

    if($_GET['action'] == 'plus'){
        $_SESSION['cart'][$id]++;
    }

    if($_GET['action'] == 'minus'){
        $_SESSION['cart'][$id]--;
        if($_SESSION['cart'][$id] <= 0){
            unset($_SESSION['cart'][$id]);
        }
    }

    if($_GET['action'] == 'remove'){
        unset($_SESSION['cart'][$id]);
    }

    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Your Cart</title>

<style>
body { font-family: Arial; background:#111; color:#fff; padding:30px; }

table { width:100%; border-collapse:collapse; }

th, td {
    padding:12px;
    border-bottom:1px solid #333;
    text-align:center;
}

img {
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:8px;
}

.qty-btn {
    padding:5px 10px;
    background:#ff0000;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin:0 5px;
}

.remove {
    color:red;
    text-decoration:none;
}

.total {
    font-size:22px;
    color:#ff0000;
    margin-top:20px;
}

a { color:#ff0000; }
</style>
</head>
<body>

<h2>Your Cart</h2>

<?php if(empty($cart)): ?>
    <p>No items in cart.</p>
<?php else: ?>

<table>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Remove</th>
</tr>

<?php foreach($cart as $id => $qty):

    $stmt = $conn->prepare("SELECT * FROM `6730202441_stock` WHERE ID=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if(!$product) continue;

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
?>

<tr>
    <td>
        <img src="<?= htmlspecialchars($product['img']) ?>">
    </td>

    <td><?= htmlspecialchars($product['productname']) ?></td>

    <td>฿<?= number_format($product['price'],2) ?></td>

    <td>
        <a class="qty-btn" href="?action=minus&id=<?= $id ?>">-</a>
        <?= $qty ?>
        <a class="qty-btn" href="?action=plus&id=<?= $id ?>">+</a>
    </td>

    <td>฿<?= number_format($subtotal,2) ?></td>

    <td>
        <a class="remove" href="?action=remove&id=<?= $id ?>">X</a>
    </td>
</tr>

<?php endforeach; ?>
</table>

<h3 class="total">Total: ฿<?= number_format($total,2) ?></h3>

<?php endif; ?>

<br>
<a href="showproduct.php">← Continue Shopping</a>

</body>
</html>
