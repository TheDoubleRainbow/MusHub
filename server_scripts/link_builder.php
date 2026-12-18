<?php
$client_id = getenv('VK_CLIENT_ID');
$client_secret = getenv('VK_CLIENT_SECRET');
$redirect_uri = 'http://hakaton2016/server_scripts/authorization.php';
$url = 'https://oauth.vk.com/authorize';
$params = array(
    'client_id'     => $client_id,
    'redirect_uri'  => $redirect_uri,
    'response_type' => 'code'
);
$link = $url . '?' . urldecode(http_build_query($params));