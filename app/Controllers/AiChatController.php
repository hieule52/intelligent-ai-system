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

        // Nếu request là JSON từ AJAX
        $raw = file_get_contents("php://input");
        $json = json_decode($raw, true);

        if ($json && isset($json["message"])) {
            $userMessage = trim($json["message"]);
            if ($userMessage !== "") {
                $response = Gemini::ask($userMessage);

                // TRẢ VỀ JSON CHO AJAX
                echo $response;
                exit;
            }
        }

        // Nếu request là FORM submit truyền thống
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $userMessage = trim($_POST["message"] ?? "");

            if ($userMessage !== "") {
                $response = Gemini::ask($userMessage);
            }
        }

        // Render view lần đầu
        return $this->view("ai-chat", [
            "response" => $response,
            "userMessage" => $userMessage
        ]);
    }
}
