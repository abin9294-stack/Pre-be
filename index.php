<?php
require_once 'database.php'; // Include the database connection file

// DELETE Logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM employees WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
}

// Fetch All Employees
$employees = mysqli_query($conn, "SELECT * FROM employees ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Employee List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Employee Management System</h2>

        <!-- Link to Add New Employee Page -->
        <a href="create.php" class="add-link">+ Add New Employee</a>

        <h3>Employee List</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($employees) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($employees)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['position']); ?></td>
                            <td>
                                <a class="btn-edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                                <a class="btn-delete" href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>