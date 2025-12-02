<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Gemini;

class AiChatController extends Controller
{
    public function index()
    {
        $response = null;
        $userMessage = null;

        $raw = file_get_contents("php://input");
        $json = json_decode($raw, true);

        if ($json && isset($json["message"])) {
            $userMessage = trim($json["message"]);
            if ($userMessage !== "") {
                $response = Gemini::ask($userMessage);
                echo $response;
                exit;
            }
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $userMessage = trim($_POST["message"] ?? "");
            if ($userMessage !== "") {
                $response = Gemini::ask($userMessage);
            }
        }

        return $this->view("ai-chat", [
            "response" => $response,
            "userMessage" => $userMessage
        ]);
    }
}
