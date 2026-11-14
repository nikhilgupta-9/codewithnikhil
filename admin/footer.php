        <footer class="footer_part py-3 border-top bg-white mt-auto">
            <div class="container-fluid">
                <div class="row m-0">
                    <div class="col-12">
                        <div class="d-flex flex-wrap justify-content-between align-items-center text-secondary small">
                            <div>
                                &copy; <?= date('Y') ?> <strong class="text-dark">NikhilWorks</strong> &bull; Executive Administrative Suite
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <span>Engineered for High Performance, Security &amp; Mobile Experience</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </section>

    <!-- Back to top button -->
    <button id="back-top" class="btn btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
            style="display: none; position: fixed; right: 20px; bottom: 20px; z-index: 1030; width: 38px; height: 38px; background: #0b1324; border: 1px solid rgba(16, 185, 129, 0.4); color: #10b981;"
            onclick="window.scrollTo({top: 0, behavior: 'smooth'});"
            title="Go to Top">
        <i class="fa-solid fa-chevron-up fa-sm"></i>
    </button>

    <!-- Latest Bootstrap 5.3.3 Bundle (Includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Minimal jQuery for rich text editor (Summernote on blog edit/create) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

    <script>
    // Show / Hide Back to top button
    window.addEventListener('scroll', function() {
        const btn = document.getElementById('back-top');
        if (btn) {
            btn.style.display = window.scrollY > 300 ? 'flex' : 'none';
        }
    });
    </script>
</body>
</html>