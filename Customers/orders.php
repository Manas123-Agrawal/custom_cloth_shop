<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    die("Please log in first. <a href='login.php'>Login</a>");
}

$user_id = $_SESSION["user_id"];

// Allow user to cancel their own pending orders
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_order_id"])) {
    $cancel_id = (int)$_POST["cancel_order_id"];

    $cancel_sql = "UPDATE orders SET status = 'Cancelled'
                   WHERE id = ? AND user_id = ? AND status = 'Pending'";
    $cancel_stmt = mysqli_prepare($conn, $cancel_sql);
    if ($cancel_stmt) {
        mysqli_stmt_bind_param($cancel_stmt, "ii", $cancel_id, $user_id);
        mysqli_stmt_execute($cancel_stmt);
        mysqli_stmt_close($cancel_stmt);
    }

    // Redirect to avoid form resubmission
    header("Location: orders.php");
    exit;
}

$sql = "SELECT orders.*, products.name AS product_name
        FROM orders
        JOIN products ON orders.product_id = products.id
        WHERE orders.user_id = ?
        ORDER BY orders.order_date DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$order_count = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

    <!-- Top navbar -->
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

            <a href="../index.php" class="text-lg font-semibold text-indigo-600">
                Custom Cloth Shop
            </a>

            <nav class="flex items-center gap-3 text-sm font-medium text-slate-600">
                <a href="../index.php"
                   class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                    Home
                </a>

                <a href="products.php"
                   class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                    Products
                </a>

                <a href="orders.php"
                   class="hidden sm:block rounded-full px-3 py-1 bg-slate-900 text-slate-50 hover:bg-slate-800">
                    My Orders
                </a>

                <a href="profile.php"
                   class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                    Profile
                </a>

                <a href="logout.php"
                   class="hidden sm:block rounded-full px-3 py-1 text-red-600 hover:bg-red-50">
                    Logout
                </a>

                <a href="../admin/admin_login.php"
                   class="rounded-full px-3 py-1 text-xs font-semibold text-slate-900 bg-slate-100 hover:bg-slate-200">
                    Admin
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto px-4">

            <!-- Heading card -->
            <div class="mb-6 rounded-2xl bg-gradient-to-r from-slate-900 via-sky-700 to-cyan-600 p-[1px] shadow-md">
                <div class="flex flex-col gap-3 rounded-2xl bg-white/95 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                            Your order history
                        </h1>
                        <p class="text-xs text-slate-500 mt-1">
                            Review all your customised outfits, fabrics, sizes, and prices in one place.
                        </p>
                    </div>
                    <div class="flex flex-col items-start gap-1 text-xs sm:items-end">
                        <span class="inline-flex items-center gap-2 rounded-full bg-slate-900 text-slate-100 px-4 py-1.5 text-[11px] shadow-sm">
                            <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>My Orders</span>
                        </span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-[11px] text-slate-700 mt-1">
                            Total orders:
                            <span class="ml-1 font-semibold"><?php echo $order_count; ?></span>
                        </span>
                    </div>
                </div>
            </div>

            <?php if ($order_count > 0): ?>
                <!-- Orders table card -->
                <div class="mt-2 rounded-2xl bg-gradient-to-br from-sky-100 via-white to-slate-100 p-[1px] shadow-md">
                    <div class="bg-white rounded-2xl overflow-hidden">

                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <p class="text-xs text-slate-500">
                                Latest orders appear first. Use this to track your customisation choices.
                            </p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm table-auto">
                                <thead class="bg-sky-500 text-white">
                                <tr class="text-[11px] uppercase tracking-wide">
                                    <th class="px-3 py-2 text-left font-semibold first:rounded-tl-lg">Product</th>
                                    <th class="px-3 py-2 text-left font-semibold">Fabric</th>
                                    <th class="px-3 py-2 text-left font-semibold">Colour</th>
                                    <th class="px-3 py-2 text-left font-semibold">Size</th>
                                    <th class="px-3 py-2 text-left font-semibold">Pocket</th>
                                    <th class="px-3 py-2 text-left font-semibold">Logo</th>
                                    <th class="px-3 py-2 text-left font-semibold">Final Price</th>
                                    <th class="px-3 py-2 text-left font-semibold">Date</th>
                                    <th class="px-3 py-2 text-left font-semibold">Status</th>
                                    <th class="px-3 py-2 text-left font-semibold last:rounded-tr-lg">Action</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-[12px]">
<?php while ($row = mysqli_fetch_assoc($result)): 
    // Define status + payment status once per row
    $status = $row["status"] ?? "Pending";
    $paymentStatus = $row["payment_status"] ?? "Unpaid";

    // Build CSS class for order status badge
    $badgeClass = "inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium ";
    if ($status === "Pending") {
        $badgeClass .= "border border-amber-200 bg-amber-50 text-amber-700";
    } elseif ($status === "Cancelled") {
        $badgeClass .= "border border-red-200 bg-red-50 text-red-700";
    } else { // Completed or others
        $badgeClass .= "border border-emerald-200 bg-emerald-50 text-emerald-700";
    }
?>
    <tr class="odd:bg-slate-50/60 hover:bg-slate-100/80 transition-colors">
        <!-- Product -->
        <td class="px-3 py-2 align-top">
            <span class="font-semibold text-slate-900">
                <?php echo htmlspecialchars($row["product_name"]); ?>
            </span>
        </td>

        <!-- Fabric -->
        <td class="px-3 py-2 align-top">
            <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-medium text-indigo-700">
                <?php echo htmlspecialchars($row["chosen_fabric"]); ?>
            </span>
        </td>

        <!-- Colour with swatch -->
        <td class="px-3 py-2 align-top">
            <div class="flex items-center gap-2">
                <span class="inline-block h-4 w-4 rounded-full border border-slate-300"
                      style="background: <?php echo htmlspecialchars($row["chosen_color"]); ?>"></span>
                <span class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[11px] font-medium text-sky-700">
                    <?php echo htmlspecialchars($row["chosen_color"]); ?>
                </span>
            </div>
        </td>

        <!-- Size -->
        <td class="px-3 py-2 align-top">
            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-[11px] font-medium text-slate-800">
                <?php echo htmlspecialchars($row["chosen_size"]); ?>
            </span>
        </td>

        <!-- Pocket -->
        <td class="px-3 py-2 align-top">
            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-[11px] text-slate-700">
                <?php echo htmlspecialchars($row["pocket"]); ?>
            </span>
        </td>

        <!-- Logo -->
        <td class="px-3 py-2 align-top">
            <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] text-amber-700">
                <?php echo htmlspecialchars($row["logo_position"]); ?>
            </span>
        </td>

        <!-- Final Price -->
        <td class="px-3 py-2 align-top">
            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                ₹<?php echo htmlspecialchars($row["final_price"]); ?>
            </span>
        </td>

        <!-- Date -->
        <td class="px-3 py-2 align-top text-[11px] text-slate-600">
            <?php echo htmlspecialchars($row["order_date"]); ?>
        </td>

        <!-- Status -->
        <td class="px-3 py-2 align-top">
            <span class="<?php echo $badgeClass; ?>">
                <?php echo htmlspecialchars($status); ?>
            </span>
        </td>

        <!-- Action: Pay Now (Demo) + Cancel -->
        <td class="px-3 py-2 align-top">
            <?php if ($status === "Pending" && $paymentStatus === "Unpaid"): ?>
                <div class="flex flex-col gap-1">
                    <!-- Pay Now (Demo) -->
                    <a href="payment_demo.php?order_id=<?php echo (int)$row['id']; ?>"
                       class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-3 py-1 text-[11px] font-semibold text-white hover:bg-indigo-700">
                        Pay Now (Demo)
                    </a>

                    <!-- Cancel -->
                    <form method="POST"
                          onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        <input type="hidden" name="cancel_order_id"
                               value="<?php echo (int)$row['id']; ?>">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-full bg-red-600 px-3 py-1 text-[11px] font-semibold text-white hover:bg-red-700">
                            Cancel
                        </button>
                    </form>
                </div>

            <?php elseif ($status === "Pending" && $paymentStatus === "Paid"): ?>
                <span class="text-[11px] text-emerald-600">
                    Paid · awaiting processing
                </span>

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
                </div>
            <?php else: ?>
                <div class="mt-6 rounded-2xl bg-white shadow-md border border-dashed border-slate-300 px-6 py-10 text-center">
                    <p class="text-sm text-slate-600">
                        You have not placed any orders yet.
                    </p>
                    <a href="products.php"
                       class="mt-4 inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                        Start shopping
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white mt-8">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-4 text-xs text-slate-500 sm:flex-row">
            <p>
                &copy; <?php echo date('Y'); ?> Custom Cloth Shop · Minor Project
            </p>
            <div class="flex items-center gap-4">
                <a href="../admin/admin_login.php" class="hover:text-indigo-600">
                    Admin Panel
                </a>
            </div>
        </div>
    </footer>

</div>
</body>

</html>