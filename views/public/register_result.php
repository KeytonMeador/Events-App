<?php 
// Registration Form with Errors Page - Shows registration form again when validation fails
// Displays validation error messages and pre-fills the form with previous submission data
require __DIR__ . '/../_header.php'; 
?>

<div class="row">
  <div class="col-md-6 offset-md-3">
    <h1 class="mb-4 fw-bold">Complete Your Registration</h1>
    
    <!-- Display validation error messages if any exist -->
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Please fix the following errors:</h5>
        <ul class="mb-0 mt-2">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Registration form - submitted when user corrects errors -->
    <form method="post" action="<?= $base ?>/register" class="card shadow-sm border-0">
      <div class="card-body p-4">
        <!-- Hidden field to track which event this registration is for -->
        <input type="hidden" name="event_id" value="<?= e($event_id) ?>">
        
        <!-- Full name input - pre-filled with previous submission -->
        <div class="mb-4">
          <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
          <input id="name" name="name" type="text" class="form-control form-control-lg" 
                 placeholder="John Doe"
                 value="<?= e($_POST['name'] ?? '') ?>" required>
        </div>
        
        <!-- Email input - pre-filled with previous submission -->
        <div class="mb-4">
          <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
          <input id="email" name="email" type="email" class="form-control form-control-lg" 
                 placeholder="john@example.com"
                 value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="d-grid gap-2 d-sm-flex gap-2">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-check-circle"></i> Register
          </button>
          <a class="btn btn-outline-secondary btn-lg" href="<?= $base ?>/event?id=<?= e($event_id) ?>">
            <i class="bi bi-arrow-left"></i> Back
          </a>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
