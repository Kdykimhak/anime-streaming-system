<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AnimeStream</title>

    <link rel="stylesheet" href="/assets/css/main.css">
    <?php if (uri_string() === 'login' || uri_string() === 'register'): ?>
        <link rel="stylesheet" href="/assets/css/auth.css">
    <?php endif; ?>
</head>

<body>

<header class="navbar">
    <div class="nav-inner">

        <a href="/anime" class="logo">AnimeStream</a>

        <!-- SEARCH BAR -->
        <form action="/anime/search" method="get" class="nav-search">
            <input 
                type="text" 
                name="q" 
                placeholder="Search anime..." 
                class="search-input"
            >
        </form>

        <div class="nav-right">
        <?php if (session()->get('user_id')): ?>
            <span class="user">👤 <?= esc(session()->get('username')) ?></span>

            <a href="http://localhost:8082">Anime Book</a>
            <a href="http://localhost:8084">Anime Forum</a>

            <a href="/logout">Logout</a>
        <?php else: ?>
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        <?php endif; ?>
        </div>

    </div>
</header>

<main class="page">