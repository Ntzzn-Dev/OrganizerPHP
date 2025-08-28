<?php include "config.php"; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    
    if ($stmt->execute()) {
      $_SESSION['msg'] = "Cadastro realizado com sucesso!";
      header("Location: login.php");
      exit();
    } else {
      echo "Erro: " . $stmt->error;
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
    <h1 class="text-center display-3 fw-bold">REGISTRAR</h1>
      <input type="text" name="username" placeholder="Usuário" required>
      <input type="password" name="password" placeholder="Senha" required>
      <div class="btns-msf mt-2">
        <div class="row g-3">
          <div class="col">
            <button type="submit" class="btn-msf w-100">Registrar</button>
          </div>
          <div class="col">
            <a href="login.php" class="btn-msf w-100 text-center d-inline-block">Logar</a>
          </div>
        </div>
      </div>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>