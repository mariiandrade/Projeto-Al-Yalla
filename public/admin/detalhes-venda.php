<?php
// /public/admin/detalhes-venda.php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

$erro = null;
$pedido = null;
$itens = [];

// 1) Permissão: só admin
if (!estaLogado() || (($_SESSION['funcao'] ?? 'cliente') !== 'admin')) {
  header('Location: /index.php');
  exit;
}

// 2) ID do pedido válido?
$pedido_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$pedido_id) {
  $erro = 'ID do pedido não fornecido ou inválido.';
}

// 3) Busca detalhes do pedido + endereço do cliente
if (!$erro) {
  $sql_pedido = "SELECT p.*, u.nome, u.bairro, u.logradouro, u.numero, u.complemento
                 FROM pedidos p
                 JOIN usuarios u ON p.usuario_id = u.id
                 WHERE p.id = ?";
  $stmt_pedido = $conn->prepare($sql_pedido);
  $stmt_pedido->bind_param("i", $pedido_id);
  $stmt_pedido->execute();
  $result_pedido = $stmt_pedido->get_result();

  if ($result_pedido->num_rows === 0) {
    $erro = "Pedido #{$pedido_id} não encontrado ou sem permissão para visualizar.";
  } else {
    $pedido = $result_pedido->fetch_assoc();

    // 4) Carrega itens do pedido (usa preço histórico de itens_pedido)
    $sql_itens = "SELECT i.quantidade,
                         i.preco AS preco_unit,
                         p.nome,
                         p.imagem
                  FROM itens_pedido i
                  JOIN produtos p ON i.produto_id = p.id
                  WHERE i.pedido_id = ?";
    $stmt_itens = $conn->prepare($sql_itens);
    $stmt_itens->bind_param("i", $pedido_id);
    $stmt_itens->execute();
    $result_itens = $stmt_itens->get_result();
    $itens = $result_itens->num_rows > 0 ? $result_itens->fetch_all(MYSQLI_ASSOC) : [];
  }
}

// 5) Totais (fallback se pedidos.total não estiver preenchido)
$totalItens = 0.0;
foreach ($itens as $it) {
  $qtd = (int)$it['quantidade'];
  $pu  = (float)$it['preco_unit'];
  $totalItens += $qtd * $pu;
}
$valorTotal = (isset($pedido['total']) && is_numeric($pedido['total'])) ? (float)$pedido['total'] : $totalItens;

// 6) Método de pagamento (coluna adicionada no schema)
$metodoPagamento = $pedido['metodo_pagamento'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../assets/css/reset.css">
  <link rel="stylesheet" href="../../assets/css/components/header.css">
  <link rel="stylesheet" href="../../assets/css/components/footer.css">
  <link rel="stylesheet" href="../../assets/css/detalhes-venda.css">
  <title>Detalhes do Pedido - Al Yalla</title>
</head>

<body>
  <?php include '../../app/components/header.php'; ?>

  <main class="detalhes-container">
    <h2 class="titulo">Detalhes da venda <img src="/assets/imagens/seta.png" alt=""></h2>

    <section class="card-pedido">

      <!-- Nome + Número do pedido -->
      <div class="linha">
        <span>Nome do usuário:</span>
        <p><?= htmlspecialchars($pedido['nome']) ?></p>

        <span class="num-pedido">Nº: <?= htmlspecialchars($pedido['id']) ?></span>
      </div>

      <!-- Horário do pedido -->
      <div class="linha">
        <span>Horário do pedido:</span>
        <p><?= date('H:i', strtotime($pedido['criado_em'])) ?></p>
      </div>

      <!-- Estimativa de entrega (30 a 60 min após) -->
      <div class="linha">
        <span>Prazo estimado de entrega:</span>
        <?php
        $inicio = date('H:i', strtotime($pedido['criado_em'] . ' +30 minutes'));
        $fim    = date('H:i', strtotime($pedido['criado_em'] . ' +60 minutes'));
        ?>
        <p><?= $inicio . " - " . $fim ?></p>
      </div>

      <!-- Endereço -->
      <div class="linha endereco">
        <span>Endereço de entrega:</span>
        <p><?= htmlspecialchars($pedido['logradouro']) ?></p>

        <div class="duas-colunas">
          <div>
            <span>Número:</span>
            <p><?= htmlspecialchars($pedido['numero']) ?></p>
          </div>

          <div>
            <span>Complemento:</span>
            <p><?= htmlspecialchars($pedido['complemento'] ?: '—') ?></p>
          </div>
        </div>
      </div>

      <!-- Valor total -->
      <div class="linha">
        <span>Valor do pedido:</span>
        <p class="valor">R$ <?= number_format($valorTotal, 2, ',', '.') ?></p>
      </div>

      <!-- Itens -->
      <div class="linha itens">
        <span>Itens:</span>

        <p>
          <?php
          if (empty($itens)) {
            echo "Nenhum item encontrado.";
          } else {
            $nomes = array_column($itens, 'nome');
            echo htmlspecialchars(implode(', ', $nomes));
          }
          ?>
        </p>
      </div>

      <!-- Pagamento -->
      <div class="linha">
        <span>Forma de pagamento:</span>
        <p><?= htmlspecialchars($metodoPagamento ?: 'Não informado') ?></p>
      </div>

      <!-- Status -->
      <div class="linha status">
        <span>Status do pedido:</span>
        <p><?= htmlspecialchars($pedido['status']) ?></p>
      </div>

      <button type="submit" class="atualizar">
        <p>Atualizar</p>
      </button>

    </section>

  </main>

  <?php include '../../app/components/footer.php'; ?>
</body>

</html>