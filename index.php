<?php include "config.php"; ?>
<?php
if (!isset($_SESSION["id_user"])) {
  header("Location: login.php");
  exit();
}
$id_user = $_SESSION["id_user"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task"])) {
  $task = $_POST["task"];
  $stmt = $conn->prepare("INSERT INTO tasks (id_user, title) VALUES (?, ?)");
  $stmt->bind_param("is", $id_user, $task);
  $stmt->execute();

  $_SESSION['msg'] = "Tarefa adicionada com sucesso!";

  header("Location: index.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task_newtt"], $_POST["task_id"])) {
  $task = $_POST["task_newtt"];
    $id = (int)$_POST["task_id"];

  $stmt = $conn->prepare("UPDATE tasks SET title=? WHERE id=? AND id_user=?");
  $stmt->bind_param("sii",$task, $id, $id_user );
  $stmt->execute();

  $_SESSION['msg'] = "Tarefa atualizada com sucesso!";
  header("Location: index.php");
  exit();
}


$stmt = $conn->prepare("SELECT * FROM tasks WHERE id_user=?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <div class="base-container">
      <h1>Minhas Tarefas</h1>
      <form method="post">
        <input type="text" name="task" placeholder="Nova tarefa">
        <button type="submit" class="btn-msf">Adicionar</button>
      </form>
      <form method="post">
      <?php while ($row = $result->fetch_assoc()):
        $state = "";
        $statecolor = '#AAB0FFFF';
        switch($row['state']){
          case 0:
            $state = "Iniciado";
            $statecolor = '#AAB0FFFF';
            break;
          case 1:
            $state = "Em andamento";
            $statecolor = '#5059D6FF';
            break;
          case 2:
            $state = "Concluido";
            $statecolor = '#0B1385FF';
            break;
        }

        ?>
        <div class="row align-items-center mb-2 task-row" data-id="<?= $row['id'] ?>">
          <div class="col-3 align-items-center justify-content-center titleshow">
            <p><?= htmlspecialchars($row["title"]) ?></p>
          </div>
          <div class="col-3 hdn align-items-center justify-content-center inputshow">
            <input type="text" name="task_newtt" value="<?= htmlspecialchars($row["title"]) ?>">
            <input type="hidden" name="task_id" value="<?= $row['id'] ?>">
          </div>
          <div class="col-3 align-items-center justify-content-center ">
            <input type="hidden" name="task_state" value="<?= $row['state'] ?>">
            <button type="button" class="btn btn-primary w-100 btn-state" style="background-color: <?= $statecolor?>; border: none"><?= htmlspecialchars($state) ?></button>
          </div>
          
          <div class="col-auto">
            <button type="button" class="btn btn-primary btn-edit">Editar</button>
          </div>
          <div class="col-auto">
            <a href="delete_task.php?id=<?= $row["id"] ?>" class="btn btn-danger btn-sm">Excluir</a>
          </div>
        </div>
      <?php endwhile; ?>
      </form>
      
      <a href="logout.php" class="btn-msf text-center d-inline-block">Sair</a>

      <div id="popup"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/functs.js"></script>
    <script>
      let msg = <?php echo isset($_SESSION['msg']) ? json_encode($_SESSION['msg']) : '""'; ?>;
      <?php unset($_SESSION['msg']); ?>

      if (msg) {
        showPopup(msg);
      }

      document.querySelectorAll(".btn-edit").forEach(button => {
        button.addEventListener("click", function() {
          const row = this.closest(".task-row");
          const textDiv = row.querySelector(".titleshow");
          const input = row.querySelector(".inputshow");

          if (input.classList.contains("hdn")) {
            input.classList.remove("hdn");
            textDiv.classList.add("hdn");
            input.focus();
          } else {
            input.classList.add("hdn");
            textDiv.classList.remove("hdn");
            if(this.textContent == "Salvar"){
              textDiv.children[0].textContent = input.children[0].value;
              const form = row.closest("form");
              form.submit();
            }
          }
        });
      });
      document.querySelectorAll(".btn-state").forEach(button => {
        button.addEventListener("click", function() {
          const row = this.closest(".task-row");
          const idtask = row.querySelector('[name="task_id"]').value;
          const statetask = parseInt(row.querySelector('[name="task_state"]').value);

          window.location.href = 'update_task.php?id=' + encodeURIComponent(idtask) + '&state=' + encodeURIComponent(statetask);
        });
      });
      document.querySelectorAll(".inputshow input").forEach(input => {
        input.addEventListener("input", function() {
          const row = this.closest(".task-row");
          const btn = row.querySelector(".btn-edit");
          const textDiv = row.querySelector(".titleshow");

          if (textDiv.textContent != this.value) {
            btn.textContent = "Salvar";
          } else {
            btn.textContent = "Editar";
          }
        });
      });
    </script> 
  </body>
</html>
