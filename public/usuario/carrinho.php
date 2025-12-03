<?php
// /public/usuario/carrinho.php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

if (!estaLogado()) {
  header('Location: /index.php');
  exit;
}

$usuario_id = (int)($_SESSION['usuario_id'] ?? 0);

// Métodos de pagamento permitidos
$metodosPermitidos = ['credito', 'debito', 'dinheiro', 'pix'];

/*
|--------------------------------------------------------------------------
| 1) INTERCEPTA REMOVER (ANTES DE TUDO)
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'], $_POST['produto_id'], $_POST['quantidade'])) {

    $produto_id = (int) $_POST['produto_id'];
    $quantidade = (int) $_POST['quantidade'];
    $acao = $_POST['acao'];

    if ($acao === 'aumentar') {
        // aumenta normalmente
        $quantidade++;

        $stmt = $conn->prepare("UPDATE carrinho SET quantidade = ? WHERE usuario_id = ? AND produto_id = ?");
        $stmt->bind_param("iii", $quantidade, $usuario_id, $produto_id);
        $stmt->execute();

    } elseif ($acao === 'diminuir') {

        if ($quantidade > 1) {
            // diminui normalmente
            $quantidade--;

            $stmt = $conn->prepare("UPDATE carrinho SET quantidade = ? WHERE usuario_id = ? AND produto_id = ?");
            $stmt->bind_param("iii", $quantidade, $usuario_id, $produto_id);
            $stmt->execute();

        } else {
            // quantidade = 1 → remover do carrinho
            $stmt = $conn->prepare("DELETE FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
            $stmt->bind_param("ii", $usuario_id, $produto_id);
            $stmt->execute();
        }
    }

    header("Location: carrinho.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| 3) BUSCA ITENS DO CARRINHO  (PRECISA RODAR ANTES DO FINALIZAR)
|--------------------------------------------------------------------------
*/
$sql = "SELECT c.quantidade, 
               p.id AS produto_id, 
               p.nome, 
               p.descricao,
               p.preco, 
               p.imagem
        FROM carrinho c
        JOIN produtos p ON c.produto_id = p.id
        WHERE c.usuario_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$total = 0.0;

while ($row = $result->fetch_assoc()) {
  $items[] = $row;
  $total += ((float)$row['preco']) * ((int)$row['quantidade']);
}

$temItens = !empty($items);

/*
|--------------------------------------------------------------------------
| 4) FINALIZAR PEDIDO
|--------------------------------------------------------------------------
*/
if (
  $_SERVER['REQUEST_METHOD'] === 'POST'
  && isset($_POST['metodo_pagamento'])
  && isset($_POST['finalizar'])
  && !isset($_POST['acao'])
) {

  if (!$temItens) {
    $erro = "Seu carrinho está vazio. Adicione produtos antes de finalizar.";
  } else {

    $metodo_pagamento = $_POST['metodo_pagamento'];

    if (!in_array($metodo_pagamento, $metodosPermitidos, true)) {
      $erro = "Método de pagamento inválido.";
    } else {

      // Cria pedido
      $stmt = $conn->prepare("
        INSERT INTO pedidos (usuario_id, total, metodo_pagamento, status)
        VALUES (?, ?, ?, 'pendente')
      ");
      $stmt->bind_param("ids", $usuario_id, $total, $metodo_pagamento);

      if ($stmt->execute()) {

        $pedido_id = $stmt->insert_id;

        // Copia itens
        foreach ($items as $i) {

          $pid   = (int)$i['produto_id'];
          $qtd   = (int)$i['quantidade'];
          $preco = (float)$i['preco'];

          $stmtI = $conn->prepare("
        INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco)
        VALUES (?, ?, ?, ?)
    ");

          $stmtI->bind_param("iiid", $pedido_id, $pid, $qtd, $preco);
          $stmtI->execute();
        }


        // Limpa carrinho
        $stmt = $conn->prepare("DELETE FROM carrinho WHERE usuario_id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();

        header("Location: compras.php");
        exit;
      } else {
        $erro = "Erro ao finalizar o pedido.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/carrinho.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">
  <title>Carrinho</title>
</head>

<body>

  <?php include "../../app/components/header.php"; ?>

  <main class="carrinho-container">
    <div class="tudo">
      <section class="coluna-esquerda">
        <h1 class="titulo">Carrinho<img src="/assets/imagens/seta.png" alt=""></h1>

        <?php if (!$temItens): ?>
          <p style="margin-left:1.5rem; font-family:'Gotham Medium'; color:#555;">Seu carrinho está vazio.</p>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>
          <div class="produto">
            <img src="/assets/imgs/produtos/<?php echo htmlspecialchars($item['imagem']); ?>" alt="">
            <div class="info">
              <h3><?php echo htmlspecialchars($item['nome']); ?></h3>
              <p><?php echo htmlspecialchars($item['descricao']); ?></p>
              <span class="preco">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></span>

              <div class="qty-box">

                <!-- AUMENTAR / DIMINUIR -->
                <form method="POST" style="display:flex; align-items:center; gap:8px;">
                  <input type="hidden" name="produto_id" value="<?php echo (int)$item['produto_id']; ?>">
                  <input type="hidden" name="quantidade" value="<?php echo (int)$item['quantidade']; ?>">

                  <button class="qty-btn minus" type="submit" name="acao" value="diminuir">-</button>
                  <input type="text" class="qty-input" value="<?php echo (int)$item['quantidade']; ?>" readonly>
                  <button class="qty-btn plus" type="submit" name="acao" value="aumentar">+</button>
                </form>

              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </section>

      <!-- LADO DIREITO DO PEDIDO -->
      <section class="card-pedido">
        <div class="linha">
          <span>Seu pedido em</span>
          <p class="pe">Al Yalla - Bairro Nova <span class="num-pedido">Ver cardápio</span></p>
          <hr>
        </div>

        <div class="linha">
          <div class="resumo">
            <?php foreach ($items as $item): ?>
              <p>
                <?php echo (int)$item['quantidade']; ?>x <?php echo htmlspecialchars($item['nome']); ?>
                <span>R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?></span>
              </p>
            <?php endforeach; ?>
            <hr>
          </div>
        </div>

        <div class="cupom">
          <div class="imgcupom"><img src="/assets/imagens/cupom.png" alt=""></div>
          <div class="selectcupom">
            <strong>Cupom</strong>
            <p>Selecione um cupom</p>
          </div>
        </div>
        <hr>

        <div class="linha">
          <div class="total">
            <p>Subtotal <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span></p>
            <p>Taxa de entrega <span>Grátis</span></p>
            <hr>
            <h5>Total <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span></h5>
          </div>
        </div>
      </section>
    </div>

    <hr class="separa">

    <h1 class="titulo">Forma de pagamento<img src="/assets/imagens/seta.png" alt=""></h1>

    <div class="pagamento-container">
      <div class="card-pagamento">
        <h3>Pagar na entrega</h3>

        <form method="POST" style="display:flex; flex-direction:column;">

          <button class="opcao" type="button" onclick="document.getElementById('metodo').value='credito'">
            <img class="imgs" src="/assets/imagens/cartao.png" alt="">
            <span>Pagar com cartão</span>
          </button>

          <button class="opcao" type="button" onclick="document.getElementById('metodo').value='pix'">
            <img class="imgs" src="/assets/imagens/pix.png" alt="">
            <span>Pagar com pix</span>
          </button>

          <button class="opcao" type="button" onclick="document.getElementById('metodo').value='dinheiro'">
            <img class="imgs" src="/assets/imagens/dinheiro.png" alt="">
            <span>Pagar com dinheiro</span>
          </button>

          <input type="hidden" name="metodo_pagamento" id="metodo">
          <button class="finalizar" type="submit" name="finalizar">Fazer Pedido</button>
        </form>
      </div>
    </div>
  </main>

  <script>
    const botoes = document.querySelectorAll('.opcao');
    botoes.forEach(botao => {
      botao.addEventListener('click', () => {
        botoes.forEach(b => b.classList.remove('ativo'));
        botao.classList.add('ativo');
      });
    });
  </script>

  <?php include "../../app/components/footer.php"; ?>
</body>

</html>