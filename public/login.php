<?php
require_once __DIR__ . '/../app/config/conexao.php';
require_once __DIR__ . '/../app/config/auth.php';

$paginaAtual = 'login';
$erro=null;
if($_SERVER['REQUEST_METHOD']==="POST"){
  $email= trim($_POST['email']?? '');
  $senha= $_POST['senha']?? '';
  if(login($conn, $email, $senha)){
    header("Location: /index.php");
    exit;
  }
  else{
    $erro= "E-mail ou senha invalidos!";
  }
}


?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="stylesheet" href="./assets/css/reset.css">
  <link rel="stylesheet" href="./assets/css/login.css">
  <link rel="stylesheet" href="./assets/css/header.css">
  <link rel="stylesheet" href="./assets/css/footer.css">
  <title>Login - Fast Food</title>
</head>

<body>
  <main class="cadastro-container">

   <section class="bem-vindo">
      <h2>Bem-vindo de volta!</h2>
      <p>Não possui uma conta?</p>
      <a href="/criar-conta.php">
      <button class="outro-cadastrar">Cadastrar</button></a>
    </section>

    <div class="esquerda">
      <section class="form">
        <h2>Login</h2>

        <form class="blocos" method="post">

          <div class="grupo">
            <input type="email" name="email" placeholder="Digite seu e-mail" required>
            <img src="/assets/imagens/email.png" alt="">
          </div>

          <div class="grupo">
            <input type="password" name="senha" placeholder="Senha" required>
            <img src="/assets/imagens/cadeado.png" alt="">
          </div>
      </section>

      <section >
      
        <button class="cadastrar">Entrar</button>
        </form>
        <?php if (isset($erro)): ?>
          <p><?= $erro ?> </p>
          <?php endif; ?>
      </section>
    </div>
   
  </main>

</body>

</html>
