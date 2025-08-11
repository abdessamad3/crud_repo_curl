<?php 
$full_name = $_GET['fullname'];
$ch = require "init_curl.php";
 curl_setopt($ch, CURLOPT_URL, "https://api.github.com/repos/$full_name");

$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);

require "header.php";
?>
    <h1>edit Repository</h1>
    <form action="update.php" method="post">
        <input type="hidden" name="full_name" value="<?= $full_name?>">
    <div class="mb-3">
    <label for="name" class="form-label">name</label>
    <input type="text" class="form-control" name="name" id="name" value="<?= $data['name']?>">
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">description</label>
    <textarea name="description" class="form-control" id="decription">
        <?= htmlspecialchars($data['description']) ?>
    </textarea>
  </div>
  <button type="submit" class="btn btn-primary">edit repository</button>
</form>
<?php require "footer.php" ?>