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
$service = new \WeatherApp\WeatherService();

$weatherData = json_decode($service->fetchWeather($city), true);

$finalResponse = [
    "message" => "Fetching weather for $city...",
    "status" => "success",
    "data" => $weatherData
];

echo json_encode($finalResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
