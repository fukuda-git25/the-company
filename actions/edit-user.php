<?php
   include"../classes/user.php";

   $user = new User;

   //call the method
   $user->update($_POST,$_FILES);
?>