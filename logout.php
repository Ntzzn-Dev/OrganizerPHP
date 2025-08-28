<?php include "config.php"; ?>
<?php 
  unset($_SESSION['id_user']);
  $_SESSION['msg'] = "Deslogado com sucesso!";
  header("Location: login.php");
  exit();
?>