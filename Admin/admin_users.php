<?php
require_once "../customers/config.php";
require_once "admin_auth.php"; // protect the page

$info_message = "";

// ---------- Handle body details update ----------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_body"])) {
    $uid       = (int)$_POST["user_id"];
    $height    = $_POST["height"] !== "" ? (float)$_POST["height"] : null;
    $weight    = $_POST["weight"] !== "" ? (float)$_POST["weight"] : null;
    $body_type = $_POST["body_type"] !== "" ? $_POST["body_type"] : null;

    $sql = "UPDATE users SET height = ?, weight = ?, body_type = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ddsi", $height, $weight, $body_type, $uid);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        $info_message = "Body details updated for user ID {$uid}.";
    } else {
        $info_message = "Error updating body details.";
    }
}

// ---------- Handle role update ----------
if (isset($_GET["make_admin"])) {
    $uid = (int)$_GET["make_admin"];
    mysqli_query($conn, "UPDATE users SET role='admin' WHERE id=$uid");
    header("Location: admin_users.php");
    exit;
}

if (isset($_GET["make_user"])) {
    $uid = (int)$_GET["make_user"];
    mysqli_query($conn, "UPDATE users SET role='user' WHERE id=$uid");
    header("Location: admin_users.php");
    exit;
}

// ---------- Handle delete ----------
if (isset($_GET["delete"])) {
    $uid = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM users WHERE id=$uid");
    header("Location: admin_users.php");
    exit;
}

// ---------- If editing a specific user ----------
$editUser = null;
if (isset($_GET["edit"])) {
    $edit_id = (int)$_GET["edit"];
    $resEdit = mysqli_query($conn, "SELECT * FROM users WHERE id = $edit_id");
    $editUser = mysqli_fetch_assoc($resEdit);
}

// ---------- Fetch all users ----------
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

<?php include "admin_navbar.php"; ?>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Page heading -->
        <div class="flex flex-col gap-2 mb-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Manage Users
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    View all registered accounts, edit body details, assign roles, or remove users.
                </p>
            </div>
            <div class="inline-flex items-center gap-2 rounded-full bg-slate-900 text-slate-100 px-4 py-1.5 text-[11px] shadow-sm">
                <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>User management console</span>
            </div>
        </div>

        <!-- Info message -->
        <?php if (!empty($info_message)): ?>
            <div class="mb-4 flex items-start gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-800">
                <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-[11px] font-bold">
                    i
                </span>
                <p class="leading-snug">
                    <?php echo htmlspecialchars($info_message); ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Edit body details form (only when ?edit=ID is set) -->
        <?php if ($editUser): ?>
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-5 mb-8">
                <div class="flex flex-col gap-1 mb-4 sm:flex-row sm:items-baseline sm:justify-between">
                    <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                        Edit Body Details
                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-0.5 text-[11px] font-medium text-indigo-700 border border-indigo-100">
                            ID: <?php echo $editUser["id"]; ?>
                        </span>
                    </h2>
                    <p class="text-xs text-slate-500">
                        <?php echo htmlspecialchars($editUser["name"]); ?>
                        · Role:
                        <span class="font-medium">
                            <?php echo htmlspecialchars($editUser["role"] ?? "user"); ?>
                        </span>
                    </p>
                </div>

                <form method="post" class="grid md:grid-cols-4 gap-4 text-sm">
                    <input type="hidden" name="user_id" value="<?php echo $editUser["id"]; ?>">

                    <div>
                        <label class="block text-slate-700 mb-1">Height (cm)</label>
                        <input
                            type="number"
                            step="0.1"
                            name="height"
                            value="<?php echo htmlspecialchars($editUser["height"] ?? ""); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        <p class="mt-1 text-[11px] text-slate-400">Optional – used to suggest better fits.</p>
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Weight (kg)</label>
                        <input
                            type="number"
                            step="0.1"
                            name="weight"
                            value="<?php echo htmlspecialchars($editUser["weight"] ?? ""); ?>"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        <p class="mt-1 text-[11px] text-slate-400">Optional – helps with custom sizing.</p>
                    </div>

                    <div>
                        <label class="block text-slate-700 mb-1">Body Type</label>
                        <select
                            name="body_type"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm
                                   bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="">--Select--</option>
                            <option value="slim"
                                <?php if (($editUser["body_type"] ?? "") === "slim") echo "selected"; ?>>
                                Slim
                            </option>
                            <option value="average"
                                <?php if (($editUser["body_type"] ?? "") === "average") echo "selected"; ?>>
                                Average
                            </option>
                            <option value="plus"
                                <?php if (($editUser["body_type"] ?? "") === "plus") echo "selected"; ?>>
                                Plus
                            </option>
                        </select>
                        <p class="mt-1 text-[11px] text-slate-400">For better product recommendations.</p>
                    </div>

                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            name="update_body"
                            class="inline-flex items-center px-4 py-2 rounded-full bg-blue-600
                                   text-white text-sm font-semibold shadow-sm hover:bg-blue-700
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1"
                        >
                            Save changes
                        </button>
                        <a
                            href="admin_users.php"
                            class="text-xs text-slate-600 hover:text-slate-900 hover:underline"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- Users table -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="text-xs text-slate-500">
                    All registered users (admins + customers)
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-sky-500 text-white">
                        <tr class="text-[11px] uppercase tracking-wide">
                            <th class="px-3 py-2 text-left font-medium">ID</th>
                            <th class="px-3 py-2 text-left font-medium">Name</th>
                            <th class="px-3 py-2 text-left font-medium">Email</th>
                            <th class="px-3 py-2 text-left font-medium">Role</th>
                            <th class="px-3 py-2 text-left font-medium">Height</th>
                            <th class="px-3 py-2 text-left font-medium">Weight</th>
                            <th class="px-3 py-2 text-left font-medium">Body Type</th>
                            <th class="px-3 py-2 text-left font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-[11px]">
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="border-t border-slate-100 odd:bg-slate-50 hover:bg-slate-100/70 transition-colors">
                                <td class="px-3 py-2 align-top text-slate-500">
                                    #<?php echo $row["id"]; ?>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <div class="font-semibold text-slate-900">
                                        <?php echo htmlspecialchars($row["name"]); ?>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        User since:
                                        <?php
                                        // If you have created_at column, you can echo it here.
                                        ?>
                                    </div>
                                </td>
                                <td class="px-3 py-2 align-top text-slate-700">
                                    <?php echo htmlspecialchars($row["email"]); ?>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium
                                        <?php echo ($row["role"] === "admin")
                                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                            : 'bg-slate-50 text-slate-700 border border-slate-200'; ?>">
                                        <?php echo htmlspecialchars($row["role"] ?? "user"); ?>
                                    </span>
                                </td>
                                <td class="px-3 py-2 align-top text-slate-700">
                                    <?php echo htmlspecialchars($row["height"] ?? ""); ?>
                                </td>
                                <td class="px-3 py-2 align-top text-slate-700">
                                    <?php echo htmlspecialchars($row["weight"] ?? ""); ?>
                                </td>
                                <td class="px-3 py-2 align-top text-slate-700">
                                    <?php echo htmlspecialchars($row["body_type"] ?? ""); ?>
                                </td>
                                <td class="px-3 py-2 align-top whitespace-nowrap">
                                    <div class="flex flex-wrap gap-1.5">

                                        <?php if (($row["role"] ?? "user") === "user"): ?>
                                            <a
                                                href="admin_users.php?make_admin=<?php echo $row['id']; ?>"
                                                class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50
                                                       px-2.5 py-0.5 text-[11px] font-medium text-blue-700
                                                       hover:bg-blue-100"
                                            >
                                                Make Admin
                                            </a>
                                        <?php else: ?>
                                            <a
                                                href="admin_users.php?make_user=<?php echo $row['id']; ?>"
                                                class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50
                                                       px-2.5 py-0.5 text-[11px] font-medium text-amber-700
                                                       hover:bg-amber-100"
                                            >
                                                Make User
                                            </a>
                                        <?php endif; ?>

                                        <a
                                            href="admin_users.php?edit=<?php echo $row['id']; ?>"
                                            class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50
                                                   px-2.5 py-0.5 text-[11px] font-medium text-emerald-700
                                                   hover:bg-emerald-100"
                                        >
                                            Edit Body
                                        </a>

                                        <a
                                            href="admin_users.php?delete=<?php echo $row['id']; ?>"
                                            onclick="return confirm('Delete this user?');"
                                            class="inline-flex items-center rounded-full border border-red-200 bg-red-50
                                                   px-2.5 py-0.5 text-[11px] font-medium text-red-700
                                                   hover:bg-red-100"
                                        >
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-3 py-6 text-center text-slate-500 text-sm">
                                No users found.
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