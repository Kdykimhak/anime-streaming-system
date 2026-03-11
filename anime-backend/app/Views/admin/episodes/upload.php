<?= $this->extend('admin/layout/layout') ?>
<?= $this->section('content') ?>

<h1 class="admin-page-title">
    Upload Episode — <?= esc($anime['title']) ?>
</h1>

<form method="post"
      action="/admin/episodes/store/<?= $anime['id'] ?>"
      enctype="multipart/form-data">

    <input type="number" name="episode_number" placeholder="Episode Number" required>
    <input type="text" name="title" placeholder="Episode Title" required>
    <input type="file" name="video" accept="video/mp4" required>

    <button class="btn">Upload Episode</button>
</form>

<?= $this->endSection() ?>
