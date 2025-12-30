<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student List</h2>
<a href="create.php">Add New Student</a>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php foreach ($students as $student): ?>
<tr>
    <td><?= $student['name'] ?></td>
    <td><?= $student['email'] ?></td>
    <td><?= $student['course'] ?></td>
    <td>
    <a href="edit.php?id=<?= $student['id'] ?>">Edit</a> |
    <a href="delete.php?id=<?= $student['id'] ?>" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
</td>

</tr>
<?php endforeach; ?>

</table>

</body>
</html>
