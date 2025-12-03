<!-- /public/admin/vendas.php -->
<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

// Verifica se o usuário é admin
if (!estaLogado() || ($_SESSION['funcao'] ?? 'cliente') !== 'admin') {
  header('Location: /index.php');
  exit;
}

// Valores permitidos para o status
$statuses = ['pendente', 'em andamento', 'saiu para entrega', 'entregue', 'cancelado'];

$msg = null;
$erro = null;

// Atualiza o status do pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pedido_id'], $_POST['status'])) {
  $pedido_id = (int) $_POST['pedido_id'];
  $status = $_POST['status'];

  if (in_array($status, $statuses, true)) {
    $sql_update = "UPDATE pedidos SET status = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("si", $status, $pedido_id);

    if ($stmt_update->execute() && $stmt_update->affected_rows > 0) {
      $msg = "Status do pedido #{$pedido_id} atualizado com sucesso!";
    } else {
      $erro = "Erro ao atualizar ou pedido não encontrado.";
    }
  } else {
    $erro = "Status inválido.";
  }
}

// Obtém todos os pedidos
$sql = "SELECT p.id, p.usuario_id, p.total, p.status, p.criado_em,
       u.nome, u.email, CONCAT(u.logradouro, ', ', u.numero, ' - ', u.bairro, IF(u.complemento IS NOT NULL, CONCAT(' (', u.complemento, ')'), '')) AS endereco
FROM pedidos p
JOIN usuarios u ON p.usuario_id = u.id
ORDER BY p.criado_em DESC
";

$result = $conn->query($sql);
$pedidos = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/vendas.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">

  <title>Vendas - Fast Food</title>
</head>

<body>

  <?php include '../../app/components/header.php'; ?>

  <main>
    <h1 class="titulo">Listagem de vendas ADM
      <img src="/assets/imagens/setaLado.png" alt="">
    </h1>

    <div class="pedidos">

      <?php if (empty($pedidos)): ?>
        <p style="text-align:center; margin-top:20px;">Nenhum pedido encontrado.</p>

      <?php else: ?>
        <?php foreach ($pedidos as $pedido): ?>

          <div class="pedido">

            <div class="numero">
              <p>Nº: <?= htmlspecialchars($pedido['id']) ?></p>

              <?php
              // cor do botão conforme status
              $classeStatus = match ($pedido['status']) {
                'pendente' => 'amarelo',
                'em andamento' => 'azul',
                'saiu para entrega' => 'laranja',
                'entregue' => 'verde',
                'cancelado' => 'vermelho',
                default => 'cinza'
              };
              ?>

              <button class="botaoStatus <?= $classeStatus ?>">
                <?= ucfirst($pedido['status']) ?>
              </button>
            </div>

            <div class="outros">
              <div class="bloco">
                <div class="img">
                  <img src="/assets/imagens/bloco.png" alt="">
                </div>

                <div class="data">
                  <strong>Resumo da Venda</strong>
                  <p><?= date('d/m/Y • H:i', strtotime($pedido['criado_em'])) ?></p>
                </div>
              </div>

              <div class="caixas">

                <div class="caixa">
                  <strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong>
                  <p>valor total</p>
                </div>

                <div class="caixa produto">
                  <?php
                  // busca produtos do pedido
                  $sql_itens = "SELECT pr.nome AS nome_produto
                                FROM itens_pedido ip
                                JOIN produtos pr ON ip.produto_id = pr.id
                                WHERE ip.pedido_id = ?";

                  $stmt_itens = $conn->prepare($sql_itens);
                  $stmt_itens->bind_param("i", $pedido['id']);
                  $stmt_itens->execute();
                  $res_itens = $stmt_itens->get_result();
                  $produtos = $res_itens->fetch_all(MYSQLI_ASSOC);
                  $lista = implode(', ', array_column($produtos, 'nome_produto'));
                  ?>

                  <p class="pr"><?= htmlspecialchars($lista) ?></p>
                  <p>produtos</p>
                </div>

              </div>
            </div>

          </div>

          <div class="cliente">

            <div class="cliente-topo">
              <p><img src="/assets/imagens/cliente.png" alt=""> Cliente</p>
              <a href="/admin/detalhes-venda.php?id=<?= $pedido['id'] ?>">
                <button>Mais detalhes</button>
              </a>

            </div>

            <div class="cliente-info">
              <h1><img src="/assets/imagens/usuario.png" alt="">
                <?= htmlspecialchars($pedido['nome']) ?>
              </h1>

              <p>
                <img class="icones" src="/assets/imagens/email2.png" alt="">
                <?= htmlspecialchars($pedido['email']) ?>
              </p>

              <p>
                <img class="icones local" src="/assets/imagens/localizacao.png" alt="">
                <?= htmlspecialchars($pedido['endereco']) ?>
              </p>
            </div>

            <hr>

            <div class="cliente-acoes">

              <button class="msg">
                <img src="/assets/imagens/mensagem.png" alt="">
                Enviar Mensagem
              </button>

              <form method="POST" style="display:inline;">
                <input type="hidden" name="pedido_id" value="<?= $pedido['id'] ?>">

                <select name="status" required onchange="this.form.submit()" class="status-select">
                  <?php foreach ($statuses as $st): ?>
                    <option value="<?= $st ?>" <?= $st === $pedido['status'] ? 'selected' : '' ?>>
                      <?= ucfirst($st) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </form>

            </div>
          </div>

        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </main>

  <?php include '../../app/components/footer.php'; ?>

</body>

</html>