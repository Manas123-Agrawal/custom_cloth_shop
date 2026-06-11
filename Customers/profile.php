<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    die("Please log in first. <a href='login.php'>Login</a>");
}

$user_id = $_SESSION["user_id"];
$message = "";

// Fetch user
$sql = "SELECT name, email, height, weight, body_type FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    die("User not found.");
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $height = $_POST["height"];
    $weight = $_POST["weight"];
    $body_type = $_POST["body_type"];

    $sql = "UPDATE users SET name = ?, height = ?, weight = ?, body_type = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sddsi", $name, $height, $weight, $body_type, $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $message = "Profile updated successfully.";

    // Refresh $user array so new name shows instantly
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="flex min-h-screen flex-col">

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
               class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                My Orders
            </a>

            <a href="profile.php"
               class="hidden sm:block rounded-full px-3 py-1 bg-slate-900 text-slate-50 hover:bg-slate-800">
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
    <div class="mx-auto max-w-2xl">
        <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
            <h1 class="text-2xl font-semibold text-slate-900 mb-2">
                Your Profile
            </h1>
            <p class="text-sm text-slate-600 mb-6">
                View and update your body details used for your avatar and AI recommendations.
            </p>

            <!-- You can remove Name from here since it's editable -->
<p class="text-sm mb-4">
    <strong>Email:</strong> <?php echo htmlspecialchars($user["email"]); ?>
</p>


            <h2 class="mt-2 mb-2 text-lg font-semibold">Body details</h2>

            <form method="post" class="space-y-4">
                <div>
    <label class="block text-sm font-medium text-slate-700 mb-1">
        Name
    </label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
           required>
</div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Height (in cm)
                    </label>
                    <input type="number" step="0.1" name="height"
                           value="<?php echo htmlspecialchars($user["height"]); ?>"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Weight (in kg)
                    </label>
                    <input type="number" step="0.1" name="weight"
                           value="<?php echo htmlspecialchars($user["weight"]); ?>"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Body type
                    </label>
                    <select name="body_type"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">--Select--</option>
                        <option value="slim"    <?php if ($user["body_type"] === "slim") echo "selected"; ?>>Slim</option>
                        <option value="average" <?php if ($user["body_type"] === "average") echo "selected"; ?>>Average</option>
                        <option value="plus"    <?php if ($user["body_type"] === "plus") echo "selected"; ?>>Plus</option>
                    </select>
                </div>

                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Save changes
                </button>
            </form>

            <?php if (!empty($message)): ?>
                <p class="mt-3 text-sm text-emerald-600"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <p class="mt-4 text-xs text-slate-500">
                These details are used to adjust your avatar and improve AI recommendations.
            </p>
        </div>
    </div>
</main>

<footer class="border-t border-slate-200 bg-white">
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