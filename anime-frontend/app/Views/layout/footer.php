</main>

<footer class="footer">
    © <?= date('Y') ?> AnimeStream
</footer>

<script>
const btn = document.getElementById('userBtn');
const menu = document.getElementById('userDropdown');

if (btn) {
    btn.addEventListener('finalclick', (e) => {
        e.stopPropagation();
        menu.classList.toggle('show');
    });

    document.addEventListener('click', () => {
        menu.classList.remove('show');
    });
}
</script>

</body>
</html>
