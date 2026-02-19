<?php
require_once 'connect_database.php';

if (!isset($_GET['id'])) {
    header("Location: showproduct.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM `6730202441_stock` WHERE ID=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: showproduct.php");
exit;
?>
