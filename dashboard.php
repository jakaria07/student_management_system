<?php
require_once 'classes/Student.php';
require_once 'classes/SessionManager.php';

$sessionManager = new SessionManager();
if (!$sessionManager->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$student = new Student();
$students = $student->getAll();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = $_POST['name'] ?? '';
        $age = $_POST['age'] ?? '';
        $email = $_POST['email'] ?? '';
        $course = $_POST['course'] ?? '';
        
        if ($student->add($name, $age, $email, $course)) {
            $success = "Student added successfully.";
            $students = $student->getAll();
        } else {
            $errors[] = "Failed to add student.";
        }
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $age = $_POST['age'] ?? '';
        $email = $_POST['email'] ?? '';
        $course = $_POST['course'] ?? '';
        
        if ($student->edit($id, $name, $age, $email, $course)) {
            $success = "Student updated successfully.";
            $students = $student->getAll();
        } else {
            $errors[] = "Failed to update student.";
        }
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'] ?? '';
        if ($student->delete($id)) {
            $success = "Student deleted successfully.";
            $students = $student->getAll();
        } else {
            $errors[] = "Failed to delete student.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Student Management System</title>
</head>
<body>
    <h2>Student Management System</h2>
    <p>Welcome, <?php echo $sessionManager->getUsername(); ?>! <a href="?logout=true">Logout</a></p>
    
    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if ($success): ?>
        <p><?php echo $success; ?></p>
    <?php endif; ?>
    
    <h3>Add/Edit Student</h3>
    <form method="POST" action="">
        <input type="hidden" name="id" value="">
        <label>Name: <input type="text" name="name" required></label><br>
        <label>Age: <input type="number" name="age" required></label><br>
        <label>Email: <input type="email" name="email" required></label><br>
        <label>Course: <input type="text" name="course" required></label><br>
        <button type="submit" name="add">Add Student</button>
        <button type="submit" name="edit">Update Student</button>
    </form>
    
    <h3>Students List</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo $s['name']; ?></td>
                <td><?php echo $s['age']; ?></td>
                <td><?php echo $s['email']; ?></td>
                <td><?php echo $s['course']; ?></td>
                <td>
                    <a href="?edit=<?php echo $s['id']; ?>">Edit</a> |
                    <a href="?delete=<?php echo $s['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <?php if (isset($_GET['logout'])): ?>
        <?php
        $sessionManager->logout();
        header("Location: index.php");
        exit;
        ?>
    <?php endif; ?>
</body>
</html>