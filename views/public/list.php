<?php 
// Events List Page - Shows all upcoming events in a grid layout
// This is the main public page that displays searchable/browsable events
require __DIR__ . '/../_header.php'; 
?>

<div class="row mb-5">
  <div class="col-12">
    <h1 class="mb-2 fw-bold">Upcoming Events</h1>
    <p class="text-muted lead">Discover and register for exciting events</p>
  </div>
</div>

<?php if (empty($events)): ?>
  <!-- Display message when no events exist -->
  <div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="bi bi-info-circle"></i> <strong>No upcoming events at this time.</strong> Please check back later for new events.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php else: ?>
  <!-- Grid of event cards - responsive layout (2 cols on tablet, 3 on desktop) -->
  <div class="row">
    <?php foreach ($events as $ev): ?>
      <div class="col-md-6 col-lg-4 mb-4">
        <!-- Event card with shadow and no border -->
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <!-- Date badge -->
            <div class="mb-3">
              <span class="badge bg-primary mb-2">
                <i class="bi bi-calendar-check"></i> 
                <?= e(date('M j', strtotime($ev['event_date']))) ?>
              </span>
            </div>
            
            <!-- Event title -->
            <h5 class="card-title fw-bold text-dark"><?= e($ev['title']) ?></h5>
            
            <!-- Time and location info -->
            <p class="card-text text-muted small mb-3">
              <i class="bi bi-clock"></i> <?= e(date('g:i A', strtotime($ev['event_date']))) ?><br>
              <i class="bi bi-geo-alt"></i> <?= e($ev['location']) ?>
            </p>
            
            <!-- Event description excerpt (truncated to 120 characters) -->
            <p class="card-text text-secondary">
              <?= e(substr($ev['description'], 0, 120)) ?><?= strlen($ev['description'])>120? '...': '' ?>
            </p>
          </div>
          
          <!-- Card footer with action button -->
          <div class="card-footer bg-white border-top-0 pt-0">
            <a href="<?= $base ?>/event?id=<?= $ev['id'] ?>" class="btn btn-primary w-100">
              <i class="bi bi-arrow-right"></i> View Details
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="alert alert-success mt-4">
    <i class="bi bi-calendar-event"></i> <strong>Found <?= count($events) ?></strong> upcoming event<?= count($events) !== 1 ? 's' : '' ?>.
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../_footer.php'; ?>
