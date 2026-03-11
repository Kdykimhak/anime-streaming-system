<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<h1>Add Anime</h1>

<form method="post" action="/admin/anime/store">
    <input type="text" name="title" placeholder="Anime title" required>
    <button class="btn primary">Save</button>
</form>

<?= $this->endSection() ?>
