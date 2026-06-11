<?php
require_once "../customers/config.php";
require_once "admin_auth.php"; // protect this page

// Simple stats
$total_users = 0;
$total_admins = 0;
$total_products = 0;
$total_orders = 0;

// Normal users
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role = 'user'");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $total_users = (int)$row["c"];
}

// Admins
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role = 'admin'");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $total_admins = (int)$row["c"];
}

// Products
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM products");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $total_products = (int)$row["c"];
}

// Orders
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $total_orders = (int)$row["c"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Custom Cloth Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

<?php include "admin_navbar.php"; ?>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-2xl font-semibold mb-4">
            Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>
        </h1>

        <!-- Stats cards - same colourful style for all -->
        <div class="grid md:grid-cols-4 gap-4 mb-6">
            <div class="rounded-2xl shadow-md p-4 bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-400 text-white transition-transform transform hover:scale-[1.02]">
                <p class="text-xs opacity-80">Normal Users</p>
                <p class="text-2xl font-bold mt-1"><?php echo $total_users; ?></p>
            </div>
            <div class="rounded-2xl shadow-md p-4 bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-400 text-white transition-transform transform hover:scale-[1.02]">
                <p class="text-xs opacity-80">Admins</p>
                <p class="text-2xl font-bold mt-1"><?php echo $total_admins; ?></p>
            </div>
            <div class="rounded-2xl shadow-md p-4 bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-400 text-white transition-transform transform hover:scale-[1.02]">
                <p class="text-xs opacity-80">Products</p>
                <p class="text-2xl font-bold mt-1"><?php echo $total_products; ?></p>
            </div>
            <div class="rounded-2xl shadow-md p-4 bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-400 text-white transition-transform transform hover:scale-[1.02]">
                <p class="text-xs opacity-80">Orders</p>
                <p class="text-2xl font-bold mt-1"><?php echo $total_orders; ?></p>
            </div>
        </div>

        <!-- Action buttons - each with different colour -->
        <div class="grid md:grid-cols-3 gap-4">
            <a href="admin_users.php"
               class="rounded-2xl shadow-md p-4 bg-emerald-500 text-white border border-transparent
                      hover:bg-emerald-600 hover:shadow-lg transition flex flex-col justify-between">
                <div>
                    <h2 class="font-semibold text-sm mb-1">Manage Users</h2>
                    <p class="text-xs opacity-90">
                        View all registered users, update body details, or mark users as admin.
                    </p>
                </div>
                <span class="mt-3 inline-flex items-center text-[11px] font-medium uppercase tracking-wide">
                    Go to Users &raquo;
                </span>
            </a>

            <a href="admin_products.php"
               class="rounded-2xl shadow-md p-4 bg-blue-500 text-white border border-transparent
                      hover:bg-blue-600 hover:shadow-lg transition flex flex-col justify-between">
                <div>
                    <h2 class="font-semibold text-sm mb-1">Manage Products</h2>
                    <p class="text-xs opacity-90">
                        Add, edit or delete products, set fabric/colour/size options.
                    </p>
                </div>
                <span class="mt-3 inline-flex items-center text-[11px] font-medium uppercase tracking-wide">
                    Go to Products &raquo;
                </span>
            </a>

            <a href="admin_orders.php"
               class="rounded-2xl shadow-md p-4 bg-rose-500 text-white border border-transparent
                      hover:bg-rose-600 hover:shadow-lg transition flex flex-col justify-between">
                <div>
                    <h2 class="font-semibold text-sm mb-1">View Orders</h2>
                    <p class="text-xs opacity-90">
                        See all orders placed by users, with filters by product and date.
                    </p>
                </div>
                <span class="mt-3 inline-flex items-center text-[11px] font-medium uppercase tracking-wide">
                    Go to Orders &raquo;
                </span>
            </a>
        </div>
    </div>
</main>

<footer class="border-t border-slate-200 bg-white">
    <div
        class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-4
               text-xs text-slate-500 sm:flex-row">
        <p>
            &copy; <?php echo date('Y'); ?> Custom Cloth Shop · Admin Panel
        </p>
        <div class="flex items-center gap-4">
            <a href="../index.php" class="hover:text-indigo-600">
                Back to Site
            </a>
        </div>
    </div>
</footer>

</div>
</body>
</html>