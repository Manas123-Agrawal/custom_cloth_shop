<?php
session_start();
require_once "customers/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Custom Cloth Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen flex-col">

    <!-- HEADER -->
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <!-- Brand -->
            <a href="index.php" class="text-lg font-semibold text-indigo-600">
                Custom Cloth Shop
            </a>

            <!-- Navigation -->
            <nav class="flex items-center gap-3 text-sm font-medium text-slate-600">
                <a href="index.php"
                   class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                    Home
                </a>

                <a href="customers/products.php"
                   class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                    Products
                </a>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="customers/orders.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                        My Orders
                    </a>
                    <a href="customers/profile.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                        Profile
                    </a>
                    <a href="customers/logout.php"
                       class="hidden sm:block rounded-full px-3 py-1 text-red-600 hover:bg-red-50">
                        Logout
                    </a>
                <?php else: ?>
                    <a href="customers/login.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                        Login
                    </a>
                    <a href="customers/register.php"
                       class="hidden sm:block rounded-full px-3 py-1 hover:text-indigo-600 hover:bg-indigo-50">
                        Register
                    </a>
                <?php endif; ?>

                <!-- Admin link -->
                <a href="admin/admin_login.php"
                   class="rounded-full px-3 py-1 text-xs font-semibold text-slate-900 bg-slate-100 hover:bg-slate-200">
                    Admin
                </a>
            </nav>
        </div>
    </header>

    <!-- MAIN -->
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        <!-- Top section: Hero + How it works card -->
        <div class="grid gap-8 md:grid-cols-[minmax(0,2.1fr)_minmax(0,1fr)] items-stretch">

            <!-- HERO -->
            <section
                class="rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-500 to-sky-500 px-8 py-12 text-white shadow-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-white/80">
                    AI Powered Customizer
                </p>

                <h1 class="mt-4 text-4xl font-bold sm:text-5xl">
                    Design Your Perfect Outfit
                </h1>

                <p class="mt-4 max-w-2xl text-base sm:text-lg text-white/80">
                    AI-powered custom clothing with body-aware recommendations based on your
                    measurements and fit preferences.
                </p>

                <div class="mt-8 flex flex-wrap gap-4 text-sm font-semibold">
                    <a href="customers/products.php"
                       class="rounded-full bg-white px-6 py-3 text-indigo-600 shadow-lg shadow-indigo-400/60">
                        Browse Products
                    </a>

                    <?php if (!isset($_SESSION["user_id"])): ?>
                        <a href="customers/login.php"
                           class="rounded-full border border-white/60 px-6 py-3 text-white/90 hover:bg-white/10">
                            Login
                        </a>
                    <?php else: ?>
                        <a href="customers/profile.php"
                           class="rounded-full border border-white/60 px-6 py-3 text-white/90 hover:bg-white/10">
                            View Profile
                        </a>
                    <?php endif; ?>
                </div>
            </section>

            <!-- How it works -->
            <aside class="bg-white rounded-3xl shadow-sm p-6 border border-slate-200">
                <h2 class="text-base sm:text-lg font-semibold mb-3 text-slate-900">
                    How it works
                </h2>
                <ol class="space-y-2 text-sm text-slate-700 list-decimal list-inside">
                    <li>Register and enter your body details (height, weight, body type).</li>
                    <li>We use these details to understand your body shape and fit preferences.</li>
                    <li>Browse clothes and customise fabric, colour and size.</li>
                    <li>Get AI-based recommendations tailored to your body type.</li>
                </ol>
            </aside>
        </div>

        <!-- Features -->
        <section class="mt-12">
            <h2 class="text-xl font-semibold mb-4 text-slate-900">
                Why this system is different
            </h2>

            <div class="grid gap-4 md:grid-cols-3">
                <article
                    class="h-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="text-3xl">🤖</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">
                        AI Recommendations
                    </h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Suggests products based on your body type and preferred colours using
                        simple, explainable rules.
                    </p>
                </article>

                <article
                    class="h-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="text-3xl">📏</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">
                        Body-aware Fit
                    </h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Uses your height, weight and body type to approximate how items will sit on
                        your frame for better fit choices.
                    </p>
                </article>

                <article
                    class="h-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="text-3xl">🎨</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">
                        Full Customisation
                    </h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Choose fabric, colour and size for each product, and track all your
                        customised orders.
                    </p>
                </article>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 bg-white">
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-4 text-xs text-slate-500 sm:flex-row">
            <p>
                &copy; <?php echo date('Y'); ?> Custom Cloth Shop · Minor Project
            </p>
            <div class="flex items-center gap-4">
                <a href="admin/admin_login.php" class="hover:text-indigo-600">
                    Admin Panel
                </a>
            </div>
        </div>
    </footer>

    <?php if (isset($_SESSION["user_id"])): ?>
        <!-- Floating Style Assistant Chat (only for logged-in users) -->
        <div id="style-assistant-root"
             class="fixed bottom-4 right-4 z-40 text-[13px]">
            <!-- Toggle button -->
            <button id="style-assistant-toggle"
        class="rounded-full bg-indigo-600 text-white px-5 py-2.5 shadow-lg text-xs sm:text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
    <span>Chat with AI Stylist</span>
    <span class="text-base">✨</span>
</button>


            <!-- Chat panel -->
            <div id="style-assistant-panel"
                 class="hidden mt-2 w-72 sm:w-80 rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
                <div class="bg-slate-900 text-white px-3 py-2 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold">Style assistant</p>
                        <p class="text-[10px] text-slate-300">Ask anything about what to wear.</p>
                    </div>
                    <button id="style-assistant-close"
                            class="text-[16px] leading-none text-slate-300 hover:text-white">
                        ×
                    </button>
                </div>

                <div id="style-assistant-messages"
                     class="max-h-64 overflow-y-auto px-3 py-2 bg-slate-50 space-y-2 text-[11px] text-slate-800">
                    <div class="flex">
                        <div class="rounded-2xl rounded-bl-none bg-white border border-slate-200 px-3 py-2 shadow-sm">
                            Hi! I am your style assistant. Tell me about you or the occasion
                            (for example: “I am a college student”, “I need a formal outfit for an interview”),
                            and I will suggest some outfits.
                        </div>
                    </div>
                </div>

                <form id="style-assistant-form"
                      class="border-t border-slate-200 bg-white flex items-center gap-2 px-2 py-2">
                    <input type="text" id="style-assistant-input" name="message"
                           class="flex-1 rounded-full border border-slate-200 px-3 py-1.5 text-[11px] focus:outline-none focus:border-indigo-500"
                           placeholder="Type your question...">
                    <button type="submit"
                            class="rounded-full bg-slate-900 text-white px-3 py-1 text-[11px] font-semibold hover:bg-slate-800">
                        Send
                    </button>
                </form>
            </div>
        </div>

        <script>
            // Toggle open/close
            const saToggle = document.getElementById("style-assistant-toggle");
            const saPanel  = document.getElementById("style-assistant-panel");
            const saClose  = document.getElementById("style-assistant-close");
            const saForm   = document.getElementById("style-assistant-form");
            const saInput  = document.getElementById("style-assistant-input");
            const saMsgs   = document.getElementById("style-assistant-messages");

            if (saToggle && saPanel && saClose && saForm && saInput && saMsgs) {
                saToggle.addEventListener("click", () => {
                    saPanel.classList.toggle("hidden");
                    if (!saPanel.classList.contains("hidden")) {
                        saInput.focus();
                    }
                });

                saClose.addEventListener("click", () => {
                    saPanel.classList.add("hidden");
                });

                saForm.addEventListener("submit", function (e) {
                    e.preventDefault();
                    const text = saInput.value.trim();
                    if (!text) return;

                    // Add user message bubble
                    const userRow = document.createElement("div");
                    userRow.className = "flex justify-end";
                    userRow.innerHTML = `
                        <div class="rounded-2xl rounded-br-none bg-slate-900 text-white px-3 py-2 text-[11px] max-w-[80%]">
                            ${escapeHtml(text)}
                        </div>
                    `;
                    saMsgs.appendChild(userRow);
                    saMsgs.scrollTop = saMsgs.scrollHeight;

                    saInput.value = "";
                    saInput.focus();

                    // Show temporary "thinking..." message
                    const typingRow = document.createElement("div");
                    typingRow.className = "flex mt-1";
                    typingRow.innerHTML = `
                        <div class="rounded-2xl rounded-bl-none bg-white border border-slate-200 px-3 py-2 text-[11px] text-slate-500 italic">
                            Thinking of outfits...
                        </div>
                    `;
                    saMsgs.appendChild(typingRow);
                    saMsgs.scrollTop = saMsgs.scrollHeight;

                    // Send to backend
                    fetch("customers/ai_chat.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "message=" + encodeURIComponent(text)
                    })
                        .then(res => res.json())
                        .then(data => {
                            saMsgs.removeChild(typingRow);

                            const botRow = document.createElement("div");
                            botRow.className = "flex mt-1";
                            botRow.innerHTML = `
                                <div class="rounded-2xl rounded-bl-none bg-white border border-slate-200 px-3 py-2 text-[11px] text-slate-800 shadow-sm max-w-[90%]">
                                    ${data.reply || "Sorry, I could not generate advice this time."}
                                </div>
                            `;
                            saMsgs.appendChild(botRow);
                            saMsgs.scrollTop = saMsgs.scrollHeight;
                        })
                        .catch(() => {
                            saMsgs.removeChild(typingRow);
                            const errorRow = document.createElement("div");
                            errorRow.className = "flex mt-1";
                            errorRow.innerHTML = `
                                <div class="rounded-2xl rounded-bl-none bg-red-50 border border-red-200 px-3 py-2 text-[11px] text-red-700">
                                    Something went wrong while getting style advice. Please try again.
                                </div>
                            `;
                            saMsgs.appendChild(errorRow);
                            saMsgs.scrollTop = saMsgs.scrollHeight;
                        });
                });
            }

            // Small helper to escape HTML
            function escapeHtml(str) {
                return str.replace(/[&<>"']/g, function (m) {
                    return ({
                        "&": "&amp;",
                        "<": "&lt;",
                        ">": "&gt;",
                        '"': "&quot;",
                        "'": "&#39;"
                    })[m] || m;
                });
            }
        </script>
    <?php endif; ?>

</div>
</body>
</html>