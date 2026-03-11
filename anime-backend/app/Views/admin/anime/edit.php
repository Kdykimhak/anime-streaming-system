<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<h1 class="admin-page-title">Edit Anime</h1>

<form
    method="post"
    action="/admin/anime/update/<?= $anime['id'] ?>"
    class="admin-form"
>
    <input
        type="text"
        name="title"
        value="<?= esc($anime['title']) ?>"
        required
        class="admin-input"
    >

    <button type="submit" class="btn primary">
        Save
    </button>
</form>

<?= $this->endSection() ?>
