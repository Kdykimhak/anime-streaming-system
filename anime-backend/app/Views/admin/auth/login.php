<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="admin-login-page">

<div class="admin-login-card">
    <h2>Admin Login</h2>

    <form method="post" action="/admin/login">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>
</div>

</body>
</html>
