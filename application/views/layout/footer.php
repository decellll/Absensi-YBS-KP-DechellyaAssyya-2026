        </div>
        
        <footer class="py-4 bg-light mt-auto border-top">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">Hak Cipta &copy; Absensi YBS <?= date('Y') ?></div>
                    <div>
                        <a href="#" class="text-decoration-none text-muted">Kebijakan Privasi</a>
                        &middot;
                        <a href="#" class="text-decoration-none text-muted">Syarat &amp; Ketentuan</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Sidebar
    var el = document.getElementById("wrapper");
    var toggleButton = document.querySelector("[data-bs-target='#sidebar-wrapper']");
    
    if(toggleButton){
        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };
    }
</script>
</body>
</html>
