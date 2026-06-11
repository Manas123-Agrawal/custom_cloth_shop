<?php
// Customers/ai_chat.php
session_start();
require_once "config.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "reply" => "Please log in to get style recommendations."
    ]);
    exit;
}

$user_id = (int)$_SESSION["user_id"];
$message = trim($_POST["message"] ?? "");

if ($message === "") {
    echo json_encode([
        "reply" => "Tell me a bit about you or the occasion. For example: 'I am a college student' or 'I need a formal outfit for interview'."
    ]);
    exit;
}

// Fetch basic user info (adjust columns if needed)
$user_name = "there";
$body_type = null;

$sqlUser = "SELECT name, body_type FROM users WHERE id = ?";
if ($stmt = mysqli_prepare($conn, $sqlUser)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        if (!empty($row["name"])) {
            $user_name = $row["name"];
        }
        $body_type = $row["body_type"] ?? null;
    }
    mysqli_stmt_close($stmt);
}

// Lowercase message for simple rule checks
$lower = strtolower($message);
$suggestions = [];
$combos = [];

// --- Simple intent detection ---

// College / casual
if (str_contains($lower, "college") || str_contains($lower, "clg") || str_contains($lower, "casual")) {
    $suggestions[] = "For a college student, comfortable casual T-shirts or polo T-shirts with jeans or chinos work really well.";
    $suggestions[] = "You can keep 2–3 basic colours like black, white and navy, and 1–2 brighter colours like red or teal.";
    $combos[] = "Black T-shirt + blue jeans + white sneakers";
    $combos[] = "White T-shirt + black jeans + casual shoes";
}

// Formal / interview / office
if (str_contains($lower, "formal") || str_contains($lower, "interview") || str_contains($lower, "office")) {
    $suggestions[] = "For a formal setting or interview, go for a slim or regular fit formal shirt with well-fitted trousers.";
    $suggestions[] = "Light colours on top and darker trousers look neat and professional.";
    $combos[] = "Light blue shirt + navy trousers + black shoes";
    $combos[] = "White shirt + charcoal trousers + brown belt & shoes";
}

// Party / function / wedding
if (str_contains($lower, "party") || str_contains($lower, "wedding") || str_contains($lower, "function")) {
    $suggestions[] = "For parties or functions, you can try brighter shirts or patterned casual shirts with dark jeans or chinos.";
    $combos[] = "Printed casual shirt + black jeans";
    $combos[] = "Pastel kurta + white churidar for traditional events";
}

// If no specific intent detected, give generic advice
if (empty($suggestions)) {
    $suggestions[] = "Here is a simple rule: keep 2–3 neutral colours (black, white, navy, grey) and 1–2 colours that you like.";
    $suggestions[] = "For daily wear, choose comfortable cotton T-shirts or shirts. For more serious events, go with a plain formal shirt and trousers.";
}

// Simple body type hint (optional)
if ($body_type) {
    $bt = strtolower($body_type);
    if (str_contains($bt, "heavy") || str_contains($bt, "plus") || str_contains($bt, "broad")) {
        $suggestions[] = "Since your body type is on the broader side, avoid very tight fits and very large prints. Solid or small patterns in darker shades are usually more flattering.";
    } elseif (str_contains($bt, "slim") || str_contains($bt, "thin")) {
        $suggestions[] = "With a slimmer body type, you can experiment with slightly fitted shirts and horizontal patterns to add some width visually.";
    }
}

// Try to suggest real products from your database (optional but nice)
$productSnippets = [];

$sqlProd = "SELECT id, name, category, base_color, price 
            FROM products 
            ORDER BY id DESC 
            LIMIT 3";

$resProd = mysqli_query($conn, $sqlProd);
if ($resProd) {
    while ($p = mysqli_fetch_assoc($resProd)) {
        $productSnippets[] = sprintf(
            "%s (Category: %s, Base colour: %s, Approx price: ₹%s)",
            htmlspecialchars($p["name"]),
            htmlspecialchars($p["category"]),
            htmlspecialchars($p["base_color"]),
            htmlspecialchars($p["price"])
        );
    }
}

// Build reply HTML
$replyParts = [];

$replyParts[] = "<p class='text-xs mb-2'>Hi <span class='font-semibold'>" . htmlspecialchars($user_name) . "</span>, here are some quick style suggestions based on what you wrote:</p>";

if (!empty($suggestions)) {
    $replyParts[] = "<ul class='list-disc pl-4 text-xs space-y-1'>";
    foreach ($suggestions as $s) {
        $replyParts[] = "<li>" . htmlspecialchars($s) . "</li>";
    }
    $replyParts[] = "</ul>";
}

if (!empty($combos)) {
    $replyParts[] = "<p class='text-[11px] mt-3 mb-1 font-semibold text-slate-700'>Example outfits:</p>";
    $replyParts[] = "<ul class='list-disc pl-4 text-[11px] space-y-1'>";
    foreach ($combos as $c) {
        $replyParts[] = "<li>" . htmlspecialchars($c) . "</li>";
    }
    $replyParts[] = "</ul>";
}

if (!empty($productSnippets)) {
    $replyParts[] = "<p class='text-[11px] mt-3 mb-1 text-slate-600'>Some items from our collection that might fit this style:</p>";
    $replyParts[] = "<ul class='list-disc pl-4 text-[11px] space-y-1'>";
    foreach ($productSnippets as $pText) {
        $replyParts[] = "<li>" . $pText . "</li>";
    }
    $replyParts[] = "</ul>";
}

$replyHtml = implode("", $replyParts);

echo json_encode([
    "reply" => $replyHtml
]);