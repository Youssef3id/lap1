<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/jwt.php';
require_once __DIR__ . '/includes/db.php';

$token = $_COOKIE['vs_session'] ?? '';
if ($token && ($auth = jwt_verify($token))) {
    header('Location: ' . ($auth['role'] === 'admin' ? '/admin/' : '/dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password =       $_POST['password'] ?? '';
    $ip       = get_client_ip();

    if (!check_rate_limit($ip)) {
        $error = 'Too many login attempts. Please try again later.';
    } elseif ($email === '' || $password === '') {
        $error = 'All fields are required.';
    } else {
        $db   = db();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bindValue(1, $email);
        $row  = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

        if ($row && password_verify($password, $row['password'])) {
            $payload = [
                'sub'   => (int)$row['id'],
                'email' => $row['email'],
                'name'  => $row['name'],
                'role'  => $row['role'],
                'iat'   => time(),
                'exp'   => time() + 7200,
            ];
            $jwt = jwt_create($payload);
            setcookie('vs_session', $jwt, [
                'expires'  => time() + 7200,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            $line = '[' . date('Y-m-d H:i:s') . '] SUCCESS - email: ' . $email . ' - ip: ' . $ip . PHP_EOL;
            file_put_contents('/var/www/html/logs/auth.log', $line, FILE_APPEND | LOCK_EX);

            header('Location: ' . ($row['role'] === 'admin' ? '/admin/' : '/dashboard.php'));
            exit;
        }

        $line = '[' . date('Y-m-d H:i:s') . '] FAILED  - email: ' . $email . ' - ip: ' . $ip . PHP_EOL;
        file_put_contents('/var/www/html/logs/auth.log', $line, FILE_APPEND | LOCK_EX);
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VaultShare — Sign In</title>
<!-- proxy-aware: rate limiter resolves client IP from forwarded headers -->
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0f1117;color:#e2e8f0;font-family:'Segoe UI',system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh}
.card{background:#1a1d2e;border:1px solid #2d3148;border-radius:12px;padding:40px;width:100%;max-width:400px}
.logo{display:flex;align-items:center;gap:10px;margin-bottom:32px}
.logo-icon{width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px}
.logo-text{font-size:20px;font-weight:700;color:#fff}
h1{font-size:22px;font-weight:600;margin-bottom:6px}
.sub{color:#64748b;font-size:14px;margin-bottom:28px}
label{display:block;font-size:13px;color:#94a3b8;margin-bottom:6px;margin-top:18px}
input{width:100%;background:#0f1117;border:1px solid #2d3148;border-radius:8px;padding:10px 14px;color:#e2e8f0;font-size:14px;outline:none;transition:.2s}
input:focus{border-color:#6366f1}
.btn{width:100%;margin-top:24px;padding:11px;background:#6366f1;border:none;border-radius:8px;color:#fff;font-size:15px;font-weight:600;cursor:pointer;transition:.2s}
.btn:hover{background:#4f51d8}
.error{background:#2d1b1b;border:1px solid #7f1d1d;color:#f87171;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px}
.footer{text-align:center;margin-top:24px;font-size:12px;color:#475569}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <div class="logo-icon">🔒</div>
    <span class="logo-text">VaultShare</span>
  </div>
  <h1>Welcome back</h1>
  <p class="sub">Sign in to access your documents</p>

  <?php if ($error): ?>
  <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif ?>

  <form method="POST" autocomplete="off">
    <label for="email">Work email</label>
    <input type="email" id="email" name="email" placeholder="you@company.com"
           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="••••••••" required>
    <button class="btn" type="submit">Sign In</button>
  </form>

  <p class="footer">Internal platform — unauthorized access is prohibited</p>
</div>
</body>
</html>
