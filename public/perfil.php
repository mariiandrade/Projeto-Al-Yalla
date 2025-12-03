<?php
require_once __DIR__ . '/../app/config/conexao.php';
require_once __DIR__ . '/../app/config/auth.php';

if (!estaLogado()) {
  header('Location: /index.php');
  exit;
}

$id = (int)$_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome        = trim($_POST['nome'] ?? '');
  $email       = trim($_POST['email'] ?? '');
  $bairro      = trim($_POST['bairro'] ?? '');
  $logradouro  = trim($_POST['logradouro'] ?? '');
  $numero      = trim($_POST['numero'] ?? '');
  $complemento = trim($_POST['complemento'] ?? '');
  $senhaAtual  = trim($_POST['senhaAtual'] ?? '');
  $senhaNova   = trim($_POST['senhaNova'] ?? '');
  $confirmar   = trim($_POST['confirmar'] ?? '');

  if ($nome && $email && $bairro && $logradouro && $numero) {
    // Atualiza dados básicos
    $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=?, bairro=?, logradouro=?, numero=?, complemento=? WHERE id=?");
    $stmt->bind_param("ssssssi", $nome, $email, $bairro, $logradouro, $numero, $complemento, $id);
    $stmt->execute();
    $stmt->close();

    // Atualização de senha (somente se todos os campos forem preenchidos)
    if ($senhaAtual && $senhaNova && $confirmar) {
      // Busca senha atual do banco
      $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id=?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $res = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      if ($res && password_verify($senhaAtual, $res['senha'])) {
        if ($senhaNova === $confirmar) {
          $novaHash = password_hash($senhaNova, PASSWORD_DEFAULT);
          $stmt = $conn->prepare("UPDATE usuarios SET senha=? WHERE id=?");
          $stmt->bind_param("si", $novaHash, $id);
          $stmt->execute();
          $stmt->close();
          $msg = "Senha alterada com sucesso!";
        } else {
          $erro = "A nova senha e a confirmação não coincidem.";
        }
      } else {
        $erro = "Senha atual incorreta.";
      }
    }

    // Atualiza sessão e redireciona
    $_SESSION['usuario']['nome']  = $nome;
    $_SESSION['usuario']['email'] = $email;
    header('Location: index.php');
    exit;
  } else {
    $erro = 'Preencha os campos obrigatórios.';
  }
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Perfil - Fast Food</title>
  <link rel="stylesheet" href="./assets/css/reset.css">
  <link rel="stylesheet" href="./assets/css/perfil.css">
  <link rel="stylesheet" href="./assets//css/components/header.css">
  <link rel="stylesheet" href="./assets/css/components/footer.css">
</head>

<body>
  <?php include "../app/components/header.php"; ?>
   <div class="titulo">
  <h1>Configuração de perfil <img src="/assets/imagens/seta.png" alt=""> </h1>
  <p>Personalize sua experiência ao máximo</p>
  </div>

  <?php if (!empty($erro)): ?><p style="color:red;"><?= $erro ?></p><?php endif; ?>
  <?php if (!empty($msg)): ?><p style="color:green;"><?= $msg ?></p><?php endif; ?>

 <section>
  <form method="POST">
    
    <!--  DADOS PESSOAIS -->
    <div class="pessoais">
      <div class="cabecalho">
        <h2> <img src="/assets/imagens/pessoal.png" alt=""> Dados Pessoais</h2>
      </div>

      <div class="conteudo">
        <div class="nome">
          <h3>Nome completo</h3>
          <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
        </div>
        <div class="email">
          <h3>E-mail</h3>
          <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
        </div>
      </div>
    </div>

    <!-- ENDEREÇO -->
    <div class="pessoais">
      <div class="cabecalho">
        
        <h2> <img src="/assets/imagens/endereco.png" alt=""> Endereço</h2>
      </div>

      <div class="conteudo">
        <div class="log">
          <div class="campo">
            <h3>Logradouro</h3>
            <input class="log"  type="text" name="logradouro" value="<?= htmlspecialchars($usuario['logradouro']) ?>" required>
          </div>
          <div class="campo">
            <h3>Número</h3>
            <input type="text" name="numero" value="<?= htmlspecialchars($usuario['numero']) ?>" required>
          </div>
        </div>

        <div class="log2">
          <div class="campo">
            <h3>Complemento</h3>
            <input type="text" name="complemento" value="<?= htmlspecialchars($usuario['complemento']) ?>">
          </div>
          <div class="campo">
            <h3>Bairro</h3>
            <input type="text" name="bairro" value="<?= htmlspecialchars($usuario['bairro']) ?>" required>
          </div>
        </div>
      </div>
    </div>

   
    <div class="pessoais">
      <div class="cabecalho">
        <h2><img src="/assets/imagens/seguranca.png" alt=""> Segurança</h2>
      </div>

      <div class="conteudo">
        <div class="aviso">
          <p><strong>Atenção:</strong> Preencha os campos abaixo apenas se desejar alterar sua senha.</p>
        </div>

        <div class="outros">
          <div class="campo">
            <h3>Senha Atual</h3>
            <input type="password" name="senhaAtual" placeholder="Digite sua senha atual">
          </div>

          <div class="campo">
            <h3>Nova Senha</h3>
            <input type="password" name="senhaNova" placeholder="Digite sua nova senha">
          </div>

          <div class="campo">
            <h3>Confirmar Nova Senha</h3>
            <input type="password" name="confirmar" placeholder="Digite novamente sua nova senha">
          </div>
        </div>
      </div>
    </div>

    <!-- BOTÃO -->
    <button type="submit" class="botao1"> <img src="/assets/imagens/salvar.png" alt=""> Salvar Alterações</button>
  </form>
</section>

  <?php include "../app/components/footer.php"; ?>


</html>