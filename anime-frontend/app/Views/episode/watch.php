<?= view('layout/header') ?>

<div class="back-nav">
    <a href="/anime/<?= esc($episode['anime_id']) ?>" class="back-btn">
        ← Back to Episodes
    </a>
</div>

<div class="watch-shell">

    <div class="watch-header">
        <h1>Episode <?= esc($episode['episode_number']) ?></h1>
        <p><?= esc($episode['title']) ?></p>
    </div>

    <div class="video-wrapper">
        <video
            controls
            preload="auto"
            playsinline
        >
            <source
                src="http://localhost:8090/<?= esc($episode['video_path']) ?>"
                type="video/mp4"
            >
            Your browser does not support the video tag.
        </video>
    </div>

</div>

<?= view('layout/footer') ?>
