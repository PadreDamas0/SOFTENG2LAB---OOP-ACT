<?php
require_once "Student.php";
$student = new Student();

if (isset($_POST['add'])) {
    $student->addStudent($_POST['name'], $_POST['course']);
}
if (isset($_POST['update'])) {
    $student->updateStudent($_POST['id'], $_POST['name'], $_POST['course']);
}
if (isset($_GET['delete'])) {
    $student->deleteStudent($_GET['delete']);
}

$students = $student->getStudents();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
</head>
<body>
    <h2>Student Management</h2>
    <form method="POST">
        <input type="hidden" name="id" value="">
        Name: <input type="text" name="name" required>
        Course: <input type="text" name="course" required>
        <button type="submit" name="add">Add</button>
    </form>
    <hr>
    <h3>Student List</h3>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Course</th><th>Actions</th></tr>
        <?php if (is_array($students)): ?>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['id']) ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['course']) ?></td>
                <td>
                    <a href="?delete=<?= urlencode($s['id']) ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No students found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
