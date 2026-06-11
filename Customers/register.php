<?php
require_once "config.php";
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name      = $_POST["name"] ?? "";
    $email     = $_POST["email"] ?? "";
    $pass      = $_POST["password"] ?? "";
    $height    = $_POST["height"] !== "" ? $_POST["height"] : null;
    $weight    = $_POST["weight"] !== "" ? $_POST["weight"] : null;
    $body_type = $_POST["body_type"] !== "" ? $_POST["body_type"] : null;

    if (empty($name) || empty($email) || empty($pass)) {
        $message = "Name, email and password are required.";
    } else {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, height, weight, body_type)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssdds", $name, $email, $hashed_password, $height, $weight, $body_type);
            $exec = mysqli_stmt_execute($stmt);

            if ($exec) {
                $message = "Registration successful. You can now <a href='login.php' class='text-blue-600 underline'>log in</a>.";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "Database error: could not prepare statement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Custom Cloth Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="text-slate-900">
<!-- Background cloth image -->
<div class="min-h-screen bg-cover bg-center"
     style="background-image: url('../images/login_cloth.png');">

    <!-- White transparent overlay so form stays readable -->
    <div class="flex min-h-screen flex-col bg-white/30 backdrop-blur-sm">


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
            <h1 class="text-xl font-semibold mb-1">Register</h1>
            <p class="text-xs text-slate-500 mb-4">
                Create an account and optionally provide body details for better recommendations.
            </p>

            <?php if (!empty($message)): ?>
                <p class="text-sm text-blue-700 mb-3"><?php echo $message; ?></p>
            <?php endif; ?>

            <div class="mx-auto max-w-md">
    <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
        <h1 class="text-2xl font-semibold text-slate-900 mb-2">
            Create an Account
        </h1>
        <p class="text-sm text-slate-600 mb-6">
            Register to customise outfits, view recommendations and manage your avatar.
        </p>

            <form method="post" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                    <input type="text" name="name" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <div class="relative">
    <input type="password" name="password" id="password"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 pr-10 focus:outline-none focus:border-indigo-500"
           placeholder="Enter password" required>

    <span onclick="togglePassword()"
          class="absolute inset-y-0 right-3 flex items-center cursor-pointer text-slate-500">
        👁️
    </span>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>
                </div>

                <hr class="border-slate-200">

                <p class="text-xs text-slate-500"><strong>Body details (optional):</strong></p>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Height (cm)</label>
                    <input type="number" step="0.1" name="height"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Weight (kg)</label>
                    <input type="number" step="0.1" name="weight"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Body type</label>
                    <select name="body_type"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">--Select--</option>
                        <option value="slim">Slim</option>
                        <option value="average">Average</option>
                        <option value="plus">Plus</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Register
                </button>
            </form>
        </div>
    </div>
            <p class="mt-3 text-xs text-slate-600">
                Already have an account?
                <a href="login.php" class="text-blue-600 underline">Login here</a>.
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