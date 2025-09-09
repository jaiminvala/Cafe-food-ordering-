<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';

if (isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    $quantity = (int)$_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }
    echo "Item added to cart.";
}

$sql = "SELECT * FROM menu_items";
$result = $conn->query($sql);
?>

<h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
<h3>Menu</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>Item</th>
        <th>Price (₹)</th>
        <th>Quantity</th>
        <th>Add</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <form method="POST" action="">
                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><input type="number" name="quantity" min="1" value="1" required></td>
                <td>
                    <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                    <input type="submit" name="add_to_cart" value="Add">
                </td>
            </form>
        </tr>
    <?php } ?>
</table>
<br>
<a href="cart.php">Go to Cart</a> | <a href="logout.php">Logout</a>
