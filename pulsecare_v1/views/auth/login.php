<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-wrapper">
    <section class="card auth-card">
        <h1>Sign In</h1>
        <p class="muted">Access your PulseCare patient or administrator portal.</p>

        <form id="authForm" method="POST" action="index.php?page=login_submit" class="stack" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="alex@example.com" required>
                <small class="error-msg"></small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
                <small class="error-msg"></small>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div class="demo-box">
            <strong>Seeded Demo Accounts (Password: <code>password123</code>)</strong>
            <ul>
                <li>Patient: <code>alex@example.com</code></li>
                <li>Admin: <code>admin@pulsecare.com</code></li>
            </ul>
        </div>

        <p class="text-center muted">No account yet? <a href="index.php?page=register">Register as a patient</a></p>
    </section>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
