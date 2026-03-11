<?= view('layout/header') ?>

<div class="auth-box">
    <h2>Register</h2>

    <form method="post" action="/register">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Create Account</button>
    </form>
</div>

<?= view('layout/footer') ?>
