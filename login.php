<?php
require_once 'session.php';
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }

$error   = "";
$success = "";
if (isset($_GET['error'])) {
    $error = $_GET['error'] === 'empty' ? "Please fill in all fields." : "Incorrect username or password.";
}
if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $success = "You've been signed out.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — Library System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-outer">
    <div class="login-box">

        <div class="login-logo">
            <div class="login-logo-icon">📚</div>
            Library System
        </div>

        <h1 class="login-heading">Sign in</h1>
        <p class="login-sub">Enter your credentials to continue.</p>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><polyline points="20 6 9 17 4 12"/></svg>
            <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="authenticate.php">
            <div class="form-row">
                <label class="form-label">Username</label>
                <input class="form-input" type="text" name="username" placeholder="e.g. mario" autocomplete="username" required>
            </div>
            <div class="form-row" style="margin-bottom:20px">
                <label class="form-label">Password</label>
                <input class="form-input" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary btn-full" type="submit" name="login">Sign in</button>
        </form>

    </div>
</div>
</body>
</html>
