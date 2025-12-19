<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Groq;

class AiChatController extends Controller
{
    public function index()
    {
        $response = null;
        $userMessage = null;

        $raw = file_get_contents("php://input"); // Lấy dữ liệu raw từ request message
        $json = json_decode($raw, true); // Chuyển đổi dữ liệu raw thành mảng

        if ($json && isset($json["message"])) { // Kiểm tra có message trong mảng không
            $userMessage = trim($json["message"]); // Loại bỏ khoảng trắng
            if ($userMessage !== "") { // Kiểm tra message có rỗng không
                $response = Groq::ask($userMessage); // Gửi message đến Groq
                echo $response; // Trả về response
                exit;
            }
        }

        // if ($_SERVER["REQUEST_METHOD"] === "POST") { // sài html
        //     $userMessage = trim($_POST["message"] ?? "");
        //     if ($userMessage !== "") {
        //         $response = Groq::ask($userMessage);
        //     }
        // }

        return $this->view("ai/chat", [
            "response" => $response,
            "userMessage" => $userMessage
        ]);
    }
}
