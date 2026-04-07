<?php
include "../includes/auth.php";
include "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO employees 
        (first_name, last_name, position, phone) 
        VALUES (?, ?, ?, ?)");

    $stmt->bind_param("ssss", $first, $last, $position, $phone);
    $stmt->execute();

    header("Location: employees.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex">

<?php include "../includes/sidebar.php"; ?>

<div class="flex-1">
<?php include "../includes/header.php"; ?>

<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Add Employee</h2>

    <form method="POST" class="space-y-4 w-1/2">

        <input type="text" name="first_name" placeholder="First Name" required class="w-full border p-2">
        <input type="text" name="last_name" placeholder="Last Name" required class="w-full border p-2">
        <input type="text" name="position" placeholder="Position" class="w-full border p-2">
        <input type="text" name="phone" placeholder="Phone" class="w-full border p-2">

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>
</div>

</div>
</body>
</html>