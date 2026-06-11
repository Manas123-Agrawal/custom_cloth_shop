<?php
session_start();
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? "";
    $pass  = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row && password_verify($pass, $row["password"])) {
        $_SESSION["user_id"] = $row["id"];
        $_SESSION["user_name"] = $row["name"];
        header("Location: ../index.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Custom Cloth Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="text-slate-900">
<div class="min-h-screen bg-cover bg-center"
     style="background-image: url('../images/login_cloth.png');">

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

            <a href="login.php"
               class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                Login
            </a>

            <a href="register.php"
               class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                Register
            </a>

            <a href="../admin/admin_login.php"
               class="rounded-full px-3 py-1 text-xs font-semibold text-slate-900 bg-slate-100 hover:bg-slate-200">
                Admin
            </a>
        </nav>
    </div>
</header>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-md p-6 border border-slate-200">
            <h1 class="text-xl font-semibold mb-1">Login</h1>
            <p class="text-xs text-slate-500 mb-4">
    Log in to access AI recommendations and your order history.
</p>

            <?php if (!empty($message)): ?>
                <p class="text-sm text-red-600 mb-3"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <div class="relative">
    <input type="password" name="password" id="login_pass"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 pr-10 focus:outline-none focus:border-indigo-500"
           placeholder="Enter password" required>

    <span onclick="toggleLoginPassword()"
          class="absolute inset-y-0 right-3 flex items-center cursor-pointer text-slate-500">
        👁️
    </span>
</div>

<script>
function toggleLoginPassword() {
    const pass = document.getElementById("login_pass");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

                </div>

                <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Login
                </button>
            </form>

            <p class="mt-3 text-xs text-slate-600">
                New user?
                <a href="register.php" class="text-blue-600 underline">Register here</a>.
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
    </div> <!-- inner overlay -->
</div> <!-- background image wrapper -->

</body>
</html>