<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Student App</title>
  <link rel="stylesheet" href="style.css">
  <link rel="manifest" href="manifest.json">
</head>
<body>

<h1>Student Management</h1>
<a class="btn" href="add.php">+ Add Student</a>

<table>
<tr>
  <th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
</tr>

<?php
$rows = mysqli_query($conn, "SELECT * FROM students");
foreach($rows as $row) :
?>
<tr>
  <td><?= $row['name'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td>
      <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
      <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
  </td>
</tr>
<?php endforeach; ?>

</table>

<script>
if ("serviceWorker" in navigator) {
  navigator.serviceWorker.register("service-worker.js");
}
</script>

</body>
</html>
