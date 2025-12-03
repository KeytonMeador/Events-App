<?php
// Event Model - Handles all database operations for events

require_once __DIR__ . '/../config.php';

class Event
{
    /**
     * getUpcoming() - Fetch all upcoming events ordered by date
     * Only returns events with a date/time in the future
     * 
     * @return array Array of event records
     */
    public static function getUpcoming()
    {
        $pdo = getPDO();
        // Uses prepared statement to prevent SQL injection
        $stmt = $pdo->prepare('SELECT * FROM events WHERE event_date >= :now ORDER BY event_date ASC');
        $stmt->execute(['now' => date('Y-m-d H:i:s')]);
        return $stmt->fetchAll();
    }

    /**
     * getById() - Fetch a single event by ID
     * 
     * @param int $id Event ID
     * @return array|false Event record or false if not found
     */
    public static function getById($id)
    {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * create() - Create a new event in the database
     * 
     * @param array $data Event data with keys: title, event_date, location, description
     * @return string The ID of the newly created event
     */
    public static function create($data)
    {
        $pdo = getPDO();
        // Uses prepared statement with named placeholders for security
        $stmt = $pdo->prepare('INSERT INTO events (title, event_date, location, description) VALUES (:title, :event_date, :location, :description)');
        $stmt->execute([
            'title' => $data['title'],
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'description' => $data['description']
        ]);
        return $pdo->lastInsertId();
    }

    /**
     * update() - Update an existing event
     * 
     * @param int $id Event ID to update
     * @param array $data Event data with keys: title, event_date, location, description
     * @return bool True on success
     */
    public static function update($id, $data)
    {
        $pdo = getPDO();
        $stmt = $pdo->prepare('UPDATE events SET title=:title, event_date=:event_date, location=:location, description=:description WHERE id=:id');
        return $stmt->execute([
            'title' => $data['title'],
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'description' => $data['description'],
            'id' => $id
        ]);
    }

    /**
     * delete() - Delete an event from the database
     * 
     * @param int $id Event ID to delete
     * @return bool True on success
     */
    public static function delete($id)
    {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM events WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
