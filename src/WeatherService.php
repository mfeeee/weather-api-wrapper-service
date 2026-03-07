<?php

namespace WeatherApp;

class WeatherService {

    function fetchWeather($city) {
        $API_KEY = $_ENV['WEATHER_API_KEY'];
        $url = "https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/{$city}?key={$API_KEY}";
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', $url);
        return $response->getBody()->getContents();
    }
}