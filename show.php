<?php 
$full_name = $_GET['fullname'];
$ch = require "init_curl.php";
 curl_setopt($ch, CURLOPT_URL, "https://api.github.com/repos/$full_name");

$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);

require "header.php";
?>
    <h1>Repository</h1>
    <dl>
        <dt>name</dt>
        <dd><?= $data['name']?></dd>
        <dt>description</dt>
        <dd><?= htmlspecialchars($data['description']) ?></dd>
        <a href="index.php">home</a>
        <form action="delete.php" method='post'>
            <input type="hidden" name="full_name" value="<?=$data['full_name']?>">
            <button type='submit' class="btn btn-danger">delete</button>
        </form>
    </dl>
<?php require "footer.php" ?>