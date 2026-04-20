<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
session_start();
include "connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<div style="display:flex; justify-content:space-between; align-items:center;">
    <div class="header"><h2>Customer Orders</h2></div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="tables">
<table border="1" width="100%">
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Menu</th>
<th>Date</th>
<th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM orders");

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['fullname']}</td>
        <td>{$row['email']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['menu_item']}</td>
        <td>{$row['order_date']}</td>
        <td>
            <a href='edit_order.php?id={$row['id']}'>✏️ Edit</a> | 
            <a href='delete_order.php?id={$row['id']}' onclick='return confirm(\"Delete this order?\")'>🗑️ Delete</a>
        </td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>