<?php 
// Event Form Page - Form for creating and editing events
// Used for both new event creation and editing existing events
require __DIR__ . '/../_header.php'; 
?>
<?php
// Determine if this is an edit form (when $event is set) or create form
$isEdit = isset($event) && !empty($event);
?>

<div class="row">
  <div class="col-md-8 offset-md-2">
    <!-- Dynamic page title based on create vs edit mode -->
    <h1 class="mb-1 fw-bold"><?= $isEdit ? 'Edit Event' : 'Create New Event' ?></h1>
    <p class="text-muted mb-4">Fill in the details below to <?= $isEdit ? 'update' : 'create' ?> an event</p>

    <!-- Display validation errors if any exist -->
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h5 class="alert-heading"><i class="bi bi-exclamation-circle"></i> Validation Errors</h5>
        <ul class="mb-0">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Event form - action depends on create vs edit mode -->
    <form method="post" action="<?= $isEdit ? $base . '/admin/events-edit' : $base . '/admin/events-create' ?>" class="card shadow-sm">
      <div class="card-body p-4">
        <!-- Hidden field containing event ID for edit mode -->
        <?php if ($isEdit): ?>
          <input type="hidden" name="id" value="<?= e($event['id']) ?>">
        <?php endif; ?>
        
        <!-- Event title input -->
        <div class="mb-4">
          <label for="title" class="form-label fw-bold">Event Title <span class="text-danger">*</span></label>
          <input id="title" name="title" type="text" class="form-control form-control-lg" 
                 placeholder="e.g., Web Development Workshop" 
                 value="<?= e($event['title'] ?? '') ?>" required>
          <small class="text-muted">What is this event called?</small>
        </div>

        <!-- Date/time and location row -->
        <div class="row">
          <!-- Event date and time input -->
          <div class="col-md-6 mb-4">
            <label for="event_date" class="form-label fw-bold">Date & Time <span class="text-danger">*</span></label>
            <input id="event_date" name="event_date" type="datetime-local" class="form-control form-control-lg" 
                   value="<?= isset($event['event_date']) ? date('Y-m-d\TH:i', strtotime($event['event_date'])) : '' ?>" 
                   required>
            <small class="text-muted">When should this event take place?</small>
          </div>
          
          <!-- Event location input -->
          <div class="col-md-6 mb-4">
            <label for="location" class="form-label fw-bold">Location <span class="text-danger">*</span></label>
            <input id="location" name="location" type="text" class="form-control form-control-lg" 
                   placeholder="e.g., New York, NY" 
                   value="<?= e($event['location'] ?? '') ?>" required>
            <small class="text-muted">Where will this event happen?</small>
          </div>
        </div>

        <div class="mb-4">
          <label for="description" class="form-label fw-bold">Description <span class="text-danger">*</span></label>
          <textarea id="description" name="description" rows="8" class="form-control form-control-lg" 
                    placeholder="Provide a detailed description of the event..." required><?= e($event['description'] ?? '') ?></textarea>
          <small class="text-muted">Tell people what this event is about</small>
        </div>

        <hr>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-check-circle"></i> <?= $isEdit ? 'Save Changes' : 'Create Event' ?>
          </button>
          <a href="<?= $base ?>/admin/events" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-x-circle"></i> Cancel
          </a>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
