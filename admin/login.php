<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (current_admin_logged_in()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please try again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $username;
            set_flash('success', 'Welcome back to the Room Rent Varanasi Admin Dashboard.');
            redirect('index.php');
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

$seo = ['title' => 'Admin Login – ' . SITE_NAME, 'robots' => 'noindex, nofollow'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width: 460px;">
        <div class="form-card">
            <h1 style="font-size:1.7rem; margin-bottom:6px;">Admin Login</h1>
            <p style="color:var(--ink-soft); margin:0 0 18px;">Sign in to manage Varanasi room listings, visit inquiries, and owner property submissions.</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php" class="filter-stack">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="adm-user">Username</label>
                    <input id="adm-user" type="text" name="username" required autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
                </div>
                <div class="field">
                    <label for="adm-pass">Password</label>
                    <input id="adm-pass" type="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Sign In to Dashboard</button>
            </form>

            <div style="margin-top:18px; padding:12px 14px; background:var(--surface-alt); border-radius:8px; font-size:0.84rem; color:var(--ink-soft);">
                <strong>Demo Credentials:</strong> Username <code>admin</code> · Password <code>Varanasi@2026</code><br>
                <small>Update <code>ADMIN_PASSWORD_HASH</code> inside <code>config.php</code> before going live publicly.</small>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
