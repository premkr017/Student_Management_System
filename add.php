<?php include "db.php"; ?>

<?php
if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];

  mysqli_query($conn, "INSERT INTO students(name,email,phone)
                       VALUES('$name','$email','$phone')");
  header("Location: index.php");
}
?>

<h2>Add Student</h2>

<form method="POST">
  <input type="text" name="name" placeholder="Name"><br>
  <input type="email" name="email" placeholder="Email"><br>
  <input type="text" name="phone" placeholder="Phone"><br>
  <button name="submit">Save</button>
</form>
