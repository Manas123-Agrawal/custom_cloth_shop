<?php
session_start();
require_once "config.php";

// --- Read filters from query string ---
$search   = $_GET["q"] ?? "";
$category = $_GET["category"] ?? "";

// Get logged-in user's body type (if any)
$user_body_type = null;
if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
    $sqlUser = "SELECT body_type FROM users WHERE id = ?";
    $stmtUser = mysqli_prepare($conn, $sqlUser);
    mysqli_stmt_bind_param($stmtUser, "i", $user_id);
    mysqli_stmt_execute($stmtUser);
    $resultUser = mysqli_stmt_get_result($stmtUser);
    $userRow = mysqli_fetch_assoc($resultUser);
    mysqli_stmt_close($stmtUser);

    if ($userRow) {
        $user_body_type = $userRow["body_type"]; // slim / average / plus / null
    }
}

// --- Build SQL with optional filters ---
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types  = "";

// Search by name
if ($search !== "") {
    $sql      .= " AND name LIKE ?";
    $params[]  = "%" . $search . "%";
    $types    .= "s";
}

// Filter by category
if ($category !== "") {
    $sql      .= " AND category = ?";
    $params[]  = $category;
    $types    .= "s";
}

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Put products into an array
$products = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
mysqli_stmt_close($stmt);

function is_recommended_for_body_type($product, $body_type)
{
    if (!$body_type) return false;

    $colors_string = strtolower($product["color_options"] . "," . $product["base_color"]);

    if ($body_type === "plus") {
        if (str_contains($colors_string, "black") ||
            str_contains($colors_string, "navy") ||
            str_contains($colors_string, "dark blue") ||
            str_contains($colors_string, "blue")) {
            return true;
        }
    } elseif ($body_type === "slim") {
        if (str_contains($colors_string, "red") ||
            str_contains($colors_string, "yellow") ||
            str_contains($colors_string, "white") ||
            str_contains($colors_string, "orange")) {
            return true;
        }
    } elseif ($body_type === "average") {
        if (str_contains($colors_string, "blue") ||
            str_contains($colors_string, "grey") ||
            str_contains($colors_string, "gray") ||
            str_contains($colors_string, "white")) {
            return true;
        }
    }

    return false;
}

// Separate recommended and other products
$recommended_products = [];
$other_products       = [];

if (!empty($products) && $user_body_type) {
    foreach ($products as $p) {
        if (is_recommended_for_body_type($p, $user_body_type)) {
            $recommended_products[] = $p;
        } else {
            $other_products[] = $p;
        }
    }
} else {
    $other_products = $products;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Custom Cloth Shop</title>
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
                   class="hidden sm:block rounded-full px-3 py-1 bg-slate-900 text-slate-50 hover:bg-slate-800">
                    Products
                </a>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="orders.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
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
                <?php else: ?>
                    <a href="login.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                        Login
                    </a>
                    <a href="register.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                        Register
                    </a>
                <?php endif; ?>

                <a href="../admin/admin_login.php"
                   class="rounded-full px-3 py-1 text-xs font-semibold text-slate-900 bg-slate-100 hover:bg-slate-200">
                    Admin
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                <div>
                    <h1 class="text-2xl font-semibold">Browse Products</h1>
                    <?php if (isset($_SESSION["user_id"])): ?>
                        <p class="text-xs text-slate-500 mt-1">
                            Logged in as
                            <span class="font-semibold text-slate-700">
                                <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                            </span>
                            <?php if ($user_body_type): ?>
                                · Body type:
                                <span class="font-semibold">
                                    <?php echo htmlspecialchars(ucfirst($user_body_type)); ?>
                                </span>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Search + Category filter -->
                <form method="get" class="flex flex-wrap items-center gap-2 text-xs">
                    <input
                        type="text"
                        name="q"
                        value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="Search by name..."
                        class="rounded-full border border-slate-300 px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <select
                        name="category"
                        class="rounded-full border border-slate-300 px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">All categories</option>
                        <option value="Shirt"   <?php if ($category === "Shirt") echo "selected"; ?>>Shirt</option>
                        <option value="T-Shirt" <?php if ($category === "T-Shirt") echo "selected"; ?>>T-Shirt</option>
                        <option value="Kurta"   <?php if ($category === "Kurta") echo "selected"; ?>>Kurta</option>
                    </select>
                    <button
                        type="submit"
                        class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-600 text-white font-semibold hover:bg-blue-700"
                    >Search
                    </button>
                    <?php if ($search !== "" || $category !== ""): ?>
                        <a href="products.php"
                           class="text-slate-500 hover:text-slate-700 ml-1">
                            Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if (!isset($_SESSION["user_id"])): ?>
                <div class="mb-4 text-xs text-slate-600 bg-blue-50 border border-blue-100 rounded-lg px-3 py-2">
                    <strong>Tip:</strong> Log in and set your body details in your profile to get AI-based recommendations.
                </div>
            <?php endif; ?>

            <!-- Recommended Section -->
            <?php if (!empty($recommended_products)): ?>
                <h2 class="text-lg font-semibold mt-4 mb-2">Recommended for you (AI-based)</h2>
                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
                    <?php foreach ($recommended_products as $row): ?>
                        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-slate-100 flex flex-col">
                            <?php if (!empty($row["image_path"])): ?>
                                <!-- IMPORTANT: go one level up from /customers to / -->
                                <img src="<?php echo '../' . htmlspecialchars($row["image_path"]); ?>"
                                     class="h-40 w-full object-cover" alt="Product image">
                            <?php endif; ?>
                            <div class="p-3 flex flex-col flex-1">
                                <h3 class="font-semibold text-sm text-slate-900">
                                    <?php echo htmlspecialchars($row["name"]); ?>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    <?php echo htmlspecialchars($row["category"]); ?> ·
                                    Base colour: <?php echo htmlspecialchars($row["base_color"]); ?>
                                </p>
                                <p class="mt-2 font-bold text-slate-900 text-sm">
                                    ₹<?php echo htmlspecialchars($row["price"]); ?>
                                </p>
                                <a href="product_detail.php?id=<?php echo $row['id']; ?>"
                                   class="mt-auto inline-flex justify-center items-center text-xs font-semibold
                                          bg-blue-600 text-white rounded-full px-3 py-1.5 hover:bg-blue-700">
                                    View / Customise
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- All / Other products -->
            <h2 class="text-lg font-semibold mt-4 mb-2">All Products</h2>

            <?php if (!empty($other_products)): ?>
                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php foreach ($other_products as $row): ?>
                        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-slate-100 flex flex-col">
                            <?php if (!empty($row["image_path"])): ?>
                                <img src="<?php echo '../' . htmlspecialchars($row["image_path"]); ?>"
                                     class="h-40 w-full object-cover" alt="Product image">
                            <?php endif; ?>
                            <div class="p-3 flex flex-col flex-1">
                                <h3 class="font-semibold text-sm text-slate-900">
                                    <?php echo htmlspecialchars($row["name"]); ?>
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    <?php echo htmlspecialchars($row["category"]); ?> ·
                                    Base colour: <?php echo htmlspecialchars($row["base_color"]); ?>
                                </p>
                                <p class="mt-2 font-bold text-slate-900 text-sm">
                                    ₹<?php echo htmlspecialchars($row["price"]); ?>
                                </p>
                                <a href="product_detail.php?id=<?php echo $row['id']; ?>"
                                   class="mt-auto inline-flex justify-center items-center text-xs font-semibold
                                          border border-blue-500 text-blue-600 rounded-full px-3 py-1.5 hover:bg-blue-50">
                                    View / Customise
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-sm text-slate-600 mt-2">No products found with this filter.</p>
            <?php endif; ?>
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