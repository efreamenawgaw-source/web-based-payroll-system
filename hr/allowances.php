<?php
include "../includes/auth.php";
include "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO allowances (name, default_amount) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $amount);
    $stmt->execute();
}

$result = $conn->query("SELECT * FROM allowances");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Allowances</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex">

<?php include "../includes/sidebar.php"; ?>

<div class="flex-1">
<?php include "../includes/header.php"; ?>

<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Allowances</h2>

    <form method="POST" class="flex gap-2 mb-4">
        <input type="text" name="name" placeholder="Allowance Name" required class="border p-2">
        <input type="number" name="amount" placeholder="Amount" required class="border p-2">
        <button class="bg-blue-600 text-white px-4">Add</button>
    </form>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th>Name</th>
                <th>Amount</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['default_amount'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</div>
</body>
</html>