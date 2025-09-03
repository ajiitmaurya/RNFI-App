<?php

namespace App\Http\Controllers;

abstract class Controller
{
protected function RNFIApi($method, $route, $body = [])
{
    $request_type = strtoupper($method);
    $url = rtrim(env('RNFI_API', 'http://127.0.0.1:8001/api/'), '/') . '/' . ltrim($route, '/');
    $data = session('data');
    $header = [
        "Content-Type: application/json"
    ];
    if(!empty($data['token'])){
         $header = [
        "Content-Type: application/json",
        "Authorization: Bearer {$data['token']}"
    ];
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $request_type,
        CURLOPT_HTTPHEADER => $header,
    ]);

    // Only send body for POST, PUT, PATCH
    if (in_array($request_type, ['POST', 'PUT', 'DELETE'])) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($curl);
    $err = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($err || $httpCode >= 400) {
        return [
            'success' => false,
            'error' => $err ?: "HTTP code $httpCode"
        ];
    }

    return json_decode($response, true);
}

}
