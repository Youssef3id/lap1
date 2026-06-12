<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$token = $_COOKIE['vs_session'] ?? '';
$auth  = $token ? jwt_verify($token) : null;

if (!$auth) { header('Location: /'); exit; }
if ($auth['role'] !== 'admin') {
    http_response_code(403);
    include __DIR__ . '/403.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VaultShare — Admin Panel</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0f1117;color:#e2e8f0;font-family:'Segoe UI',system-ui,sans-serif}
nav{background:#1a1d2e;border-bottom:1px solid #2d3148;padding:0 32px;display:flex;align-items:center;justify-content:space-between;height:56px}
.nav-logo{font-size:16px;font-weight:700;color:#fff;display:flex;align-items:center;gap:8px}
.nav-right{display:flex;align-items:center;gap:16px;font-size:13px;color:#94a3b8}
.badge.admin{color:#f59e0b;border:1px solid #f59e0b;border-radius:20px;padding:4px 12px;font-size:12px}
a.logout{color:#475569;text-decoration:none}
a.logout:hover{color:#e2e8f0}
main{max-width:960px;margin:40px auto;padding:0 24px}
h1{font-size:22px;font-weight:600;margin-bottom:4px}
.sub{color:#64748b;font-size:14px;margin-bottom:32px}
.panel-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.card{background:#1a1d2e;border:1px solid #2d3148;border-radius:10px;padding:24px}
.card h2{font-size:15px;font-weight:600;margin-bottom:16px;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em}
.upload-zone{border:2px dashed #2d3148;border-radius:8px;padding:32px;text-align:center;color:#475569;font-size:13px;transition:.2s}
.upload-zone:hover{border-color:#6366f1;color:#94a3b8}
input[type=file]{display:none}
.btn{display:inline-block;margin-top:16px;padding:9px 20px;background:#6366f1;border:none;border-radius:8px;color:#fff;font-size:13px;font-weight:600;cursor:pointer;width:100%}
.btn:hover{background:#4f51d8}
.success{background:#0d2a1e;border:1px solid #166534;color:#4ade80;border-radius:8px;padding:10px 14px;font-size:13px;margin-top:12px}
.error{background:#2d1b1b;border:1px solid #7f1d1d;color:#f87171;border-radius:8px;padding:10px 14px;font-size:13px;margin-top:12px}
table{width:100%;border-collapse:collapse;font-size:13px}
th{text-align:left;color:#64748b;padding:8px 0;border-bottom:1px solid #2d3148;font-weight:500}
td{padding:10px 0;border-bottom:1px solid #1e2235;color:#94a3b8}
td:first-child{color:#e2e8f0}
.stat-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px}
.stat{background:#0f1117;border-radius:8px;padding:14px}
.stat-val{font-size:24px;font-weight:700;color:#6366f1}
.stat-label{font-size:12px;color:#64748b;margin-top:4px}
</style>
</head>
<body>
<nav>
  <span class="nav-logo">🔒 VaultShare</span>
  <div class="nav-right">
    <span><?= htmlspecialchars($auth['name'] ?? 'Admin') ?></span>
    <span class="badge admin">admin</span>
    <a href="/logout.php" class="logout">Sign out</a>
  </div>
</nav>
<main>
  <h1>Admin Panel</h1>
  <p class="sub">Manage users, content, and platform settings.</p>

  <div class="panel-grid">
    <div class="card">
      <h2>Platform Stats</h2>
      <div class="stat-grid">
        <div class="stat"><div class="stat-val">142</div><div class="stat-label">Total Users</div></div>
        <div class="stat"><div class="stat-val">3.7 GB</div><div class="stat-label">Storage Used</div></div>
        <div class="stat"><div class="stat-val">28</div><div class="stat-label">Active Today</div></div>
        <div class="stat"><div class="stat-val">99.8%</div><div class="stat-label">Uptime</div></div>
      </div>
    </div>

    <div class="card">
      <h2>Upload Company Asset</h2>
      <form action="/admin/upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">
        <label for="fileInput">
          <div class="upload-zone" id="dropZone">
            📁 Click to select an image<br>
            <small>Accepted: JPEG, PNG, GIF — max 2 MB</small>
          </div>
        </label>
        <input type="file" id="fileInput" name="avatar" accept="image/*"
               onchange="document.getElementById('dropZone').innerHTML='✅ '+this.files[0].name">
        <button type="submit" class="btn">Upload Asset</button>
      </form>
    </div>

    <div class="card" style="grid-column:1/-1">
      <h2>Recent Users</h2>
      <table>
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Last Login</th></tr>
        <tr><td>Jorge Martinez</td><td>j.martinez@vaultshare.local</td><td>user</td><td>Today</td></tr>
        <tr><td>Sarah Chen</td><td>s.chen@vaultshare.local</td><td>user</td><td>Yesterday</td></tr>
        <tr><td>Alex Novak</td><td>a.novak@vaultshare.local</td><td>user</td><td>Jun 10</td></tr>
        <tr><td>Admin</td><td>admin@vaultshare.local</td><td>admin</td><td>Today</td></tr>
      </table>
    </div>
  </div>
</main>
</body>
</html>
