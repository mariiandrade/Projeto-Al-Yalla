<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

if (!estaLogado() || (($_SESSION['funcao'] ?? 'cliente') !== 'admin')) {
  header('Location: /index.php');
  exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
  echo "ID inválido.";
  exit;
}

// Busca do produto
$stmt = $conn->prepare("SELECT * FROM produtos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();
if (!$produto) {
  echo "Produto não encontrado.";
  exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $descricao = trim($_POST['descricao'] ?? '');
  $preco = $_POST['preco'] ?? '';
  $status = $_POST['status'] ?? 'inativo';

  if ($nome === '' || $descricao === '' || $preco === '') {
    $erro = 'Preencha nome, descrição e preço.';
  } else {

    $uploadDir = __DIR__ . '/../assets/imgs/produtos/';
    $novoArquivo = null;

    // Se veio nova imagem
    if (!empty($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
      $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
      $novoArquivo = uniqid('img_', true) . ($ext ? ".$ext" : '');
      $dest = $uploadDir . $novoArquivo;

      if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $dest)) {
        $erro = 'Erro ao salvar imagem.';
      }
    }

    if (!$erro) {
      $sql = "UPDATE produtos
              SET nome=?, descricao=?, preco=?, status=?, imagem=COALESCE(?, imagem)
              WHERE id=?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ssdssi", $nome, $descricao, $preco, $status, $novoArquivo, $id);

      if ($stmt->execute()) {

        // Deletar imagem antiga
        if ($novoArquivo) {
          $antigo = $uploadDir . basename($produto['imagem']);
          if (is_file($antigo)) @unlink($antigo);
        }

        header("Location: index.php");
        exit;
      } else {
        if ($novoArquivo) {
          $novoPath = $uploadDir . $novoArquivo;
          if (is_file($novoPath)) @unlink($novoPath);
        }
        $erro = 'Erro ao salvar.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/cadastrar-produto.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">
  <title>Editar Produto - Fastfood</title>
</head>

<body>

  <?php include '../../app/components/header.php'; ?>

  <main>
    <h1>Editar Produto <img src="/assets/imagens/seta.png" alt=""> </h1>

    <form method="POST" enctype="multipart/form-data" class="editar-produto">

      <div class="bloco">
        <div class="irmao">
          <div class="campo">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome"
              value="<?= htmlspecialchars($produto['nome']) ?>"
              placeholder="Digite o nome do produto" required>
          </div>

          <div class="campo">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" required
              placeholder="Descreva os ingredientes, a forma de preparo e o diferencial do prato."><?= htmlspecialchars($produto['descricao']) ?></textarea>
          </div>

          <div class="campo">
            <label for="status">Status</label>
            <select id="status" name="status" required>
              <option value="ativo" <?= $produto['status'] === 'ativo' ? 'selected' : '' ?>>Ativo</option>
              <option value="inativo" <?= $produto['status'] === 'inativo' ? 'selected' : '' ?>>Inativo</option>
            </select>
          </div>

          <div class="campo">
            <label for="preco">Preço</label>
            <input type="number" step="0.01" id="preco" name="preco"
              value="<?= htmlspecialchars($produto['preco']) ?>"
              placeholder="Digite o valor aqui" required>
          </div>
        </div>
      </div>

      <div class="irmoes">
        <label class="imgt">Imagem do produto</label>
        <div class="campo imagem" id="imagemCampo" ondragover="event.preventDefault()" ondrop="handleDrop(event)">
          <img src="<?= $produto['imagem'] ? '/assets/imgs/produtos/' . htmlspecialchars($produto['imagem']) : '/assets/imagens/foto.png' ?>" alt="Prévia da imagem do produto">
          <p><?= $produto['imagem'] ? htmlspecialchars($produto['imagem']) : 'Cole ou arraste uma imagem aqui' ?></p>
        </div>

        <input type="file" name="imagem" accept="image/*" id="inputImagem" style="display: none;">

        <button type="submit" class="adicionar">
          <p>Salvar alterações</p>
        </button>

        <button type="button" class="remover">
          <p>Cancelar</p>
        </button>
      </div>

    </form>

    <?php if ($erro): ?>
      <p style="color:red;"><?= $erro ?></p>
    <?php endif; ?>

  </main>

  <?php include '../../app/components/footer.php'; ?>

  <script>
    document.getElementById('imagemCampo').addEventListener('click', function() {
      document.getElementById('inputImagem').click();
    });

    document.getElementById('inputImagem').addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.querySelector('.campo.imagem img').src = e.target.result;
          document.querySelector('.campo.imagem p').textContent = file.name;
        };
        reader.readAsDataURL(file);
      }
    });

    function handleDrop(event) {
      event.preventDefault();
      const files = event.dataTransfer.files;
      if (files && files[0]) {
        handleFile(files[0]);
      }
    }
  </script>

</html>