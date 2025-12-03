<?php
// /public/usuario/detalhes-pedido.php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

if (!estaLogado()) {
  header('Location: /index.php');
  exit;
}

$pedido_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$pedido_id) {
  echo "<p>ID do pedido não fornecido ou inválido.</p>";
  exit;
}

$usuario_id = usuarioId();

/** Carrega o pedido + endereço do usuário (p.* já inclui metodo_pagamento e total) */
$sql = "SELECT p.*, u.bairro, u.logradouro, u.numero, u.complemento
        FROM pedidos p
        JOIN usuarios u ON p.usuario_id = u.id
        WHERE p.id = ? AND p.usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $pedido_id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "<p>Pedido não encontrado ou você não tem permissão para visualizar este pedido.</p>";
  exit;
}

$pedido = $result->fetch_assoc();

/** Carrega itens do pedido (usa o preço histórico salvo em itens_pedido) */
$sql_itens = "SELECT i.quantidade, i.preco AS preco_unit, p.nome
              FROM itens_pedido i
              JOIN produtos p ON i.produto_id = p.id
              WHERE i.pedido_id = ?";
$stmt_itens = $conn->prepare($sql_itens);
$stmt_itens->bind_param("i", $pedido_id);
$stmt_itens->execute();
$result_itens = $stmt_itens->get_result();
$itens = $result_itens->num_rows > 0 ? $result_itens->fetch_all(MYSQLI_ASSOC) : [];

/** Totais */
$totalItens = 0.0;
foreach ($itens as $it) {
  $qtd   = (int)$it['quantidade'];
  $preco = (float)$it['preco_unit'];
  $totalItens += $qtd * $preco;
}

/** Se existir pedidos.total, ele é a fonte da verdade; senão, usa a soma dos itens */
$valorTotalPago = (isset($pedido['total']) && is_numeric($pedido['total']))
  ? (float)$pedido['total']
  : $totalItens;

/** Método de pagamento (agora existe na tabela) */
$metodoPagamento = $pedido['metodo_pagamento'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../assets/css/reset.css">
  <link rel="stylesheet" href="../../assets/css/components/header.css">
  <link rel="stylesheet" href="../../assets/css/components/footer.css">
  <link rel="stylesheet" href="../../assets/css/detalhes-pedido.css">
  <title>Detalhes do Pedido - Al Yalla</title>
</head>

<body>
  <?php include '../../app/components/header.php'; ?>

  <main class="detalhes-container">
    <h1 class="titulo">Detalhes do pedido <img src="/assets/imagens/seta.png" alt=""></h1>

    <section class="card-pedido">

      <!-- Horário + Número -->
      <div class="linha">
        <span>Horário do pedido:</span>
        <p><?= date('H:i', strtotime($pedido['criado_em'])) ?></p>

        <span class="num-pedido">Nº: <?= htmlspecialchars($pedido['id']) ?></span>
      </div>

      <!-- Estimativa de entrega (exemplo: +40min) -->
      <div class="linha">
        <span>Prazo estimado de entrega:</span>

        <?php
        // Exemplo de estimativa (dinâmico)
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

      <!-- Total -->
      <div class="linha">
        <span>Valor do pedido:</span>
        <p class="valor">R$ <?= number_format($valorTotalPago, 2, ',', '.') ?></p>
      </div>

      <!-- Itens -->
      <div class="linha itens">
        <span>Itens:</span>

        <p>
          <?php
          if (count($itens) === 0) {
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

    </section>
  </main>


  <?php include '../../app/components/footer.php'; ?>
</body>

</html>