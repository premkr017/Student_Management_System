<?php include "db.php"; ?>

<?php
$id = $_GET["id"];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));

if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];

  mysqli_query($conn, "UPDATE students SET 
        name='$name', email='$email', phone='$phone' WHERE id=$id");

  header("Location: index.php");
}
?>

<h2>Edit Student</h2>

<form method="POST">
  <input type="text" name="name" value="<?= $student['name'] ?>"><br>
  <input type="email" name="email" value="<?= $student['email'] ?>"><br>
  <input type="text" name="phone" value="<?= $student['phone'] ?>"><br>
  <button name="submit">Update</button>
</form>
