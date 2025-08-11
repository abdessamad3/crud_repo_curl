<?php require "header.php"?>
<h4>New Repository</h4>
<form action="create.php" method="post">
    <div class="mb-3">
    <label for="name" class="form-label">name</label>
    <input type="text" class="form-control" name="name" id="name">
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">description</label>
    <textarea name="description" class="form-control" id="decription"></textarea>
  </div>
  <button type="submit" class="btn btn-primary">new repository</button>
</form>
<?php require 'footer.php' ?>