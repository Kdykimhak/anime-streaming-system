<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<h1 class="admin-page-title">Episodes</h1>

<div class="admin-table-wrap">
<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Anime</th>
            <th>Episode</th>
            <th>Title</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

    <?php if (empty($episodes)): ?>
        <tr>
            <td colspan="5" class="admin-empty">No episodes uploaded</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($episodes as $e): ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= esc($e['anime_title']) ?></td>
            <td><?= $e['episode_number'] ?></td>
            <td><?= esc($e['title']) ?></td>
            <td>
                <a href="/admin/episodes/edit/<?= $e['id'] ?>" class="admin-btn edit">Edit</a>
            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
</table>
</div>

<?= $this->endSection() ?>
