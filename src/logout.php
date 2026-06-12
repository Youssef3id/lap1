<?php
setcookie('vs_session', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true]);
header('Location: /');
exit;
