<!doctype html>
    2 <html lang="en">
    3   <head>
    4     <meta charset="utf-8">
    5     <meta name="viewport" content="width=device-width, initial-scale=1">
    6     <title>Status do Cadastro</title>
    7     <link href="css/bootstrap.min.css" rel="stylesheet">
    8   </head>
    9   <body>
   10     <div class="container">
   11       <div class="row">
   12         <div class="col">
  <!doctype html>
  <html lang="pt-br">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Status do Cadastro</title>
      <link href="css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
      <div class="container">
        <div class="row">
          <div class="col">
  <?php
      // Inclui o arquivo de conexão
      include "conexao.php";

      // Só processa se for POST
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
          header('Location: index.php');
          exit;
      }

      // Pega os dados do formulário com fallback
      $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
      $endereco = isset($_POST['endereco']) ? trim($_POST['endereco']) : '';
      $telefone = isset($_POST['telefone']) ? trim($_POST['telefone']) : '';
      $email = isset($_POST['email']) ? trim($_POST['email']) : '';
      $dt_nascimento = isset($_POST['dt_nascimento']) ? trim($_POST['dt_nascimento']) : '';

      // Validação mínima
      if ($nome === '' || $email === '') {
          echo "<h1>Nome e e-mail são obrigatórios.</h1>";
      } else {
          // Prepara a query SQL de forma segura
          $sql = "INSERT INTO cadastro (nome, endereco, telefone, email, dt_nascimento) VALUES (?, ?, ?, ?, ?)";

          // Prepara a declaração
          $stmt = mysqli_prepare($conexao, $sql);

          // Verifica se a preparação foi bem-sucedida
          if ($stmt) {
              // Vincula os parâmetros
              mysqli_stmt_bind_param($stmt, "sssss", $nome, $endereco, $telefone, $email, $dt_nascimento);

              // Executa o comando
              if (mysqli_stmt_execute($stmt)) {
                  echo "<h1>Cadastro realizado com sucesso!</h1>";
              } else {
                  echo "<h1>Erro ao cadastrar: " . mysqli_stmt_error($stmt) . "</h1>";
              }

              // Fecha a declaração
              mysqli_stmt_close($stmt);
          } else {
              // Se a preparação falhar, mostra o erro
              echo "<h1>Erro na preparação da query: " . mysqli_error($conexao) . "</h1>";
          }
      }

      // Fecha a conexão
      mysqli_close($conexao);
  ?>
            <a href="index.php" class="btn btn-primary">Voltar para o início</a>
          </div>
        </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
  </html>