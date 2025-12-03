<?php 
// Admin Events Management Page - Lists all events with edit/delete options
require __DIR__ . '/../_header.php'; 
?>

<div class="row mb-4">
  <div class="col-12">
    <h1 class="mb-4 fw-bold">Manage Events</h1>
    
    <!-- Action buttons for creating events and viewing registrations -->
    <div class="d-flex flex-wrap gap-2 mb-3">
      <a href="<?= $base ?>/admin/events-create" class="btn btn-success btn-lg">
        <i class="bi bi-plus-circle"></i> Create New Event
      </a>
      <a href="<?= $base ?>/admin/registrations" class="btn btn-info btn-lg">
        <i class="bi bi-clipboard-check"></i> View Registrations
      </a>
    </div>
  </div>
</div>

<!-- Display message if no events exist -->
<?php if (empty($events)): ?>
  <div class="alert alert-warning" role="alert">
    <i class="bi bi-exclamation-triangle"></i> <strong>No events found.</strong> 
    <a href="<?= $base ?>/admin/events-create" class="alert-link">Create your first event</a>.
  </div>
<?php else: ?>
  <!-- Grid of event management cards -->
  <div class="row">
    <?php foreach ($events as $ev): ?>
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <!-- Event title -->
            <h5 class="card-title fw-bold"><?= e($ev['title']) ?></h5>
            
            <!-- Date, time, and location info -->
            <p class="card-text text-muted small mb-3">
              <i class="bi bi-calendar-event"></i> <?= e(date('M j, Y g:i A', strtotime($ev['event_date']))) ?><br>
              <i class="bi bi-geo-alt-fill"></i> <?= e($ev['location']) ?>
            </p>
            
            <!-- Description excerpt -->
            <p class="card-text small" title="<?= e($ev['description']) ?>">
              <?= e(substr($ev['description'], 0, 100)) ?><?= strlen($ev['description'])>100? '...': '' ?>
            </p>
            
            <!-- Upcoming badge -->
            <div class="badge bg-info text-dark mb-3">
              Upcoming
            </div>
          </div>
          
          <!-- Card footer with edit/delete action buttons -->
          <div class="card-footer bg-white border-top">
            <div class="d-flex gap-2">
              <!-- Edit button -->
              <a href="<?= $base ?>/admin/events-edit?id=<?= $ev['id'] ?>" class="btn btn-sm btn-warning flex-grow-1">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              
              <!-- Delete button (with confirmation) -->
              <form method="post" action="<?= $base ?>/admin/events-delete" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this event? This cannot be undone.');">
                <input type="hidden" name="id" value="<?= $ev['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger w-100">
                  <i class="bi bi-trash3"></i> Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="alert alert-secondary mt-4">
    <i class="bi bi-info-circle"></i> <strong>Total Events:</strong> <?= count($events) ?> upcoming event<?= count($events) !== 1 ? 's' : '' ?>.
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../_footer.php'; ?>
