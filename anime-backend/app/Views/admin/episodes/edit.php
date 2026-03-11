<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<h1 class="admin-page-title">Edit Episode</h1>

<form method="post" action="/admin/episodes/update/<?= $episode['id'] ?>">

    <input type="number"
           name="episode_number"
           value="<?= $episode['episode_number'] ?>"
           required>

    <input type="text"
           name="title"
           value="<?= esc($episode['title']) ?>"
           required>

    <button class="btn">Save</button>
</form>

<?= $this->endSection() ?>
