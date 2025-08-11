<?php
    
$ch = require "init_curl.php";
 curl_setopt($ch,CURLOPT_URL,"https://api.github.com/repos/{$_POST['full_name']}");
curl_setopt($ch,CURLOPT_CUSTOMREQUEST, 'PATCH');
 curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($_POST));

$response = curl_exec($ch);
$status_code = curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
curl_close($ch);
$datas = json_decode($response, true);
if($status_code === 422){
    echo "invalid data :";
    print_r($datas['errors']);
    exit;
}
if($status_code !== 200){
    echo "unexpected status code : ";
    var_dump($datas);
    exit;
}
?>

<?php require "header.php"?>
    <h3>update Repository</h3>
    <p>repository updated successfully
        <a href="show.php?fullname=<?= $datas ['full_name']?>">show updated  repo</a>
    </p>
<?php require "footer.php"?>