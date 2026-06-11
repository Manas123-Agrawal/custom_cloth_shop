<?php
session_start();
require_once "config.php";
require_once "custom_price.php";

if (!isset($_GET["id"])) {
    die("Product ID not provided.");
}

$product_id = (int) $_GET["id"];

// Fetch product
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    die("Product not found.");
}

// Basic options from product row
$fabrics = array_filter(array_map('trim', explode(",", $product["fabric_options"] ?? "")));
if (empty($fabrics)) {
    $fabrics = ["Cotton", "Silk", "Linen"];
}

$sizes = ["S", "M", "L", "XL", "XXL"];

$pocket_options = [
    "none"  => "No pocket",
    "left"  => "Left chest pocket",
    "right" => "Right chest pocket",
    "both"  => "Both sides",
];

$logo_options = [
    "none"         => "No logo",
    "chest_left"   => "Left chest",
    "chest_right"  => "Right chest",
    "sleeve_left"  => "Left sleeve",
    "sleeve_right" => "Right sleeve",
];

$summary = "";
$final_price = null;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sel_fabric = $_POST["fabric"] ?? "";
    $sel_color  = $_POST["color"] ?? "";
    $sel_size   = $_POST["size"] ?? "";
    $sel_pocket = $_POST["pocket"] ?? "none";
    $sel_logo   = $_POST["logo_position"] ?? "none";

    $final_price = calculate_custom_price($product["price"], $sel_fabric, $sel_size, $sel_pocket, $sel_logo);

    // Save last outfit for avatar (harmless even if avatar feature removed)
    $_SESSION["last_outfit"] = [
        "product_id"   => $product_id,
        "product_name" => $product["name"],
        "fabric"       => $sel_fabric,
        "color"        => $sel_color,
        "size"         => $sel_size,
        "pocket"       => $sel_pocket,
        "logo"         => $sel_logo,
        "final_price"  => $final_price,
    ];

    // If "Place Order" button clicked
    if (isset($_POST["order"])) {
        if (!isset($_SESSION["user_id"])) {
            $summary .= "<br><br><strong>You must be logged in to place an order.</strong>";
        } else {
            $user_id = $_SESSION["user_id"];

            $sqlOrder = "INSERT INTO orders 
                (user_id, product_id, chosen_fabric, chosen_color, chosen_size, pocket, logo_position, final_price)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtOrder = mysqli_prepare($conn, $sqlOrder);
            mysqli_stmt_bind_param(
                $stmtOrder,
                "iisssssd",
                $user_id,
                $product_id,
                $sel_fabric,
                $sel_color,
                $sel_size,
                $sel_pocket,
                $sel_logo,
                $final_price
            );
            mysqli_stmt_execute($stmtOrder);
            mysqli_stmt_close($stmtOrder);

            $summary = "Order placed successfully! Your custom outfit details have been saved.";
        }
    } else {
        $summary = "Preview updated. If you are satisfied, click 'Place order' to confirm.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product["name"]); ?> - Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

    <!-- TOP NAV (styled similar to CustomFit AI) -->
    <header class="border-b border-slate-200 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-2xl bg-indigo-600 text-xs font-bold text-white">
                    CF
                </div>
                <a href="../index.php" class="text-lg font-semibold tracking-tight text-slate-900">
                    Custom Cloth <span class="text-indigo-600">Shop</span>
                </a>
            </div>

            <nav class="hidden md:flex items-center gap-2 text-sm font-medium text-slate-600">
                <a href="../index.php"
                   class="rounded-full px-3 py-1 hover:bg-slate-100 hover:text-indigo-600">
                    Home
                </a>
                <a href="products.php"
                   class="rounded-full px-3 py-1 bg-slate-900 text-slate-50 hover:bg-slate-800">
                    Customizer
                </a>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="orders.php"
                       class="rounded-full px-3 py-1 hover:bg-slate-100 hover:text-indigo-600">
                        My Orders
                    </a>
                    <a href="profile.php"
                       class="rounded-full px-3 py-1 hover:bg-slate-100 hover:text-indigo-600">
                        Account
                    </a>
                <?php endif; ?>

                <a href="../admin/admin_login.php"
                   class="rounded-full px-3 py-1 hover:bg-slate-100 hover:text-indigo-600">
                    Admin
                </a>
            </nav>

            <div class="flex items-center gap-2 text-sm font-medium">
                <?php if (!isset($_SESSION["user_id"])): ?>
                    <a href="login.php"
                       class="rounded-full px-3 py-1 text-slate-700 hover:bg-slate-100">
                        Log in
                    </a>
                    <a href="register.php"
                       class="rounded-full px-4 py-1.5 bg-indigo-600 text-white hover:bg-indigo-700">
                        Sign up
                    </a>
                <?php else: ?>
                    <a href="logout.php"
                       class="rounded-full px-3 py-1 text-red-600 hover:bg-red-50">
                        Logout
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1">
        <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8">

            <!-- Back link -->
            <a href="products.php" class="text-xs text-indigo-600 hover:underline">&larr; Back to catalog</a>

            <!-- Page heading + estimated price -->
            <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-indigo-500">
                        Custom shirt
                    </p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">
                        Design your own shirt
                    </h1>
                    <p class="mt-2 max-w-xl text-sm text-slate-500">
                        Choose fabric, size, colour, pocket and logo position. The preview and price update live
                        before you place the order.
                    </p>
                </div>

                <!-- Estimated price card (uses same JS price) -->
                <div class="flex w-full items-center justify-end sm:w-auto">
                    <div class="rounded-2xl border border-slate-200 bg-white px-5 py-3 shadow-sm">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">
                            Estimated price
                        </p>
                        <p id="finalPriceHeader"
                           class="mt-1 text-2xl font-semibold text-indigo-600">
                            ₹<?php echo (int)$product["price"]; ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Main two-column layout -->
            <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">

                <!-- LEFT: Live preview + basic info -->
                <section
                    class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm">
                    <p class="text-sm font-semibold text-slate-800">
                        Live shirt preview
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Real-time snapshot of your selections. Colour and options are stored with your order.
                    </p>

                    <div class="mt-6 flex items-center justify-center">
                        <div
                            class="flex h-80 w-full max-w-md items-center justify-center rounded-3xl bg-slate-50 border border-dashed border-slate-200">
                            <?php if (!empty($product["image_path"])): ?>
                                <img src="<?php echo '../' . htmlspecialchars($product["image_path"]); ?>"
                                     alt="Product Image"
                                     class="h-64 object-contain drop-shadow-sm">
                            <?php else: ?>
                                <span class="text-xs text-slate-400">
                                    Product preview image not available
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 text-xs text-slate-600 sm:grid-cols-3">
                        <div>
                            <p class="font-semibold text-slate-800">Product</p>
                            <p class="mt-1 text-slate-600">
                                <?php echo htmlspecialchars($product["name"]); ?>
                            </p>
                            <p class="mt-1">
                                Category:
                                <span class="font-semibold text-slate-800">
                                    <?php echo htmlspecialchars($product["category"]); ?>
                                </span>
                            </p>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Base details</p>
                            <p class="mt-1">
                                Base colour:
                                <span class="font-semibold text-slate-800">
                                    <?php echo htmlspecialchars($product["base_color"]); ?>
                                </span>
                            </p>
                            <p class="mt-1">
                                Base price:
                                <span class="font-semibold text-slate-900">
                                    ₹<?php echo htmlspecialchars($product["price"]); ?>
                                </span>
                            </p>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">Pricing note</p>
                            <p class="mt-1">
                                Fabric, size, pocket and logo add-ons adjust this base price.
                                Everything is stored safely in your order record.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- RIGHT: Customisation form -->
                <section
                    class="relative rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Shirt options
                        </h2>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-medium text-slate-600">
                            Step 2 of 2 · Customise
                        </span>
                    </div>

                    <form method="post" class="mt-5 space-y-4">

                        <!-- Fabric -->
                        <div>
                            <label for="fabricSelect"
                                   class="block text-sm font-medium text-slate-700 mb-1">
                                Fabric
                            </label>
                            <select id="fabricSelect" name="fabric" required
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <?php foreach ($fabrics as $f): ?>
                                    <option value="<?php echo htmlspecialchars($f); ?>">
                                        <?php echo htmlspecialchars($f); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="mt-1 text-[11px] text-slate-500">
                                Standard cotton uses base price. Silk and linen add a small premium.
                            </p>
                        </div>

                        <!-- Colour picker -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Colour
                            </label>
                            <div class="flex items-center gap-3">
                                <input
                                    type="color"
                                    name="color"
                                    value="#000000"
                                    required
                                    class="h-10 w-16 cursor-pointer rounded border border-slate-300 bg-white"
                                >
                                <p class="text-[11px] text-slate-500">
                                    Pick any colour. The exact HEX code is saved with your order.
                                </p>
                            </div>
                        </div>

                        <!-- Size -->
                        <div>
                            <label for="sizeSelect"
                                   class="block text-sm font-medium text-slate-700 mb-1">
                                Size
                            </label>
                            <select id="sizeSelect" name="size" required
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <?php foreach ($sizes as $s): ?>
                                    <option value="<?php echo htmlspecialchars($s); ?>">
                                        <?php echo htmlspecialchars($s); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="mt-1 text-[11px] text-slate-500">
                                Size cost: S/XS = base, M = +₹50, L = +₹100, XL = +₹150, XXL = +₹200.
                            </p>
                        </div>

                        <!-- Pocket -->
                        <div>
                            <label for="pocketSelect"
                                   class="block text-sm font-medium text-slate-700 mb-1">
                                Pocket
                            </label>
                            <select id="pocketSelect" name="pocket"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <?php foreach ($pocket_options as $value => $label): ?>
                                    <option value="<?php echo htmlspecialchars($value); ?>">
                                        <?php echo htmlspecialchars($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="mt-1 text-[11px] text-slate-500">
                                Any pocket selection adds ₹50 to the base price.
                            </p>
                        </div>

                        <!-- Logo -->
                        <div>
                            <label for="logoSelect"
                                   class="block text-sm font-medium text-slate-700 mb-1">
                                Logo position
                            </label>
                            <select id="logoSelect" name="logo_position"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <?php foreach ($logo_options as $value => $label): ?>
                                    <option value="<?php echo htmlspecialchars($value); ?>">
                                        <?php echo htmlspecialchars($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="mt-1 text-[11px] text-slate-500">
                                Any logo placement adds ₹100 for printing.
                            </p>
                        </div>

                        <!-- LIVE PRICE BOX -->
                        <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-xs">
                            <p class="font-semibold text-slate-800">
                                Price breakdown
                            </p>
                            <ul id="priceBreakdown" class="mt-1 space-y-0.5">
                                <!-- Filled by JS -->
                            </ul>
                            <p class="mt-2 text-sm font-semibold text-slate-900">
                                Final price:
                                <span id="finalPriceSpan"></span>
                            </p>
                        </div>

                        <!-- Buttons -->
                        <div class="mt-5 flex flex-wrap gap-3">
                            <button type="submit" name="preview"
                                    class="inline-flex items-center rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Update preview
                            </button>
                            <button type="submit" name="order"
                                    class="inline-flex items-center rounded-full bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                Place order
                            </button>
                        </div>
                    </form>

                    <?php if (!empty($summary)): ?>
                        <div
                            class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-800">
                            <?php echo $summary; ?>

                            <?php if (isset($final_price)): ?>
                                <p class="mt-2 font-bold text-green-700">
                                    Final Price (stored in order): ₹<?php echo htmlspecialchars($final_price); ?>
                                </p>
                            <?php endif; ?>

                            <p class="mt-1 text-[11px] text-slate-500">
                                These selections and the final price are stored with your order details.
                            </p>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const basePrice = <?php echo (int)$product["price"]; ?>;

    const fabricSelect = document.getElementById('fabricSelect');
    const sizeSelect   = document.getElementById('sizeSelect');
    const pocketSelect = document.getElementById('pocketSelect');
    const logoSelect   = document.getElementById('logoSelect');

    const finalPriceSpan   = document.getElementById('finalPriceSpan');
    const finalPriceHeader = document.getElementById('finalPriceHeader');
    const breakdownList    = document.getElementById('priceBreakdown');

    function calculateJsPrice() {
        let price = basePrice;
        const breakdown = [];

        breakdown.push('Base price: ₹' + basePrice);

        // Fabric pricing
        const fabric = (fabricSelect.value || '').toLowerCase();
        if (fabric.includes('silk')) {
            price += 300;
            breakdown.push('Silk fabric: +₹300');
        } else if (fabric.includes('linen')) {
            price += 150;
            breakdown.push('Linen fabric: +₹150');
        }

        // Size pricing
        const size = (sizeSelect.value || '').toLowerCase();
        const sizeSteps = {
            xs: 0,
            s: 0,
            m: 1,
            l: 2,
            xl: 3,
            xxl: 4,
        };
        if (Object.prototype.hasOwnProperty.call(sizeSteps, size)) {
            const extra = sizeSteps[size] * 50;
            if (extra > 0) {
                price += extra;
                breakdown.push('Size adjustment: +₹' + extra);
            }
        }

        // Pocket pricing
        const pocket = pocketSelect.value || 'none';
        if (pocket !== 'none') {
            price += 50;
            breakdown.push('Extra pocket: +₹50');
        }

        // Logo pricing
        const logo = logoSelect.value || 'none';
        if (logo !== 'none') {
            price += 100;
            breakdown.push('Logo printing: +₹100');
        }

        // Render breakdown
        breakdownList.innerHTML = '';
        breakdown.forEach(text => {
            const li = document.createElement('li');
            li.textContent = text;
            li.className = 'text-slate-700';
            breakdownList.appendChild(li);
        });

        const priceText = '₹' + price;
        if (finalPriceSpan) {
            finalPriceSpan.textContent = priceText;
        }
        if (finalPriceHeader) {
            finalPriceHeader.textContent = priceText;
        }
    }

    if (fabricSelect) fabricSelect.addEventListener('change', calculateJsPrice);
    if (sizeSelect)   sizeSelect.addEventListener('change', calculateJsPrice);
    if (pocketSelect) pocketSelect.addEventListener('change', calculateJsPrice);
    if (logoSelect)   logoSelect.addEventListener('change', calculateJsPrice);

    // Initial calculation on page load
    calculateJsPrice();
});
</script>

</body>
</html>