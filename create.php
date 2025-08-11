<?php
    
$ch = require "init_curl.php";
 curl_setopt($ch,CURLOPT_URL,'https://api.github.com/user/repos');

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
if($status_code !== 201){
    echo "unexpected status code : ";
    var_dump($datas);
    exit;
}
?>

<?php require "header.php"?>
    <h3>New Repository</h3>
    <p>repository created successfully
        <a href="show.php?fullname=<?= $datas['full_name']?>">show new repo</a>
    </p>
<?php require "footer.php"?>