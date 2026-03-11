<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<h1 class="admin-title">Dashboard</h1>

<div class="admin-stats">
    <div class="stat-card purple">
        <span>Total Anime</span>
        <strong><?= $totalAnime ?? 0 ?></strong>
    </div>

    <div class="stat-card blue">
        <span>Total Episodes</span>
        <strong><?= $totalEpisodes ?? 0 ?></strong>
    </div>

    <div class="stat-card green">
        <span>Storage Used</span>
        <strong>1.31 GB</strong>
    </div>

    <div class="stat-card orange">
        <span>Users</span>
        <strong>1247</strong>
    </div>
</div>

<?= $this->endSection() ?>
