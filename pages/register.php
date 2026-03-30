<?php include '../includes/header.php'; ?>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <!-- Back Home -->
            <div class="mb-4">
                <a href="index.php" class="text-decoration-none theme-muted small fw-bold text-uppercase"><i class="fa-solid fa-arrow-left me-2"></i>Back Home</a>
            </div>

            <!-- Register Card -->
            <div class="card product-card p-0 overflow-hidden shadow-2xl border-0">
                <div class="card-header border-0 p-5 text-center" style="background: var(--neon-gradient);">
                    <i class="fa-solid fa-user-plus fa-3x text-white mb-3"></i>
                    <h2 class="mb-0 fw-800 text-white text-uppercase tracking-widest">Join Us</h2>
                    <p class="text-white opacity-75 mb-0 small fw-bold mt-2">Become a member of VILO SHOP</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger p-3 mb-4 rounded-3 small">
                            <i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($_GET['error']); ?>
                        </div>
                    <?php endif; ?>

                    <form action="../includes/auth.php" method="POST">
                        <div class="mb-4">
                            <div class="luxe-input-group">
                                <label><i class="fa-solid fa-id-card me-2 small"></i>Full Name</label>
                                <input type="text" name="name" placeholder="John Doe" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="luxe-input-group">
                                <label><i class="fa-solid fa-envelope me-2 small"></i>Email Address</label>
                                <input type="email" name="email" placeholder="name@example.com" required>
                            </div>
                        </div>

                        <div class="mb-5">
                            <div class="luxe-input-group">
                                <label><i class="fa-solid fa-key me-2 small"></i>Secure Password</label>
                                <input type="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary btn-lg w-100 py-3 fw-800 rounded-pill text-uppercase tracking-widest">
                            Create Account
                        </button>

                        <div class="text-center mt-5 p-3 rounded-4" style="background: rgba(255,255,255,0.03);">
                             <p class="theme-muted small mb-0">Already a member? 
                                <a href="login.php" class="text-primary fw-bold text-decoration-none ms-1">Sign In</a>
                             </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
