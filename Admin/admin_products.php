<?php
require_once "../customers/config.php";
require_once "admin_auth.php"; // admin protection

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_product"])) {
    $name          = trim($_POST["name"] ?? "");
    $category      = trim($_POST["category"] ?? "");
    $base_color    = trim($_POST["base_color"] ?? "");
    $price         = $_POST["price"] ?? "";
    $fabric_opts   = trim($_POST["fabric_options"] ?? "");
    $color_opts    = trim($_POST["color_options"] ?? "");
    $size_opts     = trim($_POST["size_options"] ?? "");
    $image_path    = trim($_POST["image_path"] ?? "");

    if ($name === "" || $category === "" || $base_color === "" || $price === "") {
        $message = "Please fill all required fields (Name, Category, Base colour, Price).";
    } else {
        $sql = "INSERT INTO products (name, category, base_color, price, fabric_options, color_options, size_options, image_path)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sssissss",
                $name,
                $category,
                $base_color,
                $price,
                $fabric_opts,
                $color_opts,
                $size_opts,
                $image_path
            );
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                $message = "Product added successfully.";
            } else {
                $message = "Error adding product.";
            }
        } else {
            $message = "Database error (prepare failed).";
        }
    }
}

// ------------------ Handle Update Product (POST) ------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_product"])) {
    $id            = (int)$_POST["product_id"];
    $name          = trim($_POST["name"] ?? "");
    $category      = trim($_POST["category"] ?? "");
    $base_color    = trim($_POST["base_color"] ?? "");
    $price         = $_POST["price"] ?? "";
    $fabric_opts   = trim($_POST["fabric_options"] ?? "");
    $color_opts    = trim($_POST["color_options"] ?? "");
    $size_opts     = trim($_POST["size_options"] ?? "");
    $image_path    = trim($_POST["image_path"] ?? "");

    if ($name === "" || $category === "" || $base_color === "" || $price === "") {
        $message = "Please fill all required fields for update (Name, Category, Base colour, Price).";
    } else {
        $sql = "UPDATE products
                SET name = ?, category = ?, base_color = ?, price = ?, 
                    fabric_options = ?, color_options = ?, size_options = ?, image_path = ?
                WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sssissssi",
                $name,
                $category,
                $base_color,
                $price,
                $fabric_opts,
                $color_opts,
                $size_opts,
                $image_path,
                $id
            );
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                $message = "Product updated successfully.";
            } else {
                $message = "Error updating product.";
            }
        } else {
            $message = "Database error (prepare failed).";
        }
    }
}

// ------------------ Handle Delete Product (GET) ------------------
if (isset($_GET["delete"])) {
    $pid = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM products WHERE id = $pid");
    header("Location: admin_products.php");
    exit;
}

// ------------------ Handle Edit Product (GET) ------------------
$editProduct = null;
if (isset($_GET["edit"])) {
    $edit_id = (int)$_GET["edit"];
    $resEdit = mysqli_query($conn, "SELECT * FROM products WHERE id = $edit_id");
    $editProduct = mysqli_fetch_assoc($resEdit);
}

// ------------------ Fetch all products ------------------
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

<?php include "admin_navbar.php"; ?>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Page heading with subtle gradient -->
        <div class="mb-6 rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-700 to-sky-600 p-[1px] shadow-md">
            <div class="flex flex-col gap-3 rounded-2xl bg-white/95 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                        Manage Products
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Add, edit, or remove products and configure fabric, colour and size options.
                    </p>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full bg-slate-900 text-slate-100 px-4 py-1.5 text-[11px] shadow-sm">
                    <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Product catalogue</span>
                </div>
            </div>
        </div>

        <!-- Message -->
        <?php if (!empty($message)): ?>
            <div class="mb-4 flex items-start gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-800">
                <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-[11px] font-bold">
                    i
                </span>
                <p class="leading-snug">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Edit Product Form (only if ?edit=ID) -->
        <?php if ($editProduct): ?>
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-5 mb-8">
                <div class="flex flex-col gap-1 mb-4 sm:flex-row sm:items-baseline sm:justify-between">
                    <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                        Edit Product
                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-0.5 text-[11px] font-medium text-indigo-700 border border-indigo-100">
                            ID: <?php echo $editProduct["id"]; ?>
                        </span>
                    </h2>
                    <p class="text-xs text-slate-500">
                        Update product information and available options.
                    </p>
                </div>

                <form method="post" class="grid md:grid-cols-2 gap-4 text-sm">
                    <input type="hidden" name="product_id" value="<?php echo $editProduct["id"]; ?>">

                    <div>
                        <label class="block text-slate-700 mb-1">Name *</label>
                        <input
                            type="text"
                            name="name"
                            required
                            value="<?php echo htmlspecialchars($editProduct["name"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Category *</label>
                        <input
                            type="text"
                            name="category"
                            required
                            value="<?php echo htmlspecialchars($editProduct["category"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Base Colour *</label>
                        <input
                            type="text"
                            name="base_color"
                            required
                            value="<?php echo htmlspecialchars($editProduct["base_color"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Price (₹) *</label>
                        <input
                            type="number"
                            name="price"
                            step="1"
                            min="0"
                            required
                            value="<?php echo htmlspecialchars($editProduct["price"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Fabric Options (comma-separated)</label>
                        <input
                            type="text"
                            name="fabric_options"
                            value="<?php echo htmlspecialchars($editProduct["fabric_options"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        <p class="mt-1 text-[11px] text-slate-400">Example: Cotton, Linen, Silk</p>
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Colour Options (comma-separated)</label>
                        <input
                            type="text"
                            name="color_options"
                            value="<?php echo htmlspecialchars($editProduct["color_options"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        <p class="mt-1 text-[11px] text-slate-400">Example: Black, Navy, White</p>
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Size Options (comma-separated)</label>
                        <input
                            type="text"
                            name="size_options"
                            value="<?php echo htmlspecialchars($editProduct["size_options"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        <p class="mt-1 text-[11px] text-slate-400">Example: S, M, L, XL</p>
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Image Path (optional)</label>
                        <input
                            type="text"
                            name="image_path"
                            value="<?php echo htmlspecialchars($editProduct["image_path"]); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div class="md:col-span-2 flex gap-2 items-center">
                        <button
                            type="submit"
                            name="update_product"
                            class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-600 text-white text-sm font-semibold shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
                        >
                            Update Product
                        </button>
                        <a
                            href="admin_products.php"
                            class="text-xs text-slate-600 hover:text-slate-900 hover:underline"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- Add Product Form -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-5 mb-8">
            <h2 class="text-lg font-semibold mb-3 text-slate-900">
                Add New Product
            </h2>

            <form method="post" class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block text-slate-700 mb-1">Name *</label>
                    <input
                        type="text"
                        name="name"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Category *</label>
                    <input
                        type="text"
                        name="category"
                        required
                        placeholder="Shirt / T-Shirt / Kurta..."
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Base Colour *</label>
                    <input
                        type="text"
                        name="base_color"
                        required
                        placeholder="e.g. Navy"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Price (₹) *</label>
                    <input
                        type="number"
                        name="price"
                        step="1"
                        min="0"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Fabric Options (comma-separated)</label>
                    <input
                        type="text"
                        name="fabric_options"
                        placeholder="Cotton, Linen, Silk"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Colour Options (comma-separated)</label>
                    <input
                        type="text"
                        name="color_options"
                        placeholder="Black, Navy, White"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Size Options (comma-separated)</label>
                    <input
                        type="text"
                        name="size_options"
                        placeholder="S, M, L, XL"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label class="block text-slate-700 mb-1">Image Path (optional)</label>
                    <input
                        type="text"
                        name="image_path"
                        placeholder="images/shirt1.jpg"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div class="md:col-span-2">
                    <button
                        type="submit"
                        name="add_product"
                        class="inline-flex items-center px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1"
                    >
                        Add Product
                    </button>
                </div>
            </form>
        </div>

        <!-- Products List -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
            <h2 class="text-lg font-semibold px-4 pt-3 pb-2 border-b border-slate-200">All Products</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-sky-500 text-white text-[11px] uppercase tracking-wide">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold first:rounded-tl-lg">ID</th>
                            <th class="px-3 py-2 text-left font-semibold">Name</th>
                            <th class="px-3 py-2 text-left font-semibold">Category</th>
                            <th class="px-3 py-2 text-left font-semibold">Base Colour</th>
                            <th class="px-3 py-2 text-left font-semibold">Price</th>
                            <th class="px-3 py-2 text-left font-semibold last:rounded-tr-lg">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px]">
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="odd:bg-slate-50/60 hover:bg-slate-100/80 transition-colors">
                                <td class="px-3 py-2"><?php echo $row["id"]; ?></td>
                                <td class="px-3 py-2 font-medium text-slate-900"><?php echo htmlspecialchars($row["name"]); ?></td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-medium text-indigo-700">
                                        <?php echo htmlspecialchars($row["category"]); ?>
                                    </span>
                                </td>
                                <td class="px-3 py-2">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-block h-4 w-4 rounded-full border border-slate-300"
                                              style="background: <?php echo htmlspecialchars($row["base_color"]); ?>"></span>
                                        <span class="text-slate-800">
                                            <?php echo htmlspecialchars($row["base_color"]); ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                        ₹<?php echo htmlspecialchars($row["price"]); ?>
                                    </span>
                                </td>
                                <td class="px-3 py-2 whitespace-nowrap">
                                    <div class="flex flex-wrap gap-1.5">
                                        <a
                                            href="../customers/product_detail.php?id=<?php echo $row['id']; ?>"
                                            class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[11px] font-medium text-blue-700 hover:bg-blue-100"
                                        >
                                            View
                                        </a>
                                        <a
                                            href="admin_products.php?edit=<?php echo $row['id']; ?>"
                                            class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 hover:bg-emerald-100"
                                        >
                                            Edit
                                        </a>
                                        <a
                                            href="admin_products.php?delete=<?php echo $row['id']; ?>"
                                            onclick="return confirm('Delete this product?');"
                                            class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-700 hover:bg-red-100"
                                        >
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-slate-500 text-sm">
                                No products found.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<footer class="border-t border-slate-200 bg-white mt-8">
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