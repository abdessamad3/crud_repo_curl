<?php
    
$ch = require "init_curl.php";
 curl_setopt($ch,CURLOPT_URL,"https://api.github.com/repos/{$_POST['full_name']}");
curl_setopt($ch,CURLOPT_CUSTOMREQUEST, 'DELETE');

$response = curl_exec($ch);
$status_code = curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
curl_close($ch);
$datas = json_decode($response, true);
if($status_code !== 204){
    echo "unexpected status code : ";
    var_dump($datas);
    exit;
}
?>

<?php require "header.php"?>
    <h3>delelte Repository</h3>
    <p>repository deleted successfully
        <a href="index.php">home</a>
    </p>
<?php require "footer.php"?>