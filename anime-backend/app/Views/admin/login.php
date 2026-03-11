<?= view('admin/layout/login_header') ?>

<div class="admin-login-page">
    <div class="admin-login-card">

        <h2>Admin Login</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="admin-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/admin/login">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

    </div>
</div>

<?= view('admin/layout/login_footer') ?>
