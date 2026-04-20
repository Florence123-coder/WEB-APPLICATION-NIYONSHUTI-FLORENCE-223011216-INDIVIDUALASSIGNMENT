<?php include "connect.php"; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Contact</title>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">
<h1>Contact Us</h1>

<form method="POST">
<input type="text" name="fullname" placeholder="Full Name">
<input type="email" name="email" placeholder="Email">
<input type="text" name="phone" placeholder="Phone">
<input type="text" name="location" placeholder="Location">
<textarea name="message" placeholder="Message"></textarea>

<button name="send">Send</button>
</form>

<?php
if(isset($_POST['send'])){
    $sql = "INSERT INTO messages (fullname,email,phone,location,message)
    VALUES ('$_POST[fullname]','$_POST[email]','$_POST[phone]','$_POST[location]','$_POST[message]')";
    
    $conn->query($sql);
    echo "<p>Message sent successfully!</p>";
}
?>

</div>

</body>
</html>