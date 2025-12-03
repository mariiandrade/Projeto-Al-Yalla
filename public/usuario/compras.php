<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

if (!estaLogado()) {
  header('Location: /index.php');
  exit;
}

$usuario_id = (int) ($_SESSION['usuario_id'] ?? 0);

/* ============================================================
   BUSCAR ENDEREÇO DO USUÁRIO (CORRIGE SEUS WARNINGS)
   ============================================================ */
$sqlUser = "SELECT logradouro, numero, bairro, complemento 
            FROM usuarios 
            WHERE id = ?";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("i", $usuario_id);
$stmtUser->execute();
$dadosUsuario = $stmtUser->get_result()->fetch_assoc();

/* ============================================================
   BUSCAR PEDIDOS + ITENS
   ============================================================ */
$sql = "
SELECT 
    p.*, 
    GROUP_CONCAT(CONCAT(i.quantidade, 'x ', pr.nome) SEPARATOR ', ') AS itens
FROM pedidos p
LEFT JOIN itens_pedido i ON i.pedido_id = p.id
LEFT JOIN produtos pr ON pr.id = i.produto_id
WHERE p.usuario_id = ?
GROUP BY p.id
ORDER BY p.criado_em DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$pedidos = $result->fetch_all(MYSQLI_ASSOC);

/* ============================================================
   RESUMO DOS PEDIDOS
   ============================================================ */
$totalPedidos = count($pedidos);
$totalGasto = array_sum(array_column($pedidos, 'total'));
$entregues = count(array_filter($pedidos, fn($p) => $p['status'] === 'entregue'));

/* ============================================================
   FUNÇÃO PARA NORMALIZAR STATUS
   ============================================================ */
function normalizarStatus($status)
{
  return match ($status) {
    'pendente' => ['pendente', 'Pendente'],
    'em andamento' => ['em_preparo', 'Em Preparo'],
    'saiu para entrega' => ['saiu_entrega', 'Saiu pra entrega'],
    'entregue' => ['entregue', 'Entregue'],
    'cancelado' => ['cancelado', 'Cancelado'],
    default => ['pendente', 'Pendente'],
  };
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/compras.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">
  <title>Minhas Compras - Fast Food</title>
</head>

<body>

  <?php include "../../app/components/header.php"; ?>

  <main>
    <h1 class="titulo">Meus Pedidos <img src="/assets/imagens/seta.png" alt=""></h1>
    <p class="subtitulo">Acompanhe o status e histórico dos seus pedidos</p>

    <!-- FILTROS -->
    <div class="filtros">
      <h2 class="titulo2"><img src="/assets/imagens/filtro.png" alt=""> Filtrar por Status</h2>
      <div class="filtro" id="filtro-status">
        <button data-filtrar="todos" class="ativo">Todos</button>
        <button data-filtrar="pendente">Pendentes</button>
        <button data-filtrar="em_preparo">Em preparo</button>
        <button data-filtrar="saiu_entrega">Saiu pra entrega</button>
        <button data-filtrar="entregue">Entregue</button>
        <button data-filtrar="cancelado">Cancelado</button>
      </div>
    </div>

    <!-- LISTA DE PEDIDOS -->
    <div class="lista-pedidos">

      <?php if (empty($pedidos)): ?>
        <p style="text-align:center; padding:25px; color:#666;">Nenhum pedido encontrado.</p>
      <?php endif; ?>

      <?php foreach ($pedidos as $p): ?>

        <?php
        [$classeStatus, $statusLabel] = normalizarStatus($p['status']);
        $endereco = ($dadosUsuario['logradouro'] ?? 'Sem endereço') .
          " Nº " . ($dadosUsuario['numero'] ?? '');
        ?>

        <div class="pedido" data-status="<?= $classeStatus ?>">
          <div class="topo-pedido">
            <div class="status">
              <h3><img src="/assets/imagens/caixaa.png" alt=""> Nº:<?= $p['id'] ?></h3>
              <button class="<?= $classeStatus ?>"><?= $statusLabel ?></button>
            </div>

            <div class="acoes">
              <?php if (!in_array($classeStatus, ['entregue', 'cancelado'])): ?>
                <button class="cancelar" data-id="<?= $p['id'] ?>">Cancelar</button>
              <?php endif; ?>
              <a href="/usuario/detalhes-pedido.php?id=<?= $p['id'] ?>">
                <button class="ver">Ver Detalhes</button>
              </a>

            </div>
          </div>

          <div class="info-pedido">
            <div class="data-preco">
              <span><img src="/assets/imagens/calendarioo.png" alt="">
                <?= date("d/m/Y, H:i", strtotime($p['criado_em'])) ?>
              </span>

              <strong>R$ <?= number_format($p['total'], 2, ',', '.') ?></strong>
            </div>

            <p><img src="/assets/imagens/pedido.png" alt="">
              <?= htmlspecialchars($p['itens'] ?: 'Itens não registrados') ?>
            </p>

            <p><img src="/assets/imagens/localizacao.png" alt="">
              <?= htmlspecialchars($endereco) ?>
            </p>
          </div>
        </div>

      <?php endforeach; ?>

    </div>

    <!-- RESUMO -->
    <div class="resumo-pedidos">
      <div class="box">
        <img src="/assets/imagens/caixaa.png" alt="">
        <div class="info">
          <strong><?= $totalPedidos ?></strong>
          <p>Total de Pedidos</p>
        </div>
      </div>

      <div class="box">
        <img src="/assets/imagens/din.png" alt="">
        <div class="info">
          <strong>R$ <?= number_format($totalGasto, 2, ',', '.') ?></strong>
          <p>Total Gasto</p>
        </div>
      </div>

      <div class="box">
        <img src="/assets/imagens/calendario.png" alt="">
        <div class="info">
          <strong><?= $entregues ?></strong>
          <p>Pedidos Entregues</p>
        </div>
      </div>
    </div>

  </main>

  <?php include "../../app/components/footer.php"; ?>

  <!-- FILTRO FRONT-END -->
  <script>
    const botoes = document.querySelectorAll('#filtro-status button');
    const pedidos = document.querySelectorAll('.pedido');

    botoes.forEach(btn => {
      btn.addEventListener('click', () => {

        botoes.forEach(b => b.classList.remove('ativo'));
        btn.classList.add('ativo');

        const filtro = btn.dataset.filtrar;

        pedidos.forEach(p => {
          const status = p.dataset.status;
          p.style.display = (filtro === "todos" || filtro === status) ?
            "block" :
            "none";
        });
      });
    });
  </script>

</body>

</html>