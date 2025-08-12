<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <title>login</title>
</head>
<body>
  <div class="bg-light">
    <div style="height:100vh;">
      <div class="row h-100 m-0">
        <dic class="card w-25 m-auto">
          <div class="card-header bg-white border-0 py-3">
            <h1 class="text-center">login</h1>
          </div>
          <div class="card-body">
            <form action="../actions/login.php"method="post">
             <input type="text" name="username" placeholder="username" class="form-control mb-2" required autofocus>
             <input type="password" name="password" placeholder="password" class="form-control mb-5">

             <button type="submit" class="btn btn-primary w-100" name="login">log in </button>

            </form>
            <p class="text-center mt-3 small"><a href="register.php">create</a></p>
          </div>
        </dic>
      </div>
    </div>
  </div>
  
</body>
</html>