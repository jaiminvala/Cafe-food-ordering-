<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';

// Order place करना है तो
if (isset($_POST['place_order'])) {
    $user_id = $_SESSION['user_id'];

    foreach ($_SESSION['cart'] as $item_id => $qty) {
        $sql = "INSERT INTO orders (user_id, item_id, quantity) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $user_id, $item_id, $qty);
        $stmt->execute();
    }
    unset($_SESSION['cart']);
    echo "Order placed successfully! <br><a href='menu.php'>Back to Menu</a>";
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "Your cart is empty. <a href='menu.php'>Go to Menu</a>";
    exit;
}

echo "<h2>Your Cart</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Item</th><th>Quantity</th><th>Price (₹)</th><th>Total (₹)</th></tr>";

$total = 0;
foreach ($cart as $item_id => $qty) {
    $sql = "SELECT * FROM menu_items WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();

    $price = $item['price'];
    $subtotal = $price * $qty;
    $total += $subtotal;

    echo "<tr>
            <td>" . htmlspecialchars($item['item_name']) . "</td>
            <td>$qty</td>
            <td>$price</td>
            <td>$subtotal</td>
          </tr>";
}
echo "<tr><td colspan='3'><b>Total</b></td><td><b>$total</b></td></tr>";
echo "</table>";

?>

<form method="POST" action="">
    <br>
    <input type="submit" name="place_order" value="Place Order">
</form>

<a href="menu.php">Back to Menu</a> | <a href="logout.php">Logout</a>
