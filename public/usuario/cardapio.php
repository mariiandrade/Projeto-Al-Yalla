<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

/** Função mínima para adicionar ao carrinho */
function addCarrinho(mysqli $conn, int $usuarioId, int $produtoId, int $qtd = 1): void
{
  $stmt = $conn->prepare("
        INSERT INTO carrinho (usuario_id, produto_id, quantidade)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE quantidade = quantidade + VALUES(quantidade)
    ");
  $stmt->bind_param('iii', $usuarioId, $produtoId, $qtd);
  $stmt->execute();

  header("Location: /usuario/carrinho.php");
  exit;
}

/* Adicionar via GET */
if (estaLogado() && isset($_GET['add'])) {
  $produtoId = (int)($_GET['add'] ?? 0);
  $qtd       = max(1, (int)($_GET['qty'] ?? 1));
  addCarrinho($conn, $_SESSION['usuario_id'], $produtoId, $qtd);
}

/* Adicionar via POST */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produto_id'], $_POST['quantidade'])) {
  if (estaLogado() && ($_SESSION['funcao'] ?? null) === 'cliente') {
    $produtoId = (int)$_POST['produto_id'];
    $qtd       = max(1, (int)$_POST['quantidade']);
    addCarrinho($conn, $_SESSION['usuario_id'], $produtoId, $qtd);
  }
}

/* Buscar produtos no banco */
$sql = "SELECT * FROM produtos ORDER BY categoria, nome";
$result = $conn->query($sql);

$produtos = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $produtos[] = $row;
  }
}

/* Agrupa produtos por categoria */
$categorias = [];
foreach ($produtos as $p) {
  $cat = strtoupper($p['categoria'] ?? 'OUTROS');
  $categorias[$cat][] = $p;
}

/* Ordem personalizada das categorias */
$ordemCategorias = ['ENTRADAS', 'MASSAS', 'PRATOS PRONTOS', 'DOCES', 'CONGELADOS', 'BEBIDAS'];

$categoriasOrdenadas = [];

/* Coloca na ordem correta */
foreach ($ordemCategorias as $cat) {
  if (isset($categorias[$cat])) {
    $categoriasOrdenadas[$cat] = $categorias[$cat];
  }
}

/* Joga pro final categorias que não estiverem na lista */
foreach ($categorias as $cat => $lista) {
  if (!isset($categoriasOrdenadas[$cat])) {
    $categoriasOrdenadas[$cat] = $lista;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">
  <link rel="stylesheet" href="../assets/css/cardapio.css">

  <title>Cardápio - Fast Food</title>
</head>

<body>

  <?php
  $paginaAtual = "cardapio";
  include '../../app/components/header.php';
  ?>

  <div class="cabecario">
    <img src="/assets/imagens/painel.png" alt="">
  </div>

  <main class="pagina-cardapio">

    <section class="hero">
      <h1>Nosso Cardápio</h1>
      <p>Aprecie sem moderação</p>
    </section>

    <!-- ===========================
          LOOP DE CATEGORIAS
    ================================ -->
    <?php if (empty($produtos)): ?>
      <p class="sem-produtos">Nenhum produto cadastrado.</p>
    <?php else: ?>

      <?php foreach ($categoriasOrdenadas as $categoriaNome => $lista): ?>
        <section id="<?= $categoriaNome?> ?>" class="sessao">
          <h2 class="titulo-secao"><?= htmlspecialchars($categoriaNome) ?></h2>

          <?php
          // Se for categoria BEBIDAS, usamos carrossel
          $isBebida = (strtoupper($categoriaNome) === 'BEBIDAS');
          ?>

          <div class="<?= $isBebida ? 'carrossel-bebidas' : 'grid-cards' ?>">
            <?php foreach ($lista as $p): ?>
              <?php $isBebida = (strtoupper($categoriaNome) === 'BEBIDAS'); ?>
              <div class="<?= $isBebida ? 'bebida' : 'card' ?>">
                <div class="imagem">
                  <img src="/assets/imgs/produtos/<?= htmlspecialchars($p['imagem']); ?>"
                    alt="<?= htmlspecialchars($p['nome']); ?>">
                  <span class="preco">R$ <?= number_format($p['preco'], 2, ',', '.') ?></span>
                </div>

                <div class="conteudo">
                  <h3 class="tito"><?= htmlspecialchars($p['nome']); ?></h3>
                  <p class="descricao"><?= nl2br(htmlspecialchars($p['descricao'])); ?></p>
                  
                </div>

                <?php if (estaLogado() && ($_SESSION['funcao'] ?? null) === 'cliente'): ?>
                  <form action="" method="POST" class="form-add-carrinho">
                    <input type="hidden" name="produto_id" value="<?= (int)$p['id']; ?>">
                    <input type="hidden" name="quantidade" value="1">
                    <button type="submit" class="<?= $isBebida ? 'botao-carrinho overlay' : 'adicionar' ?>"
                      title="Adicionar ao carrinho">
                      <img src="/assets/imagens/<?= $isBebida ? 'carrom.png' : 'carro.png' ?>" alt="Adicionar">
                      <?php if (!$isBebida): ?><span>Adicionar</span><?php endif; ?>
                    </button>
                  </form>
                <?php else: ?>
                  <a class="botao-login-para-adicionar" href="/login.php">Faça login para comprar</a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

          </div> <!-- fim grid/carrossel -->
        </section>
      <?php endforeach; ?>
    <?php endif; ?>

  </main>

  <script>
    // CARROSSEL DE BEBIDAS ARRASTÁVEL
    const carrossel = document.querySelector('.carrossel-bebidas');
    let isDown = false;
    let startX;
    let scrollLeft;

    if (carrossel) {
      carrossel.addEventListener('mousedown', (e) => {
        isDown = true;
        carrossel.classList.add('active');
        startX = e.pageX - carrossel.offsetLeft;
        scrollLeft = carrossel.scrollLeft;
      });

      carrossel.addEventListener('mouseleave', () => {
        isDown = false;
        carrossel.classList.remove('active');
      });

      carrossel.addEventListener('mouseup', () => {
        isDown = false;
        carrossel.classList.remove('active');
      });

      carrossel.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - carrossel.offsetLeft;
        const walk = (x - startX) * 2; // velocidade de arraste
        carrossel.scrollLeft = scrollLeft - walk;
      });
    }
  </script>

  <?php include '../../app/components/footer.php'; ?>

</body>

</html>