<?php
session_start();
require_once "../customers/config.php";
require_once "admin_auth.php";

// ------------------ ADMIN CANCEL ORDER LOGIC ------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_order_id"])) {
    $cancel_id = (int)$_POST["cancel_order_id"];

    $sql = "UPDATE orders SET status = 'Cancelled' WHERE id = ? AND status = 'Pending'";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $cancel_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: admin_orders.php");
    exit;
}

// Fetch all orders with user + product details
$query = "
    SELECT 
        o.*, 
        u.name AS user_name, 
        u.email AS user_email,
        p.name AS product_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_date DESC
";
$result = mysqli_query($conn, $query);
$order_count = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

    <!-- Admin Navbar -->
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="admin_dashboard.php" class="text-lg font-semibold text-indigo-600">
                Admin Panel · Custom Cloth Shop
            </a>
            <nav class="flex items-center gap-3 text-sm font-medium text-slate-600">
                <a href="admin_dashboard.php" class="rounded-full px-3 py-1 hover:bg-slate-100">
                    Dashboard
                </a>
                <a href="admin_products.php" class="rounded-full px-3 py-1 hover:bg-slate-100">
                    Manage Products
                </a>
                <a href="admin_orders.php" class="rounded-full px-3 py-1 bg-slate-900 text-white">
                    Orders
                </a>
                <a href="admin_logout.php" class="rounded-full px-3 py-1 text-red-600 hover:bg-red-50">
                    Logout
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
    <!-- Header row with title + stats -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">All Orders</h1>
            <p class="text-xs text-slate-500 mt-1">
                View customer orders, track customisations, payment status and manage actions.
            </p>
        </div>

        <div class="flex flex-wrap gap-2 items-center">
            <span class="inline-flex items-center rounded-full bg-slate-900 px-3 py-1 text-[11px] font-semibold text-white shadow-sm">
                Total orders: <?php echo $order_count; ?>
            </span>
            <!-- You can later convert these into real filters -->
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-medium text-emerald-700 border border-emerald-200">
                Pending, Paid
            </span>
            <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[11px] font-medium text-amber-700 border border-amber-200">
                Pending, Unpaid
            </span>
        </div>
    </div>

    <?php if ($order_count > 0): ?>
        <div class="rounded-2xl bg-white shadow border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm table-auto">
                    <thead class="bg-slate-900 text-white text-[11px] uppercase tracking-wide">
                    <tr>
                        <th class="px-3 py-2 text-left">Order</th>
                        <th class="px-3 py-2 text-left">Customer</th>
                        <th class="px-3 py-2 text-left">Product</th>
                        <th class="px-3 py-2 text-left">Customisation</th>
                        <th class="px-3 py-2 text-left">Amount</th>
                        <th class="px-3 py-2 text-left">Order Status</th>
                        <th class="px-3 py-2 text-left">Payment</th>
                        <th class="px-3 py-2 text-left">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[12px]">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php
                        // Order + payment status for this row
                        $status         = $row["status"] ?? "Pending";
                        $paymentStatus  = $row["payment_status"] ?? "Unpaid";

                        // Order status badge class
                        $orderBadge = "inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium ";
                        if ($status === "Pending") {
                            $orderBadge .= "border border-amber-200 bg-amber-50 text-amber-700";
                        } elseif ($status === "Cancelled") {
                            $orderBadge .= "border border-red-200 bg-red-50 text-red-700";
                        } else { // Completed / others
                            $orderBadge .= "border border-emerald-200 bg-emerald-50 text-emerald-700";
                        }

                        // Payment status badge class
                        $payBadge = "inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium ";
                        if ($paymentStatus === "Paid") {
                            $payBadge .= "border border-emerald-200 bg-emerald-50 text-emerald-700";
                        } elseif ($paymentStatus === "Failed") {
                            $payBadge .= "border border-red-200 bg-red-50 text-red-700";
                        } else { // Unpaid
                            $payBadge .= "border border-slate-200 bg-slate-50 text-slate-700";
                        }
                        ?>
                        <tr class="odd:bg-slate-50/50 hover:bg-slate-100/80 transition-colors">
                            <!-- Order: id + date/time -->
                            <td class="px-3 py-2 align-top">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-semibold text-slate-900">
                                        #<?php echo (int)$row["id"]; ?>
                                    </span>
                                    <span class="text-[11px] text-slate-500">
                                        <?php echo htmlspecialchars($row["order_date"]); ?>
                                    </span>
                                </div>
                            </td>

                            <!-- Customer: name + email -->
                            <td class="px-3 py-2 align-top">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-semibold text-slate-900">
                                        <?php echo htmlspecialchars($row["user_name"]); ?>
                                    </span>
                                    <span class="text-[11px] text-slate-500">
                                        <?php echo htmlspecialchars($row["user_email"]); ?>
                                    </span>
                                </div>
                            </td>

                            <!-- Product -->
                            <td class="px-3 py-2 align-top">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-medium text-slate-900">
                                        <?php echo htmlspecialchars($row["product_name"]); ?>
                                    </span>
                                    <span class="text-[11px] text-slate-500">
                                        Product ID: <?php echo (int)$row["product_id"]; ?>
                                    </span>
                                </div>
                            </td>

                            <!-- Customisation summary -->
                            <td class="px-3 py-2 align-top">
                                <div class="flex flex-wrap gap-1">
                                    <?php if (!empty($row["chosen_fabric"])): ?>
                                        <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2 py-0.5 text-[11px] text-indigo-700">
                                            Fabric: <?php echo htmlspecialchars($row["chosen_fabric"]); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($row["chosen_color"])): ?>
                                        <span class="inline-flex items-center gap-1 rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[11px] text-sky-700">
                                            <span class="inline-block h-3 w-3 rounded-full border border-slate-300"
                                                  style="background: <?php echo htmlspecialchars($row["chosen_color"]); ?>"></span>
                                            <?php echo htmlspecialchars($row["chosen_color"]); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($row["chosen_size"])): ?>
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] text-slate-800">
                                            Size: <?php echo htmlspecialchars($row["chosen_size"]); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($row["pocket"])): ?>
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] text-slate-700">
                                            Pocket: <?php echo htmlspecialchars($row["pocket"]); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($row["logo_position"])): ?>
                                        <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] text-amber-700">
                                            Logo: <?php echo htmlspecialchars($row["logo_position"]); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Amount -->
                            <td class="px-3 py-2 align-top">
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                    ₹<?php echo htmlspecialchars($row["final_price"]); ?>
                                </span>
                            </td>

                            <!-- Order Status -->
                            <td class="px-3 py-2 align-top">
                                <span class="<?php echo $orderBadge; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>

                            <!-- Payment status -->
                            <td class="px-3 py-2 align-top">
                                <span class="<?php echo $payBadge; ?>">
                                    <?php echo htmlspecialchars($paymentStatus); ?>
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-3 py-2 align-top">
                                <?php if ($status === "Pending"): ?>
                                    <form method="POST"
                                          onsubmit="return confirm('Cancel this order?');">
                                        <input type="hidden" name="cancel_order_id"
                                               value="<?php echo (int)$row['id']; ?>">
                                        <button type="submit"
                                                class="inline-flex items-center rounded-full bg-red-600 px-3 py-1 text-[11px] font-semibold text-white hover:bg-red-700">
                                            Cancel
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-[11px] text-slate-400">
                                        No actions
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="rounded-2xl bg-white shadow border border-dashed border-slate-300 px-6 py-10 text-center">
            <p class="text-sm text-slate-600">
                No orders found.
            </p>
        </div>
    <?php endif; ?>
</main>

</div>
</body>
</html>