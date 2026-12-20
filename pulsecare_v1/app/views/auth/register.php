<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-wrapper">
    <section class="card auth-card">
        <h1>Patient Registration</h1>
        <p class="muted">Create an account to book and track clinic appointments.</p>

        <form id="authForm" method="POST" action="index.php?page=register_submit" class="stack" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" placeholder="Jordan Taylor" required>
                <small class="error-msg"></small>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="jordan@example.com" required>
                <small class="error-msg"></small>
            </div>

            <div class="form-group">
                <label for="password">Password (min 6 characters)</label>
                <input type="password" id="password" name="password" minlength="6" required>
                <small class="error-msg"></small>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input type="password" id="password_confirm" name="password_confirm" minlength="6" required>
                <small class="error-msg"></small>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <p class="text-center muted">Already registered? <a href="index.php?page=login">Sign in</a></p>
    </section>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
