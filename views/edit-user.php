<?php
session_start();
require '../classes/user.php';

$user_obj = new User;
$user = $user_obj->getUser();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="stylesheet" href="../assets/css/style.css">
  <title>edit user</title>
</head>

<body>
  <nav class="navbar navbar-expand-md navbar-dark bg-dark" style="margin-bottom: 80px;">
    <div class="container">
      <a href="dashboard.php" class="navbar-brand">
        <h1 class="h3">the company</h1>
      </a>

      <div class="navbar-nav">
        <span class="navbar-text"><?= $_SESSION['full_name'] ?></span>
        <form action="../actions/logout.php" method="post" class="d-flex ms-2">
          <button type="submit" class="text-danger bg-transparent border-0">log out</button>
        </form>
      </div>
    </div>
  </nav>

  <main class="row justify-content-center gx-0">
    <div class="col-4">
      <h2 class="text-center mb-4">edit user</h2>

      <form action="../actions/edit-user.php" method="post" enctype="multipart/form-data">
        <div class="row justify-content-center mb-3">
          <div class="col-6">
          <?php
          if ($user['photo']) {
          ?>
            <img src="../assets/images/<?= $user['photo'] ?>" alt="<?= $user['photo'] ?>" class="d-block mx-auto edit-photo">
          <?php
          } else {
          ?>
            <i class="fa-solid fa-user text-secondary d-block text-center edit-icon"></i>
          <?php
          }
          ?>
          <input type="file" name="photo" class="form-control mt-2" accept="image/*">
          </div>
        </div>
        <div class="mb-3">
          <label for="first-name"class="form-label">first name</label>
          <input type="text"name="first_name"id="first_name"class="form-control"value="<?=$user['first_name']?>" required autofocus>
        </div>
        <div class="mb-3">
         <label for="last-name"class="form-label">last name</label>
          <input type="text"name="last_name"id="last_name"class="form-control"value="<?=$user['last_name']?>"required>

        </div>

           <div class="mb-3">
            <label for="username"class="form-label fw-bold">username</label>
            <input type="text" name="username"id="username"class="form-control fw-bold" maxlength="15" value="<?= $user['username']?>" required>
           </div>
           <div class="text-end">
            <a href="dashboard.php"class="btn btn-secondary btn-sm">cancel</a>
            <button type="submit" class="btn btn-warning btn-sm">save</button>
           </div>
      </form>
    </div>

  </main>
</body>

</html>