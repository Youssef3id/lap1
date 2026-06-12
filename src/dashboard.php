<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/jwt.php';

$token = $_COOKIE['vs_session'] ?? '';
$auth  = $token ? jwt_verify($token) : null;
if (!$auth) { header('Location: /'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VaultShare — Dashboard</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0f1117;color:#e2e8f0;font-family:'Segoe UI',system-ui,sans-serif}
nav{background:#1a1d2e;border-bottom:1px solid #2d3148;padding:0 32px;display:flex;align-items:center;justify-content:space-between;height:56px}
.nav-logo{font-size:16px;font-weight:700;color:#fff;display:flex;align-items:center;gap:8px}
.nav-right{display:flex;align-items:center;gap:16px;font-size:13px;color:#94a3b8}
.badge{background:#1e293b;border:1px solid #334155;border-radius:20px;padding:4px 12px;font-size:12px}
.badge.user{color:#6366f1;border-color:#6366f1}
a.logout{color:#475569;text-decoration:none;font-size:13px}
a.logout:hover{color:#e2e8f0}
main{max-width:900px;margin:40px auto;padding:0 24px}
h1{font-size:22px;font-weight:600;margin-bottom:4px}
.sub{color:#64748b;font-size:14px;margin-bottom:32px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
.doc-card{background:#1a1d2e;border:1px solid #2d3148;border-radius:10px;padding:20px;cursor:pointer;transition:.2s}
.doc-card:hover{border-color:#6366f1}
.doc-icon{font-size:28px;margin-bottom:12px}
.doc-name{font-size:14px;font-weight:600;margin-bottom:4px}
.doc-meta{font-size:12px;color:#64748b}
.notice{background:#1e293b;border:1px solid #334155;border-radius:10px;padding:20px;margin-bottom:24px;font-size:13px;color:#94a3b8}
</style>
</head>
<body>
<nav>
  <span class="nav-logo">🔒 VaultShare</span>
  <div class="nav-right">
    <span><?= htmlspecialchars($auth['name']) ?></span>
    <span class="badge user">user</span>
    <a href="/logout.php" class="logout">Sign out</a>
  </div>
</nav>
<main>
  <h1>My Documents</h1>
  <p class="sub">Welcome back, <?= htmlspecialchars(explode(' ', $auth['name'])[0]) ?>.</p>

  <div class="notice">
    ℹ️ You have <strong>read-only</strong> access. Contact your administrator to request elevated permissions.
  </div>

  <div class="grid">
    <?php
    $docs = [
      ['📄','Q1 Financial Report','Modified Jan 12'],
      ['📊','Growth Metrics 2025','Modified Feb 3'],
      ['📋','HR Policy v4.2','Modified Mar 18'],
      ['🗂️','Project Alpha Specs','Modified Apr 5'],
      ['📝','Meeting Notes — Apr 22','Modified Apr 22'],
      ['🔐','Security Audit Draft','Modified May 1'],
    ];
    foreach ($docs as [$icon, $name, $meta]):
    ?>
    <div class="doc-card">
      <div class="doc-icon"><?= $icon ?></div>
      <div class="doc-name"><?= $name ?></div>
      <div class="doc-meta"><?= $meta ?></div>
    </div>
    <?php endforeach ?>
  </div>
</main>
</body>
</html>
