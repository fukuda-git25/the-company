<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <title>Register</title>
</head>
<body class="bg-light">
  <div style="height:100vh;"class="">
    <div class="row h-100 m-0">
      <div class="card w-25 m-auto">
        <div class="card-header bg-white border-0 py-3">
          <h1 class="text-center">redister</h1>
          <div class="card-body">
            <form action="../actions/register.php"method="post">
              <div class="mb-3">
                <label for="first-name" class="form-label">first name</label>
                <input type="text" name="first_name" id="first-name" class="form-control" required autofocus>
              </div>
              <div class="mb-3">
                <label for="last-name" class="form-label">last name</label>
                <input type="text" name="last_name" id="last-name" class="form-control" required autofocus>
              </div>
              <div class="mb-3">
                 <label for="username"class="form-label fw-bold">username</label>
                 <input type="text" name="username" id="username" class="form-control" maxlength="15" required autofocus>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">password</label>
                <input type="password" name="password" id="password" class="form-control" minlength="8" required autofocus>
                <div class="form-text">password must be at least 8 characters long.</div>
              </div>

              <button type="submit" class="btn btn-success w-100">register</button>

            </form>
            <p class="text-center mt-3 small">registered already? <a href="../views">log in.</a></p>

          </div>
        </div>

      </div>
    </div>
  </div>

  
</body>
</html>