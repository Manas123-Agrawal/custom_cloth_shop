<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    die("Please log in first. <a href='login.php'>Login</a>");
}

$user_id = $_SESSION["user_id"];

// ---- Get order id from URL ----
if (!isset($_GET["order_id"])) {
    die("No order selected.");
}

$order_id = (int)$_GET["order_id"];

// ---- Fetch that order, ensure it belongs to this user ----
$sql = "SELECT o.*, p.name AS product_name
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.id = ? AND o.user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order not found.");
}

// Handle demo payment submit
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["payment_action"])) {
    $action = $_POST["payment_action"];

    if ($action === "success") {
        $new_status = "Paid";
    } elseif ($action === "fail") {
        $new_status = "Failed";
    } else {
        $new_status = $order["payment_status"];
    }

    $update_sql = "UPDATE orders SET payment_status = ? WHERE id = ? AND user_id = ?";
    $u_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($u_stmt, "sii", $new_status, $order_id, $user_id);
    mysqli_stmt_execute($u_stmt);
    mysqli_stmt_close($u_stmt);

    // Back to orders page
    header("Location: orders.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Demo Payment · Custom Cloth Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen items-center justify-center px-4">

    <div class="w-full max-w-md rounded-2xl bg-white shadow-lg border border-slate-200 p-6">
        <h1 class="text-lg font-semibold text-slate-900 mb-1">
            Demo Payment Gateway
        </h1>
        <p class="text-xs text-slate-500 mb-4">
            This is a fake payment page for project testing. No real money is used.
        </p>

        <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
            <p class="font-semibold text-slate-800 mb-1">
                Order #<?php echo (int)$order["id"]; ?> · <?php echo htmlspecialchars($order["product_name"]); ?>
            </p>
            <p class="text-slate-600">
                Fabric: <?php echo htmlspecialchars($order["chosen_fabric"]); ?><br>
                Colour: <?php echo htmlspecialchars($order["chosen_color"]); ?><br>
                Size: <?php echo htmlspecialchars($order["chosen_size"]); ?><br>
                Amount: <span class="font-semibold">₹<?php echo htmlspecialchars($order["final_price"]); ?></span>
            </p>
            <p class="mt-2 text-[11px] text-slate-500">
                Current payment status:
                <strong><?php echo htmlspecialchars($order["payment_status"]); ?></strong>
            </p>
        </div>

        <form method="POST" class="space-y-3">
            <p class="text-[11px] text-slate-600">
                Click one of the buttons below to simulate payment success or failure.
            </p>

            <button type="submit" name="payment_action" value="success"
                    class="w-full rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                Simulate Successful Payment
            </button>

            <button type="submit" name="payment_action" value="fail"
                    class="w-full rounded-full bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">
                Simulate Failed Payment
            </button>

            <a href="orders.php"
               class="block text-center rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Back to Orders
            </a>
        </form>
    </div>

</div>
</body>
</html>