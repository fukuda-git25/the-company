<?php
 session_start();

include "../classes/user.php";

  //create an object
  $user = new User;

  //call the method
  $user->logout();


?>
