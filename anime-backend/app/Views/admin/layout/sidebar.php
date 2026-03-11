<div class="admin-sidebar">
    <div class="admin-logo">
        Admin Panel
        <span>Anime Platform</span>
    </div>

    <nav class="admin-nav">
        <a href="/admin/dashboard"
           class="<?= url_is('admin/dashboard') ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="/admin/anime"
           class="<?= url_is('admin/anime*') ? 'active' : '' ?>">
            Anime
        </a>

        <a href="/admin/episodes"
           class="<?= url_is('admin/episodes*') ? 'active' : '' ?>">
            Episodes
        </a>

        <a href="/admin/logout" class="danger">
            Logout
        </a>
    </nav>
</div>
