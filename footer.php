    </main>

    <footer class="footer-custom text-light py-5 mt-auto">
        <div class="container text-center text-md-start">
            <div class="row text-center text-md-start">
                <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold" style="color: var(--primary);">KING STORE</h5>
                    <p class="text-muted">Experience the most elegant shopping journey. Premium quality, exclusive design, and endless possibilities.</p>
                </div>

                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Shop</h5>
                    <p><a href="index.php" class="text-muted text-decoration-none small">Home</a></p>
                    <p><a href="products.php" class="text-muted text-decoration-none small">Products</a></p>
                    <p><a href="cart.php" class="text-muted text-decoration-none small">My Cart</a></p>
                </div>

                <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Support</h5>
                    <p><a href="#" class="text-muted text-decoration-none small">FAQ</a></p>
                    <p><a href="#" class="text-muted text-decoration-none small">Shipping</a></p>
                    <p><a href="#" class="text-muted text-decoration-none small">Contact</a></p>
                </div>

                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Newsletter</h5>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Email Address">
                        <button class="btn btn-primary" type="button"><i class="fa-solid fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
            
            <hr class="mb-4 opacity-10">
            
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <p class="mb-0 text-muted small text-uppercase letter-spacing-1"> Copyright © <?php echo date("Y"); ?> All rights reserved by:
                        <strong style="color: var(--primary);">King Store</strong>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // AJAX for cart/forms to keep the high-end feel
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.classList.contains('ajax-form') || form.action.includes('add_to_cart.php')) {
            e.preventDefault();
            fetch(form.action, { 
                method: 'POST', 
                body: new FormData(form), 
                headers: { 'X-Requested-With': 'XMLHttpRequest' } 
            })
            .then(res => res.text()).then(msg => {
                const toast = document.createElement('div');
                toast.style.cssText = "position:fixed; bottom:30px; right:30px; background:#fff; color:#000; padding:15px 30px; border-radius:12px; font-weight:800; z-index:10001; animation: slideUp 0.5s ease forwards; box-shadow: 0 10px 30px rgba(0,0,0,0.2);";
                toast.innerText = msg;
                document.body.appendChild(toast);
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => toast.remove(), 500);
                }, 3000);
            });
        }
    });

    document.querySelectorAll('.remove-btn').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            fetch(btn.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text()).then(msg => { location.reload(); });
        }
    });
    </script>

    <style>
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .letter-spacing-1 { letter-spacing: 1.5px; }
    .w-fit { width: fit-content; }
    </style>
</body>
</html>
