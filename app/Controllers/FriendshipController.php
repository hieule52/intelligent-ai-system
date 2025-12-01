<?php

require_once __DIR__ . '/../Models/FriendshipModel.php';

class FriendshipController
{
    private $friendModel;

    public function __construct()
    {
        $this->friendModel = new FriendshipModel();
    }

    public function index()
    {
        $user_id = $_SESSION['user_id'];

        $friends = $this->friendModel->getFriends($user_id);
        $requests = $this->friendModel->getRequests($user_id);
        $suggestions = $this->friendModel->getSuggestions($user_id);

        require_once __DIR__ . '/../Views/friends/connect.php';
    }

    public function send($friend_id)
    {
        $this->friendModel->sendRequest($_SESSION['user_id'], $friend_id);
        header("Location: /friends");
    }

    public function accept($friend_id)
    {
        $this->friendModel->accept($_SESSION['user_id'], $friend_id);
        header("Location: /friends");
    }

    public function decline($friend_id)
    {
        $this->friendModel->decline($_SESSION['user_id'], $friend_id);
        header("Location: /friends");
    }
}
