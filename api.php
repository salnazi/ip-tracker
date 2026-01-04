<?php

$user_ip = "49.37.194.168";
$my_api_token = "4224a9a8de663b";

//https://ipinfo.io/developers/lite-api
//https://api.ipinfo.io/lite/49.37.194.168?token=4224a9a8de663b
//echo "https://api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}";

$details_lite = json_decode(file_get_contents("https://api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}"), true);

$details_lite_v4 = json_decode(file_get_contents("https://v4.api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}"), true);

$details_lite_v6 = json_decode(file_get_contents("https://v6.api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}"), true);

$details = json_decode(file_get_contents("https://ipinfo.io/{$user_ip}/json"), true);

echo "https://api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}";
echo "\n";
print_r($details_lite);

echo "https://v4.api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}";
echo "\n";
print_r($details_lite_v4);

echo "https://v6.api.ipinfo.io/lite/{$user_ip}?token={$my_api_token}";
echo "\n";
print_r($details_lite_v6);

echo "https://ipinfo.io/{$user_ip}/json";
echo "\n";
print_r($details);

?>