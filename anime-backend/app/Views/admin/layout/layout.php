<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>

<body class="admin-body">
    <div class="admin-wrapper">

        <?= view('admin/layout/sidebar') ?>

        <main class="admin-content">
            <?= $this->renderSection('content') ?>
        </main>

    </div>
</body>
</html>
