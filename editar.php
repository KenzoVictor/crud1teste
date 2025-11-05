<?php
    include 'conexao.php';
    $id = "";
    $nome = "";
    $email = "";
    $error = "";
    $sucesso = "";

    // Get data for editing
    if(isset($_GET['id'])){
        $id = intval($_GET['id']);
        $sql = "SELECT * FROM crud1 WHERE id = $id";
        $query = mysqli_query($conn, $sql);
        if($query && mysqli_num_rows($query) > 0){
            $row = mysqli_fetch_assoc($query);
            $nome = $row['nome'];
            $email = $row['email'];
        } else {
            $error = "Registro não encontrado.";
        }
    }

    // Update data
    if(isset($_POST['submit']) && isset($_POST['id'])){
        $id = intval($_POST['id']);
        $nome = mysqli_real_escape_string($conn, $_POST['nome']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        
        $sql = "UPDATE crud1 SET nome = '$nome', email = '$email' WHERE id = $id";
        $query = mysqli_query($conn, $sql);
        
        if($query){
            header("Location: index.php");
            exit();
        } else {
            $error = "Erro ao editar dados: " . mysqli_error($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>testecrud - Editar</title>
</head>
<body class="bg-dark">
    
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">CRUDTESTE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="criar.php">Criar</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
      <?php if(!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
          <?php echo $error; ?>
        </div>
      <?php endif; ?>
      <?php if(!empty($sucesso)): ?>
        <div class="alert alert-success" role="alert">
          <?php echo $sucesso; ?>
        </div>
      <?php endif; ?>
      <form method="POST" action="editar.php" class="bg-dark text-light p-4 rounded">
        <input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>">
        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input type="text" name="nome" class="form-control bg-dark text-light border-secondary" required value="<?php echo htmlspecialchars($nome); ?>">
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email</label>
          <input type="email" name="email" class="form-control bg-dark text-light border-secondary" id="exampleInputEmail1" aria-describedby="emailHelp" required value="<?php echo htmlspecialchars($email); ?>">
        </div>
        <div class="text-center">
          <button type="submit" name="submit" class="btn btn-primary">Atualizar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>