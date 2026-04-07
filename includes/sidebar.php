<?php
$role = $_SESSION['role'];
?>

<aside class="w-64 bg-gray-800 text-white min-h-screen p-4">

    <h2 class="text-xl mb-4">Menu</h2>

    <?php if ($role == 'Admin'): ?>
        <a href="../admin/dashboard.php">Dashboard</a><br>
        <a href="../admin/users.php">Manage Users</a><br>

    <?php elseif ($role == 'HR'): ?>
        <a href="../hr/dashboard.php">Dashboard</a><br>
        <a href="../hr/employees.php">Employees</a><br>

    <?php elseif ($role == 'Finance'): ?>
        <a href="../finance/dashboard.php">Dashboard</a><br>
        <a href="../finance/payroll.php">Payroll</a><br>

    <?php else: ?>
        <a href="../employee/dashboard.php">Dashboard</a><br>
        <a href="../employee/payslip.php">Payslip</a><br>
    <?php endif; ?>

</aside>