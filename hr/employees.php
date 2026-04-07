<?php
include "../includes/auth.php";
include "../config/config.php";

$result = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex">

<?php include "../includes/sidebar.php"; ?>

<div class="flex-1">
<?php include "../includes/header.php"; ?>

<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Employees</h2>

    <a href="add_employee.php" class="bg-blue-600 text-white px-4 py-2 rounded">
        + Add Employee
    </a>

    <table class="w-full mt-4 border">
        <thead class="bg-gray-200">
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['first_name'] . " " . $row['last_name'] ?></td>
                <td><?= $row['position'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td>
                    <button class="text-blue-600">Edit</button>
                    <button class="text-red-600">Delete</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</div>
</body>
</html>