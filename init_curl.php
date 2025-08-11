<?php
$headers = [
    'User-Agent: lbmng',
    "authorization: token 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"
];
 $ch = curl_init();
 curl_setopt_array($ch,[
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_RETURNTRANSFER => true
 ]
 );

 return $ch;