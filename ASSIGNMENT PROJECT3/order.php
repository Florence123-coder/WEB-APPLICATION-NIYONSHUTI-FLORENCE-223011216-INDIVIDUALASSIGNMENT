<?php include "connect.php"; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Order</title>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">
<h1>Order Food</h1>

<form method="POST">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>

<select name="menu_item">
<option>Fish</option>
<option>Drink</option>
<option>Fresh Juice</option>
</select>

<textarea name="address" placeholder="Address"></textarea>

<input type="date" name="date">

<button name="submit">Order</button>
</form>

<?php
if(isset($_POST['submit'])){
    $sql = "INSERT INTO orders (fullname,email,phone,menu_item,address,order_date)
    VALUES ('$_POST[fullname]','$_POST[email]','$_POST[phone]','$_POST[menu_item]','$_POST[address]','$_POST[date]')";
    
    $conn->query($sql);
    echo "<p>Order placed successfully!</p>";
}
?>

</div>

</body>
</html>