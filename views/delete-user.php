<?php
  session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="stylesheet" href="../assets/css/style.css">
  <title>delete user </title>
</head>
<body>
  <nav class="navbar navbar-expand-md navbar-dark bg-dark" style="margin-bottom: 80px;">
    <div class="container">
      <a href="dashboard.php" class="navbar-brand"><h1 class="h3">the company</h1>
    </a>

    <div class="navbar-nav">
      <span class="navbar-text"><?= $_SESSION['full_name']?></span>
      <form action="../actions/logout.php" method="post"class="d-flex ms-2">
        <button type="submit" class="text-danger bg-transparent border-0">log out</button>
      </form>
    </div>   
    </div>
  </nav>

  <main class="row justify-content-center gx-0">
    <div class="col-4 text-center">
      <i class="fa-solid fa-triangle-exclamation text-warning display-4 d-block mb-2"></i>
      <h2 class="text-danger mb-5">delete account</h2>
      <p class="fw-bold">are you sure you want to delete your account?</p>
    </div>
    <div class="row">
      <div class="col">
        <a href="dashboard.php" class="btn btn-secondary w-100">cancel</a>
      </div>
      <div class="col">
        <form action="../actions/delete-user.php" method="post">
          <button type="submit" class="btn btn-outline-danger w-100 ">delete</button>
        </form>
      </div>
    </div>
  </main>
  
</body>
</html>