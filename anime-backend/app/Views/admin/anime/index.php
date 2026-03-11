<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Anime</h1>
        <p class="muted">Manage anime titles</p>
    </div>

    <a href="/admin/anime/create" class="btn primary">
        + Add Anime
    </a>
</div>

<div class="admin-table-wrap">
<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th style="width: 300px;">Actions</th>
        </tr>
    </thead>
    <tbody>

        <?php if (empty($anime)): ?>
            <tr>
                <td colspan="3" class="admin-empty">
                    No anime found
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($anime as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= esc($a['title']) ?></td>
                <td>
                    <div style="display:flex; gap:10px; flex-wrap:wrap">

                        <a href="/admin/episodes/upload/<?= $a['id'] ?>"
                           class="btn primary">
                            Episodes
                        </a>

                        <a href="/admin/anime/edit/<?= $a['id'] ?>"
                           class="btn">
                            Edit
                        </a>

                        <a href="/admin/anime/delete/<?= $a['id'] ?>"
                           onclick="return confirm('Delete this anime?')"
                           class="btn danger">
                            Delete
                        </a>

                    </div>
                </td>
            </tr>
        <?php endforeach; ?>

    </tbody>
</table>
</div>

<?= $this->endSection() ?>
