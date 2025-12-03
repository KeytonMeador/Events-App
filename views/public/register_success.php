<?php 
// Registration Success Page - Confirmation page displayed after successful registration
require __DIR__ . '/../_header.php'; 
?>

<div class="row">
  <div class="col-md-6 offset-md-3 mt-3">
    <!-- Success alert with event and registration details -->
    <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
      <h2 class="alert-heading mb-3">
        <i class="bi bi-check-circle"></i> Registration Complete!
      </h2>
      
      <!-- Confirmation message with registrant name -->
      <p class="mb-2">
        Thank you, <strong><?= e($registered_name) ?></strong>, for registering.
      </p>
      
      <!-- Event confirmation message -->
      <p class="mb-3">
        Your registration for <strong>"<?= e($registered_event['title']) ?>"</strong> has been confirmed. 
        We look forward to seeing you there!
      </p>
      
      <!-- Event details summary -->
      <hr class="my-3">
      <div class="small">
        <p class="mb-1"><strong>Event:</strong> <?= e($registered_event['title']) ?></p>
        <p class="mb-1"><strong>Date:</strong> <?= e(date('l, F j, Y, g:i A', strtotime($registered_event['event_date']))) ?></p>
        <p class="mb-0"><strong>Location:</strong> <?= e($registered_event['location']) ?></p>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Link back to events list -->
    <div class="text-center mt-4">
      <a href="<?= $base ?>/" class="btn btn-primary btn-lg">
        <i class="bi bi-house-door"></i> Back to Events
      </a>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
