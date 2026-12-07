<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

function is_local_setup_request(): bool
{
    $address = $_SERVER['REMOTE_ADDR'] ?? '';
    return in_array($address, ['127.0.0.1', '::1'], true);
}

$error = '';
$complete = false;
if (!is_local_setup_request()) {
    http_response_code(403);
    $error = 'For security, create the first admin account from this computer using http://localhost/j/admin/setup.php.';
} else {
    try {
        ensure_local_storage();
        $adminPath = JARAA_STORAGE . '/admin.json';
        if (is_file($adminPath)) {
            $complete = true;
        } elseif (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $confirmation = (string)($_POST['confirmation'] ?? '');
            if (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $username)) {
                $error = 'Username must be 3–40 characters and use letters, numbers, dots, underscores, or hyphens.';
            } elseif (strlen($password) < 12) {
                $error = 'Choose a password with at least 12 characters.';
            } elseif (!hash_equals($password, $confirmation)) {
                $error = 'The password confirmation does not match.';
            } else {
                $record = json_encode([
                    'username' => $username,
                    'passwordHash' => password_hash($password, PASSWORD_DEFAULT),
                ], JSON_PRETTY_PRINT);
                if ($record === false || file_put_contents($adminPath, $record, LOCK_EX) === false) {
                    throw new RuntimeException('Unable to write the admin account to local storage.');
                }
                $complete = true;
            }
        }
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        $error = 'Unable to initialize local storage. Check that the project folder is writable by Apache.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Set up JARAA Admin</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#eef5f9;color:#132536;font:16px/1.5 "Segoe UI",Arial,sans-serif}.card{width:min(100%,480px);padding:36px;border-radius:16px;background:#fff;box-shadow:0 20px 60px #10283c1a}h1{margin:0 0 8px}p{color:#617181}.field{margin:20px 0}.field label{display:block;margin-bottom:6px;font-weight:700}.field input{width:100%;padding:12px;border:1px solid #dce6ed;border-radius:8px;font:inherit}.button{width:100%;padding:13px;border:0;border-radius:8px;background:#1981c3;color:#fff;font-weight:800;font-size:15px;cursor:pointer}.error{padding:12px;border-radius:8px;background:#fff0ee;color:#a93226}.success{padding:12px;border-radius:8px;background:#edf8f1;color:#17633b}
</style>
</head>
<body><main class="card">
<h1>JARAA admin setup</h1>
<?php if ($complete): ?>
<p class="success">Admin setup is complete. For safety, remove <code>admin/setup.php</code> from your project now.</p>
<a href="index.php">Go to admin sign in →</a>
<?php else: ?>
<p>Create the first admin account. This setup page only works from localhost and only once.</p>
<?php if ($error !== ''): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" autocomplete="off">
<div class="field"><label for="username">Admin username</label><input id="username" name="username" required minlength="3" maxlength="40"></div>
<div class="field"><label for="password">Password (minimum 12 characters)</label><input id="password" name="password" type="password" required minlength="12" autocomplete="new-password"></div>
<div class="field"><label for="confirmation">Confirm password</label><input id="confirmation" name="confirmation" type="password" required minlength="12" autocomplete="new-password"></div>
<button class="button" type="submit">Create admin account</button>
</form>
<?php endif; ?>
</main></body></html>
