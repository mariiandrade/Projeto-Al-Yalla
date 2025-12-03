<?php
require_once __DIR__ . '/../app/config/conexao.php';
require_once __DIR__ . '/../app/config/auth.php';

$paginaAtual = "criar-conta";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['senha'];
  $bairro = trim($_POST['bairro'] ?? '');
  $logradouro = trim($_POST['logradouro'] ?? '');
  $numero = trim($_POST['numero'] ?? '');
  $complemento = trim($_POST['complemento'] ?? '');
  if ($nome === '' || $email === '' || $senha === '' || $bairro === '' || $logradouro === '' || $numero === '') {
    $erro = "Preencha todos os campos.";
  } else {
    $senha_hash = password_hash($senha, PASSWORD_BCRYPT);
    $sql = "INSERT INTO usuarios (nome, email, senha, bairro, logradouro, numero, complemento, funcao)
        VALUES (?,?,?,?,?,?,?, 'cliente')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $nome, $email, $senha_hash, $bairro, $logradouro, $numero, $complemento);
    if ($stmt->execute()) {
      header("Location: /index.php");
      exit;
    } else {
      if ($conn->errno === 1062) {
        $erro = "Este email já está em uso";
      } else {
        $erro = "Erro ao cadastrar";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/reset.css">
  <link rel="stylesheet" href="./assets/css/criar-conta.css">
  <link rel="stylesheet" href="./assets/css/components/header.css">
  <link rel="stylesheet" href="./assets/css/componentes/footer.css">
  <title>Criar conta - Fast Food</title>
</head>

<body>

  <main class="cadastro-container">
    <div class="esquerda">
      <section class="form">
        <h2>Cadastro</h2>

        <form class="blocos" method="post">
          <div class="grupo primeiro">
            <input type="text" name="nome" placeholder="Digite seu nome completo" required>
            <img src="/assets/imagens/user1.png" alt="">
          </div>

          <div class="grupo segundo">
            <input type="email" name="email" placeholder="Digite seu e-mail" required>
            <img src="/assets/imagens/email.png" alt="">
          </div>

          <div class="grupo terceiro">
            <input type="password" name="senha" placeholder="Senha" required>
            <img src="/assets/imagens/cadeado.png" alt="">
          </div>
      </section>

      <section class="endereco">
        <h2>Endereço</h2>

        <div class="informacoes">
          <input type="text" name="logradouro" placeholder="Rua / Av" required>
          <input type="number" name="numero" placeholder="Número" required>
          <input type="text" name="bairro" placeholder="Bairro" required>
          <input type="text" name="complemento" placeholder="Complemento">
        </div>

        <button id="cadastrar" class="cadastrar">Cadastrar</button>

        <?php if ($erro): ?>
          <p><?= $erro; ?></p>
        <?php endif; ?>

        </form>
      </section>
    </div>
    <section class="bem-vindo">
      <h2>Olá, seja bem-vindo!</h2>
      <p>Já possui uma conta?</p>
      <a href="/login.php">
        <button id="login" class="login">Login</button></a>
    </section>
  </main>

</body>

</html>