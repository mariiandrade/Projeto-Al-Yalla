<!-- /public/admin/adicionar-produto.php -->
<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

// Só admin
if (!estaLogado() || (($_SESSION['funcao'] ?? 'cliente') !== 'admin')) {
  header('Location: ../login.php');
  exit;
}

$erro = '';

// Envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'], $_POST['produto_id'], $_POST['quantidade'])) {

  $produto_id = (int) $_POST['produto_id'];
  $quantidadeAtual = (int) $_POST['quantidade'];
  $acao = $_POST['acao'];

  // Calcula nova quantidade
  if ($acao === 'aumentar') {
    $novaQuantidade = $quantidadeAtual + 1;
  } elseif ($acao === 'diminuir') {
    $novaQuantidade = max(1, $quantidadeAtual - 1);
  } else {
    $novaQuantidade = $quantidadeAtual;
  }

  // Atualiza quantidade
  $stmt = $conn->prepare("UPDATE carrinho SET quantidade = ? WHERE usuario_id = ? AND produto_id = ?");

  // usa variáveis simples para bind_param()
  $uid = $usuario_id;
  $pid = $produto_id;

  $stmt->bind_param("iii", $novaQuantidade, $uid, $pid);
  $stmt->execute();

  header('Location: carrinho.php');
  exit;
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
  <title>Adicionar Produto - Fastfood</title>
</head>

<body>

  <?php include '../../app/components/header.php'; ?>

  <main>

    <h1>Adicionar Produto <img src="/assets/imagens/seta.png" alt=""> </h1>

    <form method="POST" enctype="multipart/form-data" class="editar-produto">

      <div class="bloco bloco-1">

        <div class="campo">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" placeholder="Digite o nome do produto" required>
        </div>

        <div class="campo">
          <label for="descricao">Descrição</label>
          <textarea id="descricao" name="descricao" placeholder="Descreva os ingredientes, a forma de preparo e o diferencial do prato." required></textarea>
        </div>

        <div class="campo">
          <label for="status">Status</label>
          <select id="status" name="status" required>
            <option value="ativo" selected>Ativo</option>
            <option value="inativo">Inativo</option>
          </select>
        </div>

        <div class="campo">
          <label>Nível de picância</label>
          <div class="spice-level">
            <div class="spice-slider">
              <input type="range" id="spiceRange" min="0" max="100" value="50">
            </div>
           
          </div>

          <!-- Campo oculto que envia o valor -->
          <input type="hidden" name="picancia" id="picanciaInput">
        </div>

      </div>

      <div class="bloco bloco-2">

        <div class="campo">
          <label for="categoria">Categoria</label>
          <select id="categoria" name="categoria" required>
            <option value="">Selecione a categoria</option>
            <option value="entradas">Entradas</option>
            <option value="massas">Massas</option>
            <option value="pratos prontos">Pratos prontos</option>
            <option value="doces">Doces</option>
            <option value="congelados">Congelados</option>
            <option value="bebidas">Bebidas</option>
          </select>
        </div>

        <div class="campo">
          <label for="preco">Preço</label>
          <input type="number" step="0.01" id="preco" name="preco" placeholder="Digite o valor aqui" required>
        </div>

        <label class="imgt">Imagem do produto</label>
        <div class="campo imagem" id="imagemCampo">
          <img src="/assets/imagens/foto.png" alt="Prévia da imagem do produto">
          <p>Cole uma URL da imagem acima</p>
        </div>
        <!-- Campo real de upload (ficará oculto inicialmente) -->
        <input type="file" name="imagem" accept="image/*" required id="inputImagem" style="display: none;">

      </div>

      <button type="submit" class="adicionar">
        <p>+ Add prato</p>
      </button>

      <button type="button" class="remover">
        <p>Remover prato</p>
      </button>

    </form>

    <?php if ($erro): ?>
      <p><?= $erro ?></p>
    <?php endif; ?>

  </main>

  <?php include '../../app/components/footer.php'; ?>

  <script>
    document.getElementById('imagemCampo').addEventListener('click', function() {
      // Mostra o campo de upload de imagem
      document.getElementById('inputImagem').click();
    });

    // Se quiser atualizar a imagem após o upload:
    document.getElementById('inputImagem').addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          // Atualiza a imagem do campo 'imagem'
          document.querySelector('.campo.imagem img').src = e.target.result;
          document.querySelector('.campo.imagem p').textContent = file.name; // Nome da imagem
        };
        reader.readAsDataURL(file); // Lê a imagem como URL
      }
    });
  </script>

</body>

</html>