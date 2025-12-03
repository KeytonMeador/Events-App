<?php 
// Event Details Page - Shows full details for a single event with registration form
require __DIR__ . '/../_header.php'; 
?>

<div class="row">
  <div class="col-lg-8 mx-auto">
    <!-- Breadcrumb navigation for user orientation -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= $base ?>/">Events</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($event['title']) ?></li>
      </ol>
    </nav>

    <!-- Event information section -->
    <article class="mb-5">
      <h1 class="mb-4 fw-bold"><?= e($event['title']) ?></h1>
      
      <!-- Event date/time and location info box -->
      <div class="alert alert-light border">
        <div class="row">
          <div class="col-md-6 mb-3 mb-md-0">
            <p class="mb-0">
              <strong><i class="bi bi-calendar-event"></i> Date & Time</strong><br>
              <span class="fs-5"><?= e(date('l, F j, Y', strtotime($event['event_date']))) ?></span><br>
              <span class="text-muted"><?= e(date('g:i A', strtotime($event['event_date']))) ?></span>
            </p>
          </div>
          <div class="col-md-6">
            <p class="mb-0">
              <strong><i class="bi bi-geo-alt"></i> Location</strong><br>
              <span class="fs-5"><?= e($event['location']) ?></span>
            </p>
          </div>
        </div>
      </div>
      
      <!-- Full event description (preserves line breaks) -->
      <div class="lead text-secondary mb-5">
        <?= nl2br(e($event['description'])) ?>
      </div>
    </article>

    <!-- Registration form section -->
    <section>
      <h2 class="mb-4 fw-bold">Register for this Event</h2>
      <div class="card shadow-sm">
        <div class="card-body">
          <p class="text-muted mb-4">Fill out the form below to register for this event. We'll send you a confirmation.</p>
          <form method="post" action="<?= $base ?>/register">
            <!-- Hidden field to track which event is being registered for -->
            <input type="hidden" name="event_id" value="<?= e($event['id']) ?>">
            
            <!-- Full name input -->
            <div class="mb-3">
              <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
              <input id="name" name="name" type="text" class="form-control form-control-lg" placeholder="John Doe" required>
            </div>
            
            <!-- Email address input -->
            <div class="mb-4">
              <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input id="email" name="email" type="email" class="form-control form-control-lg" placeholder="john@example.com" required>
            </div>
            <div class="d-grid gap-2 d-sm-flex gap-2">
              <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                <i class="bi bi-check-circle"></i> Register Now
              </button>
              <a href="<?= $base ?>/" class="btn btn-outline-secondary btn-lg">Back to Events</a>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
</div>

<?php require __DIR__ . '/../_footer.php'; ?>
