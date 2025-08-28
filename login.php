<?php include "config.php"; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
      $_SESSION['msg'] = "Login realizado com sucesso!";
      $_SESSION["id_user"] = $user["id"];
      header("Location: index.php");
      exit();
    } else {
      echo "Usuário ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  
  </head>
  <body>
    <form method="post" class="form-add">
    <h1 class="text-center display-3 fw-bold">LOGAR</h1>
      <input type="text" name="username" placeholder="Usuário">
      <input type="password" name="password" placeholder="Senha">
      <div class="btns-msf mt-2">
        <div class="row g-3">
          <div class="col">
            <button type="submit" class="btn-msf w-100">Entrar</button>
          </div>
          <div class="col">
            <a href="register.php" class="btn-msf w-100 text-center d-inline-block">Registrar</a>
          </div>
        </div>
      </div>
    </form>

    <div id="popup"></div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/functs.js"></script>
    <script>
      let msg = <?php echo isset($_SESSION['msg']) ? json_encode($_SESSION['msg']) : '""'; ?>;
      <?php unset($_SESSION['msg']); ?>

      if (msg) {
        showPopup(msg);
      }
    </script> 
  </body>
</html>

