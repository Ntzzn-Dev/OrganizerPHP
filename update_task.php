<?php include "config.php"; ?>
<?php
  if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'], $_GET['state'])){
    $idtask = (int)$_GET["id"];
    $statetask = (int)$_GET["state"];
    $id_user = $_SESSION["id_user"];

    $newstatetask = ($statetask + 1) % 3;

    $stmt = $conn->prepare("UPDATE tasks SET state=? WHERE id=? AND id_user=?");
    $stmt->bind_param("iii", $newstatetask, $idtask, $id_user);
    $stmt->execute();

    header("Location: index.php");
    exit();
  }
?>