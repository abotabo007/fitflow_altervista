<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> | FitFlow Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --primary:#2e7d32; --secondary:#4caf50; --accent:#ff9800; }

    body { background:#f0f2f5; }

    /* Sidebar */
    .admin-sidebar {
      width: 240px; min-height:100vh; background:#1b5e20;
      position:fixed; top:0; left:0; z-index:100;
      display:flex; flex-direction:column; padding:0;
    }
    .admin-sidebar-logo {
      padding:24px 20px; font-size:20px; font-weight:700;
      color:#fff; border-bottom:1px solid rgba(255,255,255,.1);
    }
    .admin-sidebar-logo span { color:var(--accent); }
    .admin-nav { padding:12px 0; flex-grow:1; }
    .admin-nav a {
      display:block; padding:12px 24px; color:rgba(255,255,255,.8);
      text-decoration:none; transition:all .2s; font-size:15px;
    }
    .admin-nav a:hover, .admin-nav a.active {
      color:#fff; background:rgba(255,255,255,.1);
      border-left:3px solid var(--accent);
    }
    .admin-nav a .icon { margin-right:10px; }
    .admin-sidebar-footer { padding:16px 20px; border-top:1px solid rgba(255,255,255,.1); }
    .admin-sidebar-footer a { color:rgba(255,255,255,.6); font-size:13px; text-decoration:none; }
    .admin-sidebar-footer a:hover { color:#fff; }

    /* Main */
    .admin-main { margin-left:240px; min-height:100vh; }

    .admin-topbar {
      background:#fff; padding:16px 28px; box-shadow:0 1px 3px rgba(0,0,0,.1);
      display:flex; justify-content:space-between; align-items:center;
    }
    .admin-topbar h4 { margin:0; color:var(--primary); font-weight:700; }

    .admin-content { padding:28px; }

    /* Table */
    .table-fitflow thead { background:var(--primary); color:#fff; }
    .table-fitflow thead th { font-weight:600; }

    /* Cards stats */
    .stat-card { background:#fff; border-radius:10px; padding:24px;
                 box-shadow:0 2px 8px rgba(0,0,0,.07); }
    .stat-card .stat-num { font-size:2.2rem; font-weight:700; color:var(--primary); }
    .stat-card .stat-label { color:#777; font-size:.9rem; }

    /* Buttons */
    .btn-ff { background:var(--primary); color:#fff; border:none; border-radius:6px; }
    .btn-ff:hover { background:var(--secondary); color:#fff; }
    .btn-ff-accent { background:var(--accent); color:#fff; border:none; border-radius:6px; }
  </style>
</head>
<body>

<aside class="admin-sidebar">
  <div class="admin-sidebar-logo"> Fit<span>Flow</span></div>
  <nav class="admin-nav">
    <a href="/fitflow_altervista/admin/dashboard.php" class="<?= ($active??'')==='dashboard'?'active':'' ?>">
      <span class="icon"></span> Dashboard
    </a>
    <a href="/fitflow_altervista/admin/prodotti.php" class="<?= ($active??'')==='prodotti'?'active':'' ?>">
      <span class="icon"></span> Prodotti
    </a>
    <a href="/fitflow_altervista/admin/utenti.php" class="<?= ($active??'')==='utenti'?'active':'' ?>">
      <span class="icon"></span> Utenti
    </a>
    <a href="/fitflow_altervista/admin/acquisti.php" class="<?= ($active??'')==='acquisti'?'active':'' ?>">
      <span class="icon"></span> Acquisti
    </a>
  </nav>
  <div class="admin-sidebar-footer">
    <a href="/fitflow_altervista/index.php">← Vai al sito</a><br><br>
    <a href="/fitflow_altervista/logout.php"> Logout</a>
  </div>
</aside>

<div class="admin-main">
  <div class="admin-topbar">
    <h4><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h4>
    <span style="color:#666;"><?= htmlspecialchars($_SESSION['nome'] ?? 'Admin') ?></span>
  </div>
  <div class="admin-content">
