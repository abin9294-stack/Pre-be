<?php
require_once 'database.php'; // Include the database connection file

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);

    if (!empty($name) && !empty($email) && !empty($position)) {
        $sql = "INSERT INTO employees (name, email, position) VALUES ('$name', '$email', '$position')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Add New Employee</h2>

        <form action="create.php" method="POST">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Position</label>
            <input type="text" name="position" required>

            <button type="submit" name="submit" class="btn-success">Save Employee</button>
            <a href="index.php" class="btn-secondary" style="margin-top: 10px; width: auto; color:white;">Back to List</a>
        </form>
    </div>

</body>

</html>