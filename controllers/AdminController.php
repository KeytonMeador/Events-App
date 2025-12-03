<?php
// Admin Controller - Handles all admin-only pages requiring authentication
// All methods in this controller require the user to be logged in

require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Registration.php';

class AdminController
{
    /**
     * ensureLoggedIn() - Private method that checks if user is authenticated
     * Redirects to login page if user is not logged in
     */
    private function ensureLoggedIn() 
    {
        if (empty($_SESSION['admin_logged_in'])) {
            $base = $_SERVER['APP_BASE'] ?? '';
            header('Location: ' . $base . '/admin/login');
            exit;
        }
    }

    /**
     * login() - Handle admin login page and form submission
     * Validates credentials and creates session if valid
     */
    public function login()
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Verify credentials against database using bcrypt password hashing
            if (Admin::verifyCredentials($username, $password)) {
                $_SESSION['admin_logged_in'] = true;  // Set session to mark user as logged in
                $base = $_SERVER['APP_BASE'] ?? '';
                header('Location: ' . $base . '/admin/events');  // Redirect to events management
                exit;
            }
            $error = 'Invalid username or password.';
        }
        require __DIR__ . '/../views/admin/login.php';
    }

    /**
     * logout() - End the admin session and redirect to home page
     */
    public function logout()
    {
        session_destroy();  // Destroy the session completely
        $base = $_SERVER['APP_BASE'] ?? '';
        header('Location: ' . $base . '/');
        exit;
    }

    /**
     * events() - Display all events for management
     * Shows event management page with create/edit/delete options
     */
    public function events()
    {
        $this->ensureLoggedIn();  // Require authentication
        $base = $_SERVER['APP_BASE'] ?? '';
        $events = Event::getUpcoming();  // Fetch all upcoming events
        require __DIR__ . '/../views/admin/events.php';
    }
        $events = Event::getUpcoming();  // Fetch all upcoming events
        require __DIR__ . '/../views/admin/events.php';
    }

    /**
     * createEvent() - Handle event creation page and form submission
     * Displays form for creating new events and validates submitted data
     */
    public function createEvent()
    {
        $this->ensureLoggedIn();  // Require authentication
        $base = $_SERVER['APP_BASE'] ?? '';
        $errors = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Extract and trim form data
            $title = trim($_POST['title'] ?? '');
            $event_date = trim($_POST['event_date'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            // Server-side validation of event data
            if ($title === '') $errors[] = 'Title required.';
            if ($event_date === '') $errors[] = 'Date required.';
            if ($location === '') {
                $errors[] = 'Location required.';
            } elseif (strlen($location) < 3) {
                $errors[] = 'Location must be at least 3 characters.';
            } elseif (!preg_match('/[a-zA-Z]/i', $location)) {
                $errors[] = 'Location must contain at least one letter.';
            }
            if ($description === '') $errors[] = 'Description required.';
            
            // If no validation errors, create the event and redirect
            if (empty($errors)) {
                Event::create([
                    'title' => $title,
                    'event_date' => $event_date,
                    'location' => $location,
                    'description' => $description
                ]);
                header('Location: ' . $base . '/admin/events');  // Redirect to events list
                exit;
            }
        }
        require __DIR__ . '/../views/admin/event_form.php';  // Show form (with errors if any)
    }

    /**
     * editEvent() - Handle event editing page and form submission
     * Displays form populated with existing event data and validates updates
     */
    public function editEvent()
    {
        $this->ensureLoggedIn();  // Require authentication
        $base = $_SERVER['APP_BASE'] ?? '';
        
        // Get event ID from POST data (form submission) or GET parameter (initial page load)
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
        
        // Fetch the event to ensure it exists
        $event = Event::getById($id);
        if (!$event) {
            echo 'Event not found';
            return;
        }
        
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Extract and trim form data
            $title = trim($_POST['title'] ?? '');
            $event_date = trim($_POST['event_date'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            // Server-side validation of event data
            if ($title === '') $errors[] = 'Title required.';
            if ($event_date === '') $errors[] = 'Date required.';
            if ($location === '') {
                $errors[] = 'Location required.';
            } elseif (strlen($location) < 3) {
                $errors[] = 'Location must be at least 3 characters.';
            } elseif (!preg_match('/[a-zA-Z]/i', $location)) {
                $errors[] = 'Location must contain at least one letter.';
            }
            if ($description === '') $errors[] = 'Description required.';
            
            // If no validation errors, update the event and redirect
            if (empty($errors)) {
                Event::update($id, [
                    'title' => $title,
                    'event_date' => $event_date,
                    'location' => $location,
                    'description' => $description
                ]);
                header('Location: ' . $base . '/admin/events');  // Redirect to events list
                exit;
            }
        }
        require __DIR__ . '/../views/admin/event_form.php';  // Show form (with errors if any)
    }

    /**
     * deleteEvent() - Handle event deletion
     * Deletes an event from the database and redirects to events list
     */
    public function deleteEvent()
    {
        $this->ensureLoggedIn();  // Require authentication
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        // Delete the event if ID is valid
        if ($id > 0) {
            Event::delete($id);
        }
        
        $base = $_SERVER['APP_BASE'] ?? '';
        header('Location: ' . $base . '/admin/events');  // Redirect to events list
        exit;
    }

    /**
     * registrations() - Display all event registrations
     * Shows registrations grouped by event with user details
     */
    public function registrations()
    {
        $this->ensureLoggedIn();  // Require authentication
        $base = $_SERVER['APP_BASE'] ?? '';
        $grouped = Registration::getAllGrouped();  // Fetch all registrations grouped by event
        require __DIR__ . '/../views/admin/registrations.php';  // Render the registrations view
    }
}
