<?php

require_once __DIR__ . '/../../core/Database.php';

class FriendshipModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getFriends($user_id)
    {
        $sql = "
            SELECT u.id, u.username, u.avatar
            FROM friendships f
            JOIN users u ON 
                (u.id = f.friend_id)
            WHERE f.user_id = ? AND f.status = 'accepted'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getRequests($user_id)
    {
        $sql = "
            SELECT u.id, u.username, u.avatar
            FROM friendships f
            JOIN users u ON u.id = f.user_id
            WHERE f.friend_id = ? AND f.status = 'pending'
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getSuggestions($user_id)
    {
        $sql = "
            SELECT id, username, avatar
            FROM users
            WHERE id != ?
              AND id NOT IN (
                SELECT friend_id FROM friendships WHERE user_id = ?
                UNION
                SELECT user_id FROM friendships WHERE friend_id = ?
              )
            LIMIT 10
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id, $user_id, $user_id]);
        return $stmt->fetchAll();
    }

    public function sendRequest($user_id, $friend_id)
    {
        $stmt = $this->db->prepare("INSERT INTO friendships (user_id, friend_id, status, created_at) VALUES (?, ?, 'pending', NOW())");
        return $stmt->execute([$user_id, $friend_id]);
    }

    public function accept($user_id, $friend_id)
    {
        // Update pending → accepted
        $stmt = $this->db->prepare("
            UPDATE friendships 
            SET status='accepted'
            WHERE user_id = ? AND friend_id = ?
        ");
        $stmt->execute([$friend_id, $user_id]);

        // Thêm chiều ngược lại
        $stmt = $this->db->prepare("
            INSERT INTO friendships (user_id, friend_id, status, created_at)
            VALUES (?, ?, 'accepted', NOW())
        ");
        return $stmt->execute([$user_id, $friend_id]);
    }

    public function decline($user_id, $friend_id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM friendships
            WHERE user_id = ? AND friend_id = ? AND status='pending'
        ");
        return $stmt->execute([$friend_id, $user_id]);
    }
}
