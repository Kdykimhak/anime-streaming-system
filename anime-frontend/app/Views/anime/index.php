<?= view('layout/header') ?>

<!-- HERO BANNER -->
<section class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>AnimeStream</h1>
        <p>
            Watch your favorite anime in high quality.
            Stream episodes anytime, anywhere.
        </p>

        <div class="hero-actions">
            <a href="#popular" class="btn-play">▶ Browse Anime</a>
        </div>
    </div>
</section>

<!-- POPULAR ANIME -->
<div class="container" id="popular">
    <h2 class="section-title">Popular Anime</h2>

    <div class="anime-grid">
        <?php foreach ($anime as $a): ?>
            <a href="/anime/<?= $a['id'] ?>" class="anime-card">
                <div class="anime-thumb"><img src="<?= esc($a['thumbnail']) ?>" alt="<?= esc($a['title']) ?>">
            </div>
                <div class="anime-title">
                    <?= esc($a['title']) ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?= view('layout/footer') ?>
