<?php
include "../includes/auth.php";
include "../config/config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex">

<?php include "../includes/sidebar.php"; ?>

<div class="flex-1">
    <?php include "../includes/header.php"; ?>

    <div class="p-6">
        <h2 class="text-2xl font-bold">HR Dashboard</h2>
        <p>Manage employees and allowances.</p>
    </div>

    <?php include "../includes/footer.php"; ?>
</div>

</body>
</html>