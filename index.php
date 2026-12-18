<?php

require_once 'inc/config.php';
require_once 'inc/api.php';

$cidade = 'Londrina';
$dias = 5;

$response = WeatherAPI::getWeatherForecast($cidade, $dias);

if ($response['error']) {
    echo "Erro: " . $response['message'];
    exit;
} else {
    $data = json_decode($response['data'], true);
    echo "<h1>Previsão do tempo para {$cidade} nos próximos {$dias} dias:</h1>";
    foreach ($data['forecast']['forecastday'] as $forecast) {
        echo "<p>Data: " . $forecast['date'] . "</p>";
        echo "<p>Condição: " . $forecast['day']['condition']['text'] . "</p>";
        echo "<p>Temperatura máxima: " . $forecast['day']['maxtemp_c'] . "°C</p>";
        echo "<p>Temperatura mínima: " . $forecast['day']['mintemp_c'] . "°C</p>";
        echo "<hr>";
    }
}
