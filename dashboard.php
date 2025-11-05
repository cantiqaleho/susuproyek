<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard — Larizzz</title>

    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root{ --poppins:'Poppins',sans-serif; --lato:'Lato',sans-serif; --light:#ffffff; --blue:#3C91E6; --light-blue:#CFE8FF; --grey:#f8f7f7; --dark-grey:#AAAAAA; --dark:#342E37; --red:#DB504A; --yellow:#FFCE26; --orange:#FD7238; --light-orange:#FFE0D3; }

        *{box-sizing:border-box}
        body{font-family:var(--poppins);background:var(--grey);margin:0;color:var(--dark);}

        /* --- Topbar (copied / simplified from index.html) --- */
        :root { --nav-h: 64px; }
        .topbar{
          position:fixed; top:12px; left:50%; transform:translateX(-50%);
          height:var(--nav-h); min-width:360px; max-width:calc(100% - 32px);
          display:flex; justify-content:center; align-items:center;
          background:rgba(255,255,255,0.95); backdrop-filter:blur(6px);
          border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.08);
          gap:8px; padding:6px 12px; z-index:1200; transition:transform .18s,box-shadow .18s;
        }
        .topbar.scrolled{ transform:translateX(-50%) translateY(-4px) scale(.995); box-shadow:0 10px 30px rgba(0,0,0,0.12); }
        .nav-icons{ display:flex; gap:10px; align-items:center; }
        .nav-btn{ width:48px; height:48px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; color:#4b4b4b; background:transparent; border:none; cursor:pointer; transition: background .18s, color .18s, transform .12s; }
        .nav-btn:hover{ background: rgba(79,162,101,0.08); transform: translateY(-2px); }
        .nav-btn svg{ width:22px; height:22px; display:block; }
        .nav-btn.d-none{ display:none !important; }
        .profile-menu{ position:fixed; top:calc(var(--nav-h) + 20px); right:18px; min-width:160px; background:#fff; border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,0.12); padding:8px; z-index:1300; display:none; }
        .profile-menu .pm-item{ padding:8px 10px; font-weight:600; color:#333; cursor:pointer; border-radius:6px; }
        .profile-menu .pm-item:hover{ background:#f5f5f5; }

        /* --- Sidebar & content (existing) --- */
        #sidebar{ position:fixed; top:0; left:0; width:280px; height:100%; background:var(--light); z-index:200; font-family:var(--lato); transition:.3s; overflow-x:hidden; }
        #sidebar.hide{ width:60px; }
        #sidebar .brand{ font-size:24px; font-weight:700; height:56px; display:flex; align-items:center; color:var(--blue); padding:12px; }
        #sidebar .side-menu{ width:100%; margin-top:24px; padding-left:6px; }
        #sidebar .side-menu li{ height:48px; margin-bottom:6px; border-radius:48px 0 0 48px; }
        #sidebar .side-menu li a{ display:flex; align-items:center; gap:12px; color:var(--dark); padding:10px 12px; border-radius:48px; }
        #sidebar .side-menu li.active{ background:var(--grey); }
        #content{ position:relative; width:calc(100% - 280px); left:280px; transition:.3s ease; }
        #sidebar.hide ~ #content{ width:calc(100% - 60px); left:60px; }

        /* navbar inside content */
        #content nav{ height:56px; background:var(--light); padding:0 24px; display:flex; align-items:center; gap:16px; position:sticky; top:0; z-index:100; }
        #content nav .bx.bx-menu{ cursor:pointer; color:var(--dark); }

        /* main */
        main{ padding:28px 24px 80px; font-family:var(--poppins); min-height:100vh; background:transparent; }
        .head-title{ display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
        .head-title h1{ font-size:28px; margin:0; color:var(--dark); }

        .box-info{ display:grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap:20px; margin-top:20px; }
        .box-info li{ background:var(--light); padding:18px; border-radius:14px; display:flex; gap:16px; align-items:center; }
        .box-info li .bx{ width:64px; height:64px; display:flex; justify-content:center; align-items:center; font-size:28px; border-radius:10px; }
        .box-info li .text h3{ margin:0; font-size:20px; }

        .table-data{ margin-top:24px; display:block; }
        table{ width:100%; border-collapse:collapse; background:var(--light); border-radius:12px; overflow:hidden; }
        th, td{ padding:12px 14px; text-align:left; border-bottom:1px solid #f1f1f4; }
        .table-actions{ display:flex; gap:8px; align-items:center; }
        .btn-delete{ background:#ef5350; color:#fff; border:0; padding:8px 10px; border-radius:8px; cursor:pointer; }

        /* responsive tweaks */
        @media (max-width:768px){ #sidebar{ width:200px; } #content{ left:200px; width:calc(100% - 200px);} }
        @media (max-width:576px){ #content nav form .form-input input{ display:none; } .box-info{ grid-template-columns:1fr; } table{ font-size:13px; } .topbar{ min-width:200px } }
    </style>
</head>
<body>
    <!-- topbar (same style as index) -->
    <nav class="topbar" role="navigation" aria-label="Primary">
        <div class="nav-icons" role="menubar">
            <button class="nav-btn" id="nav-home" title="Home" aria-label="Home" onclick="window.location.href='index.html'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 10.5L12 4l9 6.5V20a1 1 0 0 1-1 1h-5V13H9v8H4a1 1 0 0 1-1-1z"/></svg>
            </button>

            <button class="nav-btn" id="nav-dashboard" title="Dashboard" aria-label="Dashboard" onclick="window.location.href='dashboard.php'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
            </button>

            <!-- profile (shown when logged in) -->
            <button class="nav-btn d-none" id="nav-profile" title="Profile" aria-label="Profile" onclick="openProfileMenu(event)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="8" r="4"/></svg>
            </button>

            <!-- fallback login/signup (hidden for admin) -->
            <button class="nav-btn d-none" id="nav-signup" title="Sign up" aria-label="Sign up" onclick="window.location.href='signup.html'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
            </button>
            <button class="nav-btn d-none" id="nav-login" title="Log in" aria-label="Log in" onclick="window.location.href='login.html'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17L15 12 10 7"/></svg>
            </button>
        </div>
    </nav>

    <!-- profile menu -->
    <div id="profileMenu" class="profile-menu" aria-hidden="true">
        <div id="pmName" style="padding:6px 10px; color:#666; font-size:13px;">Account</div>
        <div class="pm-item" onclick="goToAccount()">Dashboard</div>
        <div class="pm-item" onclick="logout()">Logout</div>
    </div>

    <!-- SIDEBAR -->
    <section id="sidebar">
        <a href="dashboard.php" class="brand"><img src="assets/logo.jpg" alt="logo" height="56"></a>
        <ul class="side-menu top">
            <li class="active"><a href="dashboard.php"><i class='bx bxs-dashboard'></i><span class="text">Dashboard</span></a></li>
        </ul>
        <ul class="side-menu">
            <li><a href="#" class="logout" onclick="logout();"><i class='bx bxs-log-out-circle'></i><span class="text">Logout</span></a></li>
        </ul>
    </section>

    <!-- CONTENT -->
    <section id="content">
        <nav>
            <i class='bx bx-menu' onclick="document.getElementById('sidebar').classList.toggle('hide')"></i>
            <form style="margin-left:12px; flex:1;"><div class="form-input" style="display:flex;align-items:center"><input placeholder="Search..." style="padding:8px 12px;border-radius:20px;border:1px solid #eaeaea;width:320px;"></div></form>
            <div class="notification" style="position:relative"><i class='bx bx-bell'></i><span class="num" style="display:none">0</span></div>
            <div class="profile" style="margin-left:12px"><img src="assets/logo.jpg" alt="admin" id="topProfileImg"></div>
        </nav>

        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Dashboard</h1>
                    <ul class="breadcrumb" style="display:flex;gap:8px;padding:0;margin:6px 0 0;color:var(--dark-grey)"><li>Home</li><li>&rsaquo;</li><li style="color:var(--blue)">Dashboard</li></ul>
                </div>
            </div>

            <!-- PHP: fetch orders + compute stats -->
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "larizzz_db";

            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) { die("<p style='color:#900'>DB connection failed.</p>"); }

            // handle delete
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
              $delete_id = intval($_POST['delete_id']);
              $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
              $stmt->bind_param("i", $delete_id);
              $stmt->execute();
              $stmt->close();
              header("Location: " . $_SERVER['PHP_SELF']);
              exit;
            }

            // orders list
            $ordersResult = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 200");
            $orders_count = $ordersResult ? $ordersResult->num_rows : 0;

            // total sales
            $totalSalesRow = $conn->query("SELECT SUM(card_total) as total FROM orders");
            $total_sales = 0;
            if ($totalSalesRow && $row = $totalSalesRow->fetch_assoc()) { $total_sales = floatval($row['total']); }

            // visitors (distinct phone numbers as proxy)
            $visRow = $conn->query("SELECT COUNT(DISTINCT nomor) AS visitors FROM orders");
            $visitors = 0;
            if ($visRow && $r = $visRow->fetch_assoc()) { $visitors = intval($r['visitors']); }
            ?>

            <ul class="box-info" aria-hidden="false">
                <li><i class='bx bxs-calendar-check' style="background:var(--light-blue);color:var(--blue)"></i>
                    <span class="text"><h3><?= intval($orders_count) ?></h3><p>Recent Orders</p></span></li>

                <li><i class='bx bxs-group' style="background:var(--light-yellow);color:var(--yellow)"></i>
                    <span class="text"><h3><?= intval($visitors) ?></h3><p>Visitors (distinct)</p></span></li>

                <li><i class='bx bxs-dollar-circle' style="background:var(--light-orange);color:var(--orange)"></i>
                    <span class="text"><h3>Rp <?= number_format($total_sales,0,',','.') ?></h3><p>Total Sales</p></span></li>
            </ul>

            <div class="table-data">
                <div class="order">
                    <div class="head" style="margin-top:18px; margin-bottom:12px; display:flex;align-items:center;justify-content:space-between">
                        <h3>Recent Orders</h3>
                        <div><small style="color:var(--dark-grey)">Showing latest orders</small></div>
                    </div>

                    <div style="overflow-x:auto; background:transparent; padding-bottom:18px">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>WhatsApp</th>
                                    <th>Address</th>
                                    <th>Delivery</th>
                                    <th>Total</th>
                                    <th>Cart Details</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($ordersResult && $ordersResult->num_rows > 0): ?>
                                    <?php while ($row = $ordersResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= intval($row['id']) ?></td>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['nomor']) ?></td>
                                            <td style="max-width:220px;word-wrap:break-word"><?= htmlspecialchars($row['alamat']) ?></td>
                                            <td><?= htmlspecialchars($row['delivery']) ?></td>
                                            <td><strong>Rp <?= number_format(floatval($row['card_total']),0,',','.') ?></strong></td>
                                            <td>
                                                <?php
                                                    $cart = json_decode($row['cart_data'], true);
                                                    if ($cart && is_array($cart)) {
                                                        foreach ($cart as $c) {
                                                            $p = number_format($c['price'], 0, ',', '.');
                                                            echo "<div style='font-size:13px'>{$c['qty']}× ".htmlspecialchars($c['product'])." <small style='color:#666'>Rp{$p}</small></div>";
                                                        }
                                                    } else {
                                                        echo "<em style='color:#666'>No data</em>";
                                                    }
                                                ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                                            <td>
                                                <form method="POST" onsubmit="return confirm('Delete this order?');">
                                                    <input type="hidden" name="delete_id" value="<?= intval($row['id']) ?>">
                                                    <button type="submit" class="btn-delete">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="9" style="text-align:center;color:var(--dark-grey);padding:28px">No orders found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </main>
    </section>

    <!-- close DB -->
    <?php $conn->close(); ?>

    <script>
        // auth/profile UI (mirrors index.html behaviour using localStorage 'user')
        function renderAuthState() {
            const user = JSON.parse(localStorage.getItem('user') || 'null');
            const profileBtn = document.getElementById('nav-profile');
            const pm = document.getElementById('profileMenu');
            const pmName = document.getElementById('pmName');
            if (user) {
                profileBtn.classList.remove('d-none');
                pmName.textContent = user.name ? `Hi, ${user.name}` : 'Account';
                document.getElementById('topProfileImg').src = user.avatar || 'assets/logo.jpg';
            } else {
                profileBtn.classList.add('d-none');
            }
        }
        function openProfileMenu(e) {
            e.stopPropagation();
            const m = document.getElementById('profileMenu');
            m.style.display = m.style.display === 'block' ? 'none' : 'block';
        }
        document.addEventListener('click', (ev) => {
            const m = document.getElementById('profileMenu');
            if (!m) return;
            if (!m.contains(ev.target) && !document.getElementById('nav-profile')?.contains(ev.target)) m.style.display = 'none';
        });
        function logout() {
            localStorage.removeItem('user');
            renderAuthState();
            // redirect to home after logout
            window.location.href = 'index.html';
        }
        function goToAccount(){ window.location.href = 'dashboard.php'; }

        // small scroll behavior for topbar
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    document.querySelector('.topbar')?.classList.toggle('scrolled', window.scrollY > 10);
                    ticking = false;
                });
                ticking = true;
            }
        });

        // initialize
        renderAuthState();
    </script>
</body>
</html>