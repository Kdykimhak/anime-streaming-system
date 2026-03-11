<?= view('layout/header') ?>

<div class="back-nav">
    <a href="/anime" class="back-btn">← Back to Anime</a>
</div>

<div class="anime-shell">

    <div class="anime-info">
        <h1><?= esc($anime['title']) ?></h1>
        <p><?= esc($anime['description'] ?? 'No description available.') ?></p>
    </div>

    <div class="anime-episodes">
        <h2>Episodes</h2>

        <?php foreach ($episodes as $ep): ?>
            <a href="/episode/<?= $ep['id'] ?>" class="episode-row">
                <div class="ep-left">
                    EP <?= esc($ep['episode_number']) ?>
                </div>
                <div class="ep-right">
                    <?= esc($ep['title']) ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

</div>

<?= view('layout/footer') ?>
