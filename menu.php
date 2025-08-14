<?php
session_start();
include 'config.php'; // DB connection

// Handle "add" action
if ($_GET['action'] === 'add' && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header('Location: menu.php');
    exit;
}

// Fetch menu items from 'products' table
$stmt = $conn->query("SELECT id, name, description, price, image FROM products");
$items = $stmt->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html> … your existing HTML … 
  <!-- In each card -->
  <a href="menu.php?action=add&id=<?= $item['id'] ?>" class="btn btn-success btn-lg">
    🛒 Add to Cart
  </a>
… rest of page …
