<?php
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['logout'])) {
    logout();
    header("Location: /index.php");
    exit;
}

$paginaAtual ??= "";
$funcao = $_SESSION['funcao'] ?? null;
$mostrarVideo = $mostrarVideo ?? false;

// Logo e user são SEMPRE brancos
$logo = '/assets/imagens/logo.png';
$user = '/assets/imagens/user.png';

// Carrinho e seta mudam dependendo da tela
$carrinho = $mostrarVideo 
    ? '/assets/imagens/carinho.png' 
    : '/assets/imagens/carrinho marrom.png';

$seta = $mostrarVideo 
    ? '/assets/imagens/seta branca.png' 
    : '/assets/imagens/seta.png';
?>

<header class="cabecalho <?= $mostrarVideo ? 'com-video' : 'sem-video' ?>">
    
    <?php if ($mostrarVideo): ?>
        <video autoplay loop muted class="videoo" src="/assets/video/video.mp4"></video>
    <?php endif; ?>

    <div class="container">

        <!-- Parte de cima (topo) -->
        <div class="topo">

            <!-- Perfil -->
            <div class="perfil">
                <?php if ($funcao === 'cliente' || $funcao === 'admin'): ?>
                    <button class="botao">
                        <a class="aa" href="/perfil.php" class="<?= $paginaAtual === 'perfil' ? 'ativo' : '' ?>">
                            <img src="<?= $user ?>" alt=""> Perfil
                        </a>
                    </button>
                <?php endif; ?>
            </div>

            <!-- Logo Central -->
            <img src="<?= $logo ?>" alt="Logo" class="logo">

            <!-- Carrinho e Logout -->
            <?php if ($funcao !== null): ?>
                <div class="logout">

                    <?php if ($funcao === 'cliente'): ?>
                        <img class="carrinho" src="<?= $carrinho ?>" alt="Carrinho">
                    <?php endif; ?>

                    <form method="post" name="logout">
                        <button type="submit" name="logout"> <h4> Sair<img src="<?= $seta ?>" alt=""> </h4> </button>
                    </form>

                </div>
            <?php endif; ?>

        </div>

        <!-- Menu -->
        <div class="menu">
            

            <?php if ($funcao === null): ?>
                <a href="/index.php" class="<?= $paginaAtual === 'inicio' ? 'ativo' : '' ?>">INÍCIO</a>
                <a href="/login.php" class="<?= $paginaAtual === 'entrar' ? 'ativo' : '' ?>">ENTRAR</a>
                <a href="/criar-conta.php" class="<?= $paginaAtual === 'cadastrar' ? 'ativo' : '' ?>">CADASTRAR</a>
                <a href="/usuario/cardapio.php" class="<?= $paginaAtual === 'cardapio' ? 'ativo' : '' ?>">CARDÁPIO</a>

            <?php elseif ($funcao === 'cliente'): ?>
                <a href="/index.php" class="<?= $paginaAtual === 'inicio' ? 'ativo' : '' ?>">INÍCIO</a>
                <a href="/usuario/cardapio.php" class="<?= $paginaAtual === 'cardapio' ? 'ativo' : '' ?>">CARDÁPIO</a>
                <a href="/usuario/carrinho.php" class="<?= $paginaAtual === 'carrinho' ? 'ativo' : '' ?>">CARRINHO</a>
                <a href="/usuario/compras.php" class="<?= $paginaAtual === 'compras' ? 'ativo' : '' ?>">MEUS PEDIDOS</a>

            <?php elseif ($funcao === 'admin'): ?>
                <a href="/admin/adicionar-produto.php" class="<?= $paginaAtual === 'adicionar' ? 'ativo' : '' ?>">ADICIONAR PRODUTO</a>
                <a href="/admin/index.php" class="<?= $paginaAtual === 'gerenciar' ? 'ativo' : '' ?>">GERENCIAR PRODUTOS</a>
                <a href="/admin/vendas.php" class="<?= $paginaAtual === 'detalhes' ? 'ativo' : '' ?>">LISTAGEM DE VENDAS</a
            <?php endif; ?>
        </div>

    </div>
    <div id="miniCarrinho" class="mini-carrinho">
    <div class="topo">
        <h3>Seu Carrinho</h3>
        <button id="fecharMiniCarrinho">×</button>
    </div>

    <div class="itens" id="miniCarrinhoItens">
        <p>Carrinho vazio.</p>
    </div>

    <a href="/usuario/carrinho.php" class="ver-carrinho">Ver Carrinho Completo</a>
</div>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const iconeCarrinho = document.querySelector(".carrinho");
    const mini = document.getElementById("miniCarrinho");
    const fechar = document.getElementById("fecharMiniCarrinho");
    const itensDiv = document.getElementById("miniCarrinhoItens");

    if (!iconeCarrinho) return;

    // ABRIR MINI CARRINHO
    iconeCarrinho.addEventListener("click", async () => {
        mini.classList.add("abrir");

        // Buscar itens do carrinho via AJAX
        const req = await fetch("/usuario/api_carrinho.php");
        const dados = await req.json();

        itensDiv.innerHTML = "";

        if (dados.length === 0) {
            itensDiv.innerHTML = "<p style='padding:15px'>Carrinho vazio.</p>";
            return;
        }

        dados.forEach(item => {
            itensDiv.innerHTML += `
                <div class="item">
                    <img src="/assets/imgs/produtos/${item.imagem}">
                    <div class="info">
                        <strong>${item.nome}</strong>
                        <span>Qtd: ${item.quantidade}</span>
                        <span>R$ ${parseFloat(item.preco).toFixed(2)}</span>
                    </div>
                </div>
            `;
        });
    });

    // FECHAR MINI CARRINHO
    fechar.addEventListener("click", () => {
        mini.classList.remove("abrir");
    });
});
</script>

</header>
