<?php

class AssistantAIController
{
    public function index()
    {
        require_once __DIR__ . '/../Views/assistantai.php';
    }

    public function chat()
    {
        require_once __DIR__ . '/../Views/ai/chat.php';
    }

    public function textToSpeech()
    {
        require_once __DIR__ . '/../Views/ai/text-to-speech.php';
    }

    public function imageGenerator()
    {
        require_once __DIR__ . '/../Views/ai/image-generator.php';
    }
}
