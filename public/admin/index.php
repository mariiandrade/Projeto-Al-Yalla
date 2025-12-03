<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';


// Verifica se o usuário é admin
if (estaLogado() && $_SESSION['funcao'] !== 'admin') {
  header('Location: /index.php');
  exit;
}

// 🔹 Lógica de remoção de produto
if (isset($_GET['remover_id'])) {
  $id = (int) $_GET['remover_id'];

  if ($id > 0) {
    // Busca imagem do produto antes de deletar
    $stmt = $conn->prepare("SELECT imagem FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $produto = $resultado->fetch_assoc();
    $stmt->close();

    if ($produto) {
      $imagem = $produto['imagem'];

      // Deleta produto do banco
      $stmt = $conn->prepare("DELETE FROM produtos WHERE id = ?");
      $stmt->bind_param("i", $id);

      if ($stmt->execute()) {
        // Remove imagem do servidor, se existir
        $caminho = realpath(__DIR__ . "/../assets/imgs/produtos/" . basename($imagem));
        if ($caminho && file_exists($caminho)) {
          unlink($caminho);
        }

        echo "<script>alert('Produto removido com sucesso!'); window.location='index.php';</script>";
        exit;
      } else {
        echo "<script>alert('Erro ao remover produto. Verifique se há vendas vinculadas.');</script>";
      }

      $stmt->close();
    } else {
      echo "<script>alert('Produto não encontrado.');</script>";
    }
  }
}

// Consulta produtos
$sql = "SELECT * FROM produtos";
$result = $conn->query($sql);

// Monta array
$produtos = [];
if ($result && $result->num_rows > 0) {
  $produtos = $result->fetch_all(MYSQLI_ASSOC);
}
$temProduto = !empty($produtos);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/home-admin.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">
  <link rel="stylesheet" href="../assets/css/.css">

  <title>Painel Admin - Fast Food</title>
</head>

<body>
  <?php include '../../app/components/header.php'; ?>

  <h1 class="titulo">Gerenciamento de produtos <img src="/assets/imagens/seta.png" alt=""> </h1>

  <div class="bloco">
    <div class="pesquisa">
      <img class="buscar" src="/assets/imagens/lupa.png" alt="buscar">
      <input type="text" id="buscar-produto" placeholder="Buscar por nome do produto..." />
    </div>
    <div class="texto">
      <p>Todos os status <img src="/assets/imagens/setaa.png" alt=""> </p>
    </div>
    <div>
      <a class="buttun" href="/admin/adicionar-produto.php">+ Adicionar produto</a>
    </div>
  </div>

  <section class="produtos">
    <table class="tabela-produtos">
      <thead>
        <tr>
          <th>Imagem</th>
          <th>Nome</th>
          <th>Preço</th>
          <th>Status</th>
          <th>Criado em</th>
          <th>Ações</th>
        </tr>
      </thead>

      <tbody>
        <?php if (!$temProduto): ?>
          <tr>
            <td colspan="6" style="text-align:center;">Não há produtos cadastrados.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($produtos as $produto): ?>
            <tr class="produto1">
              <td>
                <img src="/assets/imgs/produtos/<?= htmlspecialchars($produto['imagem']) ?>"
                  alt="<?= htmlspecialchars($produto['nome']) ?>" width="70">
              </td>
              <td class="nome-produto"><?= htmlspecialchars($produto['nome']) ?></td>
              <td><strong>R$<?= number_format($produto['preco'], 2, ',', '.') ?></strong></td>
              <td>
                <button class="status <?= $produto['status'] === 'ativo' ? 'ativo' : 'inativo' ?>">
                  <?= ucfirst($produto['status']) ?>
                </button>
              </td>
              <td class="data">
                <?= isset($produto['criado_em']) ? date('d/m/Y', strtotime($produto['criado_em'])) : '-' ?>
              </td>
              <td class="acoes">
                <a class="editar" href="/admin/editar-produto.php?id=<?= $produto['id'] ?>">Editar</a>
                <a class="remover" href="?remover_id=<?= $produto['id'] ?>"
                  onclick="return confirm('Tem certeza que deseja remover este produto?');">Remover</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

  <div class="informacoes">
    <div class="informacao">
      <p class="amarelo"><?= $result->num_rows ?? 0 ?></p>
      <p>Total de produtos</p>
    </div>
    <div class="informacao">
      <p class="verde">
        <?= $conn->query("SELECT COUNT(*) AS total FROM produtos WHERE status = 'ativo'")->fetch_assoc()['total'] ?? 0 ?>
      </p>
      <p>Ativo</p>
    </div>
    <div class="informacao">
      <p class="vermelho">
        <?= $conn->query("SELECT COUNT(*) AS total FROM produtos WHERE status = 'inativo'")->fetch_assoc()['total'] ?? 0 ?>
      </p>
      <p>Inativo</p>
    </div>
  </div>

  <?php include '../../app/components/footer.php'; ?>

  <script>
    // 🔎 Filtro de busca dinâmica
    const input = document.getElementById('buscar-produto');
    input.addEventListener('input', () => {
      const termo = input.value.toLowerCase();
      const produtos = document.querySelectorAll('.produto1');

      produtos.forEach(prod => {
        const nome = prod.querySelector('.nome-produto').textContent.toLowerCase();
        prod.style.display = nome.includes(termo) ? '' : 'none';
      });
    });
  </script>
</body>

</html>