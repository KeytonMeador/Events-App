<?php
// Registration Model - Handles all database operations for event registrations

require_once __DIR__ . '/../config.php';

class Registration
{
    /**
     * create() - Create a new registration record
     * Stores a user's registration for an event
     * 
     * @param int $event_id The event ID
     * @param string $name The registrant's name
     * @param string $email The registrant's email
     * @return string The ID of the newly created registration
     */
    public static function create($event_id, $name, $email)
    {
        $pdo = getPDO();
        // Uses prepared statement to prevent SQL injection
        $stmt = $pdo->prepare('INSERT INTO registrations (event_id, name, email) VALUES (:event_id, :name, :email)');
        $stmt->execute([
            'event_id' => $event_id,
            'name' => $name,
            'email' => $email
        ]);
        return $pdo->lastInsertId();
    }

    /**
     * getByEvent() - Fetch all registrations for a specific event
     * 
     * @param int $event_id The event ID
     * @return array Array of registration records for this event
     */
    public static function getByEvent($event_id)
    {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM registrations WHERE event_id = :event_id ORDER BY registered_at ASC');
        $stmt->execute(['event_id' => $event_id]);
        return $stmt->fetchAll();
    }

    /**
     * getAllGrouped() - Fetch all registrations grouped by event
     * Joins with events table to get event details
     * Returns data structure grouped by event ID
     * 
     * @return array Multi-dimensional array with event data and registrations grouped together
     */
    public static function getAllGrouped()
    {
        $pdo = getPDO();
        // Joins registrations with events to get both registration and event details
        $stmt = $pdo->query('SELECT r.*, e.title, e.event_date FROM registrations r JOIN events e ON r.event_id = e.id ORDER BY e.event_date ASC, r.registered_at ASC');
        $rows = $stmt->fetchAll();
        
        // Group registrations by event ID for easier template rendering
        $grouped = [];
        foreach ($rows as $r) {
            $grouped[$r['event_id']]['event'] = ['title' => $r['title'], 'event_date' => $r['event_date']];
            $grouped[$r['event_id']]['registrations'][] = $r;
        }
        return $grouped;
    }
}
