<?php
// Public Controller - Handles all public-facing pages (non-admin)
// These pages are accessible without authentication

require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Registration.php';

class PublicController
{
    /**
     * listEvents() - Display all upcoming events
     * Shows the main events page with cards for each upcoming event
     */
    public function listEvents()
    {
        $base = $_SERVER['APP_BASE'] ?? '';
        $events = Event::getUpcoming();  // Fetch all upcoming events from database
        require __DIR__ . '/../views/public/list.php';  // Render the events list view
    }

    /**
     * showEvent() - Display details for a single event
     * Shows the event page with full description and registration form
     */
    public function showEvent()
    {
        $base = $_SERVER['APP_BASE'] ?? '';
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;  // Get event ID from URL parameter
        $event = Event::getById($id);  // Fetch event from database
        if (!$event) {
            http_response_code(404);  // Return 404 if event doesn't exist
            echo 'Event not found';
            return;
        }
        require __DIR__ . '/../views/public/show.php';  // Render the event details view
    }

    /**
     * register() - Handle event registration form submission
     * Validates user input and creates a new registration record
     */
    public function register()
    {
        $base = $_SERVER['APP_BASE'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // Only allow POST requests (form submissions)
            header('Location: ' . $base . '/');
            exit;
        }
        
        // Extract and trim form data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $event_id = (int)($_POST['event_id'] ?? 0);

        // Server-side validation of registration form
        $errors = [];
        if ($name === '') $errors[] = 'Name is required.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if ($event_id <= 0) $errors[] = 'Invalid event.';

        // Verify that the event exists
        $event = Event::getById($event_id);
        if (!$event) $errors[] = 'Event not found.';

        // If there are validation errors, show the form again with error messages
        if (!empty($errors)) {
            require __DIR__ . '/../views/public/register_result.php';
            return;
        }

        // Create the registration record and show success page
        Registration::create($event_id, $name, $email);
        $registered_event = Event::getById($event_id);
        $registered_name = $name;
        require __DIR__ . '/../views/public/register_success.php';
    }
}
