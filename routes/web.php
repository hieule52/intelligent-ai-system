<?php

$router->get('/', 'HomeController@index');
$router->get('/about', 'AboutController@about');

// Assistant AI routes
$router->get('/assistantai', 'AssistantAIController@index');
$router->get('/ai/chat', 'AssistantAIController@chat');
$router->get('/ai/text-to-speech', 'AssistantAIController@textToSpeech');
$router->get('/ai/image-generator', 'AssistantAIController@imageGenerator');
// Routes mới cho User
$router->get('/register', 'UserController@showRegister');
$router->post('/register', 'UserController@register');
$router->get('/login', 'UserController@showLogin');
$router->post('/login', 'UserController@login');
$router->get('/logout', 'UserController@logout');  // Tùy chọn
// Profile routes (POST update đã có)
$router->get('/profile', 'ProfileController@index');
$router->post('/profile', 'ProfileController@update');  // Giờ handle file
//AI chat route
$router->get('/ai-chat', 'AiChatController@index');
$router->post('/ai-chat', 'AiChatController@index');
// Friendship routes
$router->get('/friends', 'FriendshipController@index');

$router->get('/friend/send/{id}', 'FriendshipController@send');
$router->get('/friend/accept/{id}', 'FriendshipController@accept');
$router->get('/friend/decline/{id}', 'FriendshipController@decline');
