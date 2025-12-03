<?php 
// Admin Registrations Page - Shows all event registrations grouped by event
require __DIR__ . '/../_header.php'; 
?>

<div class="row mb-4">
  <div class="col-12">
    <h1 class="mb-4 fw-bold">Event Registrations</h1>
    <!-- Link back to event management page -->
    <a href="<?= $base ?>/admin/events" class="btn btn-secondary mb-3">
      <i class="bi bi-arrow-left"></i> Back to Events
    </a>
  </div>
</div>

<!-- Display message if no registrations exist yet -->
<?php if (empty($grouped)): ?>
  <div class="alert alert-info" role="alert">
    <i class="bi bi-info-circle"></i> <strong>No registrations yet.</strong> Registrations will appear here once people start signing up for events.
  </div>
<?php else: ?>
  <!-- Registrations grouped by event -->
  <?php $totalRegistrations = 0; ?>
  <?php foreach ($grouped as $eventId => $data): ?>
    <?php $totalRegistrations += count($data['registrations']); ?>
    
    <!-- Registration card for each event -->
    <div class="card shadow-sm mb-4">
      <!-- Card header with event info and registration count -->
      <div class="card-header bg-primary text-white py-3">
        <div class="row align-items-center">
          <div class="col">
            <!-- Event title -->
            <h5 class="mb-2 fw-bold"><?= e($data['event']['title']) ?></h5>
            <!-- Event date and time -->
            <p class="mb-0 small">
              <i class="bi bi-calendar"></i> <?= e(date('l, F j, Y', strtotime($data['event']['event_date']))) ?> 
              at <?= e(date('g:i A', strtotime($data['event']['event_date']))) ?>
            </p>
          </div>
          <!-- Badge showing registration count -->
          <div class="col-auto">
            <span class="badge bg-light text-primary fs-6">
              <?= count($data['registrations']) ?> 
              <?= count($data['registrations']) === 1 ? 'Registration' : 'Registrations' ?>
            </span>
          </div>
        </div>
      </div>
      
      <!-- Card body with registrations table -->
      <div class="card-body">
        <div class="table-responsive">
          <!-- Table of registrants for this event -->
          <table class="table table-hover table-sm mb-0">
            <thead class="table-light">
              <tr>
                <th width="35%"><i class="bi bi-person"></i> Name</th>
                <th width="40%"><i class="bi bi-envelope"></i> Email</th>
                <th width="25%"><i class="bi bi-clock"></i> Registered</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($data['registrations'] as $r): ?>
                <tr>
                  <td class="fw-500 align-middle"><?= e($r['name']) ?></td>
                  <td class="align-middle"><a href="mailto:<?= e($r['email']) ?>" class="text-decoration-none"><?= e($r['email']) ?></a></td>
                  <td class="text-muted small align-middle"><?= e(date('M j, Y g:i A', strtotime($r['registered_at']))) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  
  <div class="alert alert-primary mt-4">
    <strong><i class="bi bi-graph-up"></i> Summary:</strong> 
    Total of <strong><?= $totalRegistrations ?></strong> 
    <?= $totalRegistrations === 1 ? 'registration' : 'registrations' ?> 
    across <strong><?= count($grouped) ?></strong> 
    <?= count($grouped) === 1 ? 'event' : 'events' ?>.
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../_footer.php'; ?>
