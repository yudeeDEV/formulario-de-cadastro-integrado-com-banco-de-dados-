<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="container">
      <div class="row">
        <div class="col">
            <h1>Cadastro</h1>
            <form action="cadastro_script.php" method="POST">
                <div class="mb-3 mb-6">
                  <label for="nome" class="mb-2">Nome:</label>
                  <input type="text" class="form-control" name="nome" placeholder="Digite seu nome">
                </div>

                <div class="mb-3 mb-6">
                  <label for="endereco" class="mb-2">Endereço:</label>
                  <input type="text" class="form-control" name="endereco" placeholder="Digite seu Endereço">
                </div>

                <div class="mb-3 mb-6">
                  <label for="telefone" class="mb-2">Telefone:</label>
                  <input type="number" class="form-control" name="telefone" placeholder="Digite seu Telefone">
                </div>

                <div class="mb-3 mb-6">
                  <label for="email" class="mb-2">Email:</label>
                  <input type="email" class="form-control" name="email" placeholder="Digite seu email">
                </div>
                
                <div class="mb-3 mb-6">
                  <label for="dt_nascimento" class="mb-2">Data de nascimento:</label>
                  <input type="date" class="form-control" name="dt_nascimento" placeholder="Digite sua data de nascimento">
                </div>
                
                <div class="mb-3 mb-6">
                  <input type="submit" class="form-control btn_button" value="Cadastrar">
                </div>
            </form>
        </div><!--fim do col -->
      </div><!-- fim dorow -->
    </div><!-- fim do container -->
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  </body>
</html>