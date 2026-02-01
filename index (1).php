<?php
require 'db.php';

$sql = "SELECT * FROM students";
$stmt = $conn->query($sql);
?>

<h2>Student List</h2>
<a href="add_student.php">Add New Student</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['course']; ?></td>
        <td>
            <a href="edit_student.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="delete_student.php?id=<?= $row['id']; ?>" 
               onclick="return confirm('Are you sure?')">Delete</a>
               <a href="create_student,php?id=?$row['id'];"></a>
            
    </tr>
    <?php } ?>
</table>
