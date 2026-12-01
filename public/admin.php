<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Ukay Ukay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #f6f1e6;
            --card: #ffffff;
            --ink: #1f1f1f;
            --muted: #6b6b6b;
            --accent: #f2c24d;
            --line: #e9e0cc;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Segoe UI, sans-serif; background: radial-gradient(circle at 10% 0%, #fff8e8 0%, var(--bg) 50%, #efe6d2 100%); color: var(--ink); }
        .topbar {
            position: sticky; top: 0; z-index: 20;
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 28px;
            background: rgba(26, 26, 26, 0.9);
            backdrop-filter: blur(8px);
            color: #fff;
        }
        .topbar a { color: #fff; text-decoration: none; font-weight: 700; font-size: 13px; border: 1px solid rgba(255,255,255,0.25); padding: 7px 12px; border-radius: 20px; }
        .topbar-right { display: flex; gap: 10px; align-items: center; }
        .badge { background: #fff; color: #222; font-size: 12px; font-weight: 700; border-radius: 999px; padding: 5px 10px; }

        .wrap { max-width: 1100px; margin: 28px auto; padding: 0 18px; }
        .title { margin-bottom: 6px; font-size: 30px; letter-spacing: 0.02em; }
        .subtitle { color: var(--muted); margin-bottom: 24px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 20px rgba(58, 46, 25, 0.08);
        }
        .card h3 { margin: 6px 0 10px; font-size: 18px; }
        .card p { color: var(--muted); margin: 0 0 14px; line-height: 1.4; }
        .go {
            display: inline-block;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #1f1f1f;
            color: #1f1f1f;
        }
        .go.primary {
            background: var(--accent);
            border-color: #dbac3c;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 18px;
        }
        .stat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }
        .stat .num { font-size: 24px; font-weight: 800; }
        .stat .lbl { color: var(--muted); font-size: 12px; }
        @media (max-width: 640px) { .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
<body>
    <header class="topbar">
        <div style="font-weight: 800; letter-spacing: 0.06em;">ADMIN PORTAL</div>
        <div class="topbar-right">
            <span id="adminName" class="badge">Admin</span>
            <a href="admin.php">Dashboard</a>
            <a href="admincustomers.php">Customer Records</a>
            <a href="adminproducts.php">Products</a>
            <a href="inventorymanagement.php">Inventory</a>
            <a href="revenue.php">Analytics</a>
            <a href="adminorders.php">Orders</a>
            <a href="adminmessages.php">Messages</a>
            <a href="adminauditlogs.php">Audit Logs</a>
            <a href="#" onclick="logout();return false;">Logout</a>
        </div>
    </header>

    <main class="wrap">
        <h1 class="title">Administration Dashboard</h1>
        <p class="subtitle">Run the store: manage the catalog and inventory, fulfil customer orders, and look after customer accounts.</p>

        <section class="stats">
            <div class="stat">
                <div id="pendingOrderCount" class="num">0</div>
                <div class="lbl">Pending Orders</div>
            </div>
            <div class="stat">
                <div id="customerCount" class="num">0</div>
                <div class="lbl">Customers</div>
            </div>
            <div class="stat">
                <div id="suspendedCount" class="num">0</div>
                <div class="lbl">Suspended Accounts</div>
            </div>
            <div class="stat">
                <div id="newMessageCount" class="num">0</div>
                <div class="lbl">New Messages</div>
            </div>
        </section>

        <section class="grid">
            <article class="card">
                <i class="fa-solid fa-user-shield" style="font-size: 20px;"></i>
                <h3>Customer Account Controls</h3>
                <p>Manage customer records, suspend or reactivate accounts, and review PWD/Senior discount IDs.</p>
                <a class="go" href="admincustomers.php">Open Customer Records</a>
            </article>

            <article class="card">
                <i class="fa-solid fa-shirt" style="font-size: 20px;"></i>
                <h3>Products</h3>
                <p>Add new items, edit details and photos, hide or restore listings, and delete invalid products.</p>
                <a class="go primary" href="adminproducts.php">Open Products</a>
            </article>

            <article class="card">
                <i class="fa-solid fa-box" style="font-size: 20px;"></i>
                <h3>Inventory &amp; Analytics</h3>
                <p>Check stock status across the catalog and see category and sales breakdowns.</p>
                <a class="go" href="inventorymanagement.php">Open Inventory</a>
                <a class="go" href="revenue.php">Open Analytics</a>
            </article>

            <article class="card">
                <i class="fa-solid fa-truck-fast" style="font-size: 20px;"></i>
                <h3>Order Management</h3>
                <p>Monitor every order and move it through packing, shipping and delivery.</p>
                <a class="go" href="adminorders.php">Open Orders</a>
            </article>

            <article class="card">
                <i class="fa-solid fa-envelope-open-text" style="font-size: 20px;"></i>
                <h3>Customer Messages</h3>
                <p>Read and reply to messages sent from the Contact page by guests and customers.</p>
                <a class="go primary" href="adminmessages.php">Open Messages</a>
            </article>

            <article class="card">
                <i class="fa-solid fa-clipboard-list" style="font-size: 20px;"></i>
                <h3>Admin Audit Trail</h3>
                <p>See all tracked admin actions such as product changes, order updates, and account suspensions.</p>
                <a class="go" href="adminauditlogs.php">Open Audit Logs</a>
            </article>
        </section>
    </main>

    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        const adminName = sessionStorage.getItem('currentUserFullName') || 'Administrator';

        if (!token || role !== 'admin') {
            alert('Admin access required.');
            window.location.href = './login.php';
        }

        document.getElementById('adminName').textContent = adminName;

        function authHeader() {
            return { 'Authorization': 'Bearer ' + token };
        }

        function logout() {
            sessionStorage.removeItem('pendingRedirect');
            sessionStorage.clear();
            window.location.replace('./login.php?loggedOut=1');
        }

        async function loadStats() {
            try {
                const res = await fetch('/api/admin/stats', { headers: authHeader() });
                if (!res.ok) throw new Error('stats');
                const st = await res.json();
                document.getElementById('pendingOrderCount').textContent = String(st.pendingOrders ?? 0);
                document.getElementById('customerCount').textContent = String(st.customers ?? 0);
                document.getElementById('suspendedCount').textContent = String(st.suspended ?? 0);
                document.getElementById('newMessageCount').textContent = String(st.newMessages ?? 0);
            } catch (_) {
                ['pendingOrderCount', 'customerCount', 'suspendedCount', 'newMessageCount'].forEach(id => {
                    document.getElementById(id).textContent = '-';
                });
            }
        }

        loadStats();
    </script>
<script src="./js/notifications.js"></script>
</body>
</html>