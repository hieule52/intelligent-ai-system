<?php

$router->get('/', 'HomeController@index');
$router->get('/about', 'AboutController@about');

// Assistant AI routes
$router->get('/assistantai', 'AssistantAIController@index');
$router->get('/ai/chat', 'AssistantAIController@chat');
$router->get('/ai/text-to-speech', 'AssistantAIController@textToSpeech');
$router->get('/ai/image-generator', 'AssistantAIController@imageGenerator');
