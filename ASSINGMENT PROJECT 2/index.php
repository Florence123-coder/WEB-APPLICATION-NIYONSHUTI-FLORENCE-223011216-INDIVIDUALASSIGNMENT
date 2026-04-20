<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>STUDENT REGISTRATION FORM</h2>

<form action="connect.php" method="POST">

<table>

<tr>
<td>FIRST NAME</td>
<td><input type="text" name="first_name"></td>
</tr>

<tr>
<td>LAST NAME</td>
<td><input type="text" name="last_name"></td>
</tr>

<tr>
<td>DATE OF BIRTH</td>
<td>
<select name="day">
<option>Day</option>
<?php for($i=1;$i<=31;$i++) echo "<option>$i</option>"; ?>
</select>

<select name="month">
<option>Month</option>
<?php for($i=1;$i<=12;$i++) echo "<option>$i</option>"; ?>
</select>

<select name="year">
<option>Year</option>
<?php for($i=1980;$i<=2025;$i++) echo "<option>$i</option>"; ?>
</select>
</td>
</tr>

<tr>
<td>EMAIL ID</td>
<td><input type="email" name="email"></td>
</tr>

<tr>
<td>MOBILE NUMBER</td>
<td><input type="text" name="mobile"></td>
</tr>

<tr>
<td>GENDER</td>
<td>
Male <input type="radio" name="gender" value="Male">
Female <input type="radio" name="gender" value="Female">
</td>
</tr>

<tr>
<td>ADDRESS</td>
<td><textarea name="address"></textarea></td>
</tr>

<tr>
<td>CITY</td>
<td><input type="text" name="city"></td>
</tr>

<tr>
<td>PIN CODE</td>
<td><input type="text" name="pin_code"></td>
</tr>

<tr>
<td>STATE</td>
<td><input type="text" name="state"></td>
</tr>

<tr>
<td>COUNTRY</td>
<td>
<select name="country">
<option>Rwanda</option>
<option>India</option>
<option>USA</option>
<option>UK</option>
</select>
</td>
</tr>

<tr>
<td>HOBBIES</td>
<td>
Drawing <input type="checkbox" name="hobbies[]" value="Drawing">
Singing <input type="checkbox" name="hobbies[]" value="Singing">
Dancing <input type="checkbox" name="hobbies[]" value="Dancing">
Sketching <input type="checkbox" name="hobbies[]" value="Sketching">
</td>
</tr>

<tr>
<td>COURSES APPLIED FOR</td>
<td>
BCA <input type="radio" name="course" value="BCA">
B.Com <input type="radio" name="course" value="BCom">
B.Sc <input type="radio" name="course" value="BSc">
B.A <input type="radio" name="course" value="BA">
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" value="Submit">
<input type="reset" value="Reset">
</td>
</tr>

</table>

</form>

</body>
</html>