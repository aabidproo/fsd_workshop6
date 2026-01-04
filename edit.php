<?php
include 'db.php';

$id = $_GET['id'];

// Fetch the student to edit
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission for updating
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
    $stmt->execute([$name, $email, $course, $id]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <form method="POST">
        <label>Name: <input type="text" name="name" value="<?php echo $student['name']; ?>" required></label><br>
        <label>Email: <input type="email" name="email" value="<?php echo $student['email']; ?>" required></label><br>
        <label>Course: <input type="text" name="course" value="<?php echo $student['course']; ?>" required></label><br>
        <button type="submit">Update Student</button>
    </form>
    <a href="index.php">Back to List</a>
</body>
</html>