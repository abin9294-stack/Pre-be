<?php
require_once 'database.php'; // Include the database connection file

// Fetch current data of the employee
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM employees WHERE id = $id");
    $employee = mysqli_fetch_assoc($result);

    if (!$employee) {
        die("Employee not found!");
    }
} else {
    header("Location: index.php");
    exit();
}

// Update Logic
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);

    $update_sql = "UPDATE employees SET name='$name', email='$email', position='$position' WHERE id=$id";
    if (mysqli_query($conn, $update_sql)) {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Employee</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Edit Employee Details</h2>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>

            <label>Position</label>
            <input type="text" name="position" value="<?php echo htmlspecialchars($employee['position']); ?>" required>

            <button type="submit" name="update" class="btn-primary">Update Employee</button>
            <a href="index.php" class="btn-secondary" style="margin-top: 10px; width: auto; color:white;">Cancel</a>
        </form>
    </div>

</body>

</html>