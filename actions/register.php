<?php
   include "../classes/user.php";

   //create an object
   $user = new User;

   //call the method
   $user->store($_POST);



?>