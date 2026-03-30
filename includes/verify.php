<?php include 'header.php'; ?>

<div class="auth-container">
    <div class="auth-form glass-card">
        <h2 class="text-center mb-2 fw-700 text-uppercase letter-spacing-2">OTP Verification</h2>
        <p class="text-center text-muted mb-4 small">Enter the 6-digit code sent to your email</p>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success border-0 glass-card p-3 mb-4 text-white"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger border-0 glass-card p-3 mb-4 text-white"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <form action="auth.php" method="POST">
            <div class="mb-4">
                <input type="text" name="otp" class="form-control text-center fs-2 fw-800 tracking-widest" maxlength="6" placeholder="000000" required>
            </div>
            <button type="submit" name="verify" class="btn btn-primary w-100 py-3 mt-2">Verify & Join</button>
            <p class="text-center mt-4 text-muted">Didn't receive the code? <a href="#" class="text-primary fw-bold text-decoration-none">Resend OTP</a></p>
        </form>
    </div>
</div>

<style>
.tracking-widest { letter-spacing: 0.5rem; }
</style>

<?php include 'footer.php'; ?>
