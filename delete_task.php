<?php include "config.php"; ?>
<?php
  if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])){
    $idtask = $_GET["id"];
    $id_user = $_SESSION["id_user"];

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND id_user=?");
    $stmt->bind_param("ii", $idtask, $id_user);
    $stmt->execute();

    $_SESSION['msg'] = "Tarefa excluída!";
    header("Location: index.php");
    exit();
  }
?>