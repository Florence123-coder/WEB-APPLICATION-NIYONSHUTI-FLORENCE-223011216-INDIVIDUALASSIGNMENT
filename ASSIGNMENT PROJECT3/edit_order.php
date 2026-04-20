<?php
include "connect.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM orders WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $menu = $_POST['menu_item'];
    $date = $_POST['order_date'];

    $conn->query("UPDATE orders SET 
        fullname='$fullname',
        email='$email',
        phone='$phone',
        menu_item='$menu',
        order_date='$date'
        WHERE id=$id
    ");

    header("Location: dashboard.php");
}
?>

<form method="POST">
    <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>"><br><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

    <select name="menu_item">
        <option <?php if($row['menu_item']=="Fish") echo "selected"; ?>>Fish</option>
        <option <?php if($row['menu_item']=="Drink") echo "selected"; ?>>Drink</option>
        <option <?php if($row['menu_item']=="Fresh Juice") echo "selected"; ?>>Fresh Juice</option>
    </select><br><br>

    <input type="date" name="order_date" value="<?php echo $row['order_date']; ?>"><br><br>

    <button name="update">Update</button>
</form>