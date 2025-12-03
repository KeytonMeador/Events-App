<?php 
// Admin Login Page - Authenticates admin users and creates sessions
require __DIR__ . '/../_header.php'; 
?>

<div class="row">
  <div class="col-md-5 offset-md-3 mt-5">
    <h1 class="mb-1 text-center fw-bold">Admin Login</h1>
    <p class="text-center text-muted mb-4">Sign in to manage events</p>
    
    <!-- Display login error message if authentication failed -->
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle"></i> <strong>Login Failed:</strong> <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Login form card -->
    <div class="card shadow-sm border-0">
      <div class="card-body p-5">
        <form method="post">
          <!-- Username input (pre-filled with demo username) -->
          <div class="mb-4">
            <label for="username" class="form-label fw-bold">Username</label>
            <input id="username" name="username" type="text" class="form-control form-control-lg" 
                   value="admin" required autofocus>
          </div>
          
          <!-- Password input -->
          <div class="mb-4">
            <label for="password" class="form-label fw-bold">Password</label>
            <input id="password" name="password" type="password" class="form-control form-control-lg" 
                   placeholder="Enter your password" required>
          </div>
          
          <!-- Login button -->
          <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </button>
        </form>
      </div>
      
      <!-- Footer with helper text about demo credentials -->
      <div class="card-footer bg-light text-center py-3 border-top">
        <small class="text-muted">
          <i class="bi bi-info-circle"></i> Demo credentials are pre-filled
        </small>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
