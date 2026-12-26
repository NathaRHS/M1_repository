    <footer class="text-body-secondary text-center border-top py-3">
        <p>© 2026 ITUniversity</p>
    </footer>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const bouton = document.getElementById("btn-theme");
        const html = document.documentElement;

        bouton.addEventListener("click", function() {
            if (html.getAttribute("data-bs-theme") === "dark") {
                html.setAttribute("data-bs-theme", "light");
            } else {
                html.setAttribute("data-bs-theme", "dark");
            }
        });
    </script>
</body>

</html>
