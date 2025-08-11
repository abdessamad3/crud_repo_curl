<?php 

$ch = require "init_curl.php";
 curl_setopt($ch,CURLOPT_URL,'https://api.github.com/user/repos');

$response = curl_exec($ch);
curl_close($ch);
$datas = json_decode($response, true);
// foreach($data as $data){
//     echo $data['full_name']. ' ' 
//     .$data['owner']['login']."<br>";
// }
require "header.php";
?>

    <h1>Repository</h1>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <td scope="col">name</td>
                <td scope="col">owner</td>
                <td scope="col">description</td>
                <td></td>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($datas as $data):?>
                <tr scope="row">
                    <td><a href="show.php?fullname=<?= $data['full_name']?>" class="link-body-emphasis link-offset-2 link-underline-opacity-25 link-underline-opacity-75-hover"> <?= $data['name']?></a></td>
                    <td> <?= $data['owner']['login']?></td>
                    <td> <?= htmlspecialchars($data['description'])?></td>
                    <td>
                        <a href="edit.php?fullname=<?= $data['full_name']?>">update</a>
                        <form action="delete.php" method="post">
                            <input type="hidden" name="full_name" value="<?= $data['full_name']?>">
                            <button class='btn btn-danger' type="submit">Delete</button>
                        </form>

                    </td>
                </tr>

            <?php endforeach;?>
        </tbody>
    </table>
    <a href="new.php">new repo</a>
    <?php require "footer.php" ?>