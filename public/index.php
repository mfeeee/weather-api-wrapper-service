<?php

require_once __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

header('Content-Type: application/json; charset=utf-8');

if (empty($_GET['city'])) {
    http_response_code(400);
    $data = ["error" => "City parameter is required"];
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    die();
}

$city = $_GET['city'];

$cachedData = null;

try {
    $redis = new \Predis\Client();
    $cacheKey = "weather:{$city}";
    $cachedData = $redis->get($cacheKey);

} catch (\Exception $e) {
    error_log("Error capturing {$city} weather information: " . $e->getMessage());
}

if ($cachedData) {
    $weatherData = json_decode($cachedData, true);
    $source = 'cache';
} else {
    try {
        $service = new \WeatherApp\WeatherService();

        $rawResponse = $service->fetchWeather($city);

        if(isset($redis)) {
            $redis->setex($cacheKey, $_ENV['CACHE_EXPIRATION'], $rawResponse);
        }

        $source = 'api';
        $weatherData = json_decode($rawResponse, true);

    } catch (\Exception $e) {
        http_response_code(502);
        echo json_encode(["error" => "External Weather API is unavailable"]);
        die();
    }
    
}   

$finalResponse = [
    "message" => "Fetching weather for $city...",
    "status" => "success",
    "source" => $source,
    "data" => $weatherData
];

echo json_encode($finalResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
