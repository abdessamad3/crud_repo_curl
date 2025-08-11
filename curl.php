<?php
$payload = json_encode([
    "title" => 'Updated title',
]);
$headers = [
    "Content-type: application/json; charset = UTF-8"
];
$ch  = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://jsonplaceholder.typicode.com/posts/1",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "PATCH",
       CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => $headers,
    // CURLOPT_HEADER => true
 
]);
$data = curl_exec($ch);
curl_close($ch);
var_dump($data);

?>  