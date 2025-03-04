<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>
                    document.write(new Date().getFullYear())
                </script> © Morvin.
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Crafted with <i class="mdi mdi-heart text-danger"></i> by <a href="https://akilaweb.net" target="_blank">Themesdesign</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
        // JavaScript pour masquer le preloader après 5 secondes
        window.onload = function() {
            setTimeout(function() {
                document.getElementById("preloader").style.display = "none";
                document.getElementById("content").style.display = "block";
            }, 5000); // 5000 millisecondes = 5 secondes
        };
    </script>