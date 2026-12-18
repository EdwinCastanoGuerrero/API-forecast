<?php

class WeatherAPI
{


    public static function getWeatherForecast($cidade = 'Londrina', $dias = 1)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://api.weatherapi.com/v1/forecast.json?key=" . API_KEY . "&q={$cidade}&days={$dias}",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        if ($err) {
            return [
                'error' => true,
                'message' => "Erro ao executar requisição: " . $err,
                'data' => null
            ];
        } else {
            return [
                'error' => false,
                'data' => $response,
                'message' => "Requisição executada com sucesso!"
            ];
        }
    }
}
