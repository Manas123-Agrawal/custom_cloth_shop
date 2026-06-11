<?php
session_start();
require_once "../customers/config.php";

$message = "";

// If already logged in as admin, redirect
if (isset($_SESSION["admin_id"])) {
    header("Location: admin_dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";

    if ($email === "" || $pass === "") {
        $message = "Please enter email and password.";
    } else {
        // Look for an admin user
        $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($row && password_verify($pass, $row["password"])) {
            // Set separate admin session
            $_SESSION["admin_id"]   = $row["id"];
            $_SESSION["admin_name"] = $row["name"];

            header("Location: admin_dashboard.php");
            exit;
        } else {
            $message = "Invalid admin credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Custom Cloth Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="text-slate-900">
<!-- Background cloth image -->
<div class="min-h-screen bg-cover bg-center"
     style="background-image: url('../images/login_cloth.png');">

    <!-- Light overlay so content stays readable -->
    <div class="flex min-h-screen flex-col bg-white/30 backdrop-blur-sm">


    <!-- HEADER -->
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="../index.php" class="text-lg font-semibold text-indigo-600">
                Custom Cloth Shop
            </a>
            <span class="text-xs font-medium text-slate-500">
                Admin Panel Login
            </span>
        </div>
    </header>

    <!-- MAIN -->
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-md">
            <div class="rounded-3xl bg-white p-8 shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-slate-900">
        Admin Login
    </h1>

    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 
                 border border-red-200 px-3 py-1 text-[11px] 
                 font-semibold text-red-700">
        <svg xmlns="http://www.w3.org/2000/svg" 
             viewBox="0 0 24 24" 
             fill="currentColor"
             class="w-3.5 h-3.5">
            <path fill-rule="evenodd" 
                  d="M12 2a9.99 9.99 0 00-7.071 2.929A10 10 0 10112 2zm0 13a1 1 0 110 2 
                     1 1 0 010-2zm-1-8h2v6h-2V7z" 
                  clip-rule="evenodd" />
        </svg>
        Admin Only
    </span>
</div>

<p class="text-sm text-slate-600 mb-6">
    Secure access for system administrators.
</p>


                <?php if (!empty($message)): ?>
                    <p class="text-sm text-red-600 mb-3">
                        <?php echo htmlspecialchars($message); ?>
                    </p>
                <?php endif; ?>

                <form method="post" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                        <input type="password" name="password" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <button type="submit"
                            class="w-full inline-flex justify-center items-center px-4 py-2
                                   rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                        Login as Admin
                    </button>
                </form>

                <p class="mt-3 text-xs text-slate-500">
                    Go back to
                    <a href="../index.php" class="text-blue-600 underline">user site</a>.
                </p>
            </div>
        </div>
    </main>

        <!-- FOOTER -->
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

    </div> <!-- inner overlay -->
</div> <!-- background wrapper -->

</body>
</html>