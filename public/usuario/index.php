<?php
require_once __DIR__ . '/../../app/config/conexao.php';
require_once __DIR__ . '/../../app/config/auth.php';

$paginaAtual = "inicio";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="stylesheet" href="../assets/css/reset.css">
  <link rel="stylesheet" href="../assets/css/home-usuario.css">
  <link rel="stylesheet" href="../assets/css/components/header.css">
  <link rel="stylesheet" href="../assets/css/components/footer.css">
  <title>Página Inicial - Fast Food</title>
</head>

<body>
  <?php
  $mostrarVideo = true;
  include '../../app/components/header.php';
  ?>

  <div class="fundo">
    <main class="container">
      <h1>Conheça nossa culinária árabe</h1>


      <div class="elastic">

        <div class="item">
        <img src="/assets/imagens/colhada.jpeg" alt="">
        <a href="/usuario/cardapio.php#entradas">   <h3>Entradas</h3></a>
        </div>

        <div class="item">
          <img src="/assets/imagens/sfiha.png" alt="">
         <a href="/usuario/cardapio.php#massas"> <h3>Massas</h3> </a> 
        </div>

        <div class="item">
          <img src="/assets/imagens/falafel.jpeg" alt="">
        <a href="/usuario/cardapio.php#pratos prontos">  <h3>Pratos prontos</h3> </a>
        </div>

        <div class="item">
          <img src="/assets/imagens/bakleu.jpeg" alt="">
        <a href="/usuario/cardapio.php#doces">  <h3>Doces</h3> </a>
        </div>

        <div class="item">
          <img src="/assets/imagens/kibe.jpeg" alt="">
         <a href="/usuario/cardapio.php#congelados"> <h3>Congelados</h3> </a>
        </div>

      </div>
  </div>
  </main>

 <div class="imagem">

  <div class="anim-wrapper">

    <!-- CAMÊLO (ESQUERDA) — este será observado pelo JS -->
    <img class="anim-item left camelo" src="/assets/imagens/camelo.png" alt="Camelo">

    <!-- TEXTO CENTRAL -->
    <div class="center">
      <p>
        Conheça a história do Al Yalla a melhor culinária árabe do 
        <img src="/assets/imagens/Pais.png" alt="País">
      </p>
    </div>

    <!-- PATAS (DIREITA) — anima quando receber .aparecer -->
     <img class="pata" src="/assets/imagens/patas.png" alt="">

  </div>

</div>

  <section class="bloco2">

    <h1>Valores Al Yalla</h1>

    <div class="grid-cards">
      <!-- texto1 -->
      <div class="card">
        <h2>Tradição com o sabor</h2>
        <h3>A essência do Oriente em cada prato</h3>
        <p>No Al Yalla, cada receita conta uma história. Buscamos despertar os sentidos através dos aromas das
          especiarias, do calor do pão recém-saído do forno e do sabor autêntico de gerações. Queremos que cada cliente
          sinta-se transportado às ruas vibrantes do mundo árabe em uma verdadeira celebração da cultura e da
          gastronomia.
        </p>
      </div>


      <!-- texto2 -->
      <div class="card">
        <h2>Ambiente Acolhedor</h2>
        <h3>Local agradável para clientes</h3>
        <p>Onde o sabor encontra o conforto. Nosso espaço é mais do que um restaurante, é um refúgio de hospitalidade.
          Inspirados nas tradições árabes de receber bem, criamos um ambiente caloroso, repleto de detalhes que convidam
          a
          relaxar, partilhar e viver momentos especiais à mesa.
        </p>
      </div>

      <!-- texto3 -->
      <div class="card">
        <h2>Variedade de Sabores</h2>
        <h3>Sabores que contam histórias</h3>
        <p>Da leveza dos mezzes às intensas especiarias dos pratos principais, oferecemos uma rica variedade de opções
          que
          encantam e surpreendem. Cada combinação é cuidadosamente pensada para revelar o equilíbrio entre tradição e
          inovação, despertando novas emoções a cada garfada.
        </p>
      </div>

      <!-- texto4 -->
      <div class="card top">
        <h2>Qualidade e Autenticidade</h2>
        <h3>De nossas mãos á sua mesa</h3>
        <p>Prezamos pela excelência em cada detalhe, desde a seleção dos ingredientes até o preparo artesanal de cada
          prato. Nosso compromisso é com a autenticidade, respeitando as origens e sabores que fazem da culinária árabe
          uma das mais encantadoras do mundo.
        </p>
      </div>


      <!-- texto5 -->
      <div class="card top">
        <h2>Atendimento com Alma</h2>
        <h3>Servir é um ato de carinho</h3>
        <p>Em nossa cultura, compartilhar é sinônimo de afeto. Nossa equipe recebe cada cliente com atenção, empatia e o
          verdadeiro espírito árabe de hospitalidade, para que todos se sintam parte da nossa família.
        </p>
      </div>


      <!-- texto6 -->
      <div class="card top">
        <h2>Cultura e Experiência</h2>
        <h3>Mais do que uma refeição</h3>
        <p>Acreditamos que comer é vivenciar cultura. Cada detalhe da música, ambiente à decoração, foi pensado para
          transportar nossos visitantes ao mundo árabe. Queremos que cada refeição seja uma imersão na arte, nos
          costumes
          dessa rica tradição.
        </p>
      </div>

    </div>


  </section>


  <section class="atras">
    <div class="historia">
      <div class="foto">
        <img class="imagem" src="/assets/imagens/histo.png" alt="">
      </div>
      <div class="texto">
        <h1>Conheça nossa História</h1>

        <p class="um"> O restaurante Al Yalla nasceu em 1990, a partir da amizade e do sonho de duas mulheres que
          carregam no coração
          as raízes de suas famílias árabes. Inspiradas pelas memórias afetivas e pelo desejo de manter viva a tradição,
          elas transformaram essa herança em uma experiência única de sabores e emoções. Desde o início, o propósito
          sempre foi compartilhar o verdadeiro sabor da felicidade através da culinária árabe, preservando e valorizando
          o
          preparo artesanal com ingredientes frescos e autênticos. </p>

        <p>Mais do que um restaurante, o Al Yalla é um ponto de encontro entre culturas, onde o carinho e o amor pela
          gastronomia se revelam em cada detalhe. A cada visita, os clientes são convidados a viver uma experiência
          sensorial completa, celebrando a tradição e a alegria que fazem parte da essência árabe transformando cada
          refeição em um momento de conexão e felicidade.</p>
      </div>

    </div>
  </section>


  <div class="picture">
    <div class="sobreposicao">
      <section class="stats">
        <div class="stat">
          <img src="/assets/imagens/estado.png" class="icon" alt="">
          <div class="number" data-total="17" data-sufixo="">0</div>
          <p class="label">Estados</p>
        </div>

        <div class="divider"></div>

        <div class="stat">
          <img src="/assets/imagens/casa.png" class="icon" alt="">
          <div class="number" data-total="120" data-prefixo="+">0</div>
          <p class="label">Unidades</p>
        </div>

        <div class="divider"></div>

        <div class="stat">
          <img src="/assets/imagens/sfiha2.png" class="icon esse" alt="">
          <div class="number" data-total="35" data-sufixo=" anos">0</div>
          <p class="label">De história</p>
        </div>
      </section>

    </div>
  </div>


  <div class="atras">
  <section class="experiencia">
    <div>
      <div class="titulos">
      <h1>Programa de Experiências Al Yalla</h1>
      <h3>Descubra benefícios especiais em cada nível e viva a essência da nossa gastronomia árabe.</h3></div>

      <div class="hover">
        <div class="item ativo">
          <div class="title um">Nível Tâmara</div>
          <hr>
          <div class="content">
            <p>Celebre sua entrada no universo Al Yalla com benefícios inspirados nas nossas receitas tradicionais.
              Clientes deste nível recebem novidades em primeira mão e são convidados a participar de experiências que
              revelam os segredos e histórias por trás de pratos clássicos da culinária árabe.</p>
          </div>
        </div>
    


      
        <div class="item">
          <div class="title dois">Nível Cedro</div>
          <hr>
          <div class="content">
            <p>Aproveite momentos criados para despertar suas memórias afetivas. Tenha acesso antecipado a lançamentos,
              participa de degustações exclusivas e descubra novos sabores preparados de forma artesanal especialmente
              para nossos clientes mais próximos.</p>
          </div>
        </div>
      




        <div class="item">
          <div class="title tres">Nível Oasis</div>
          <hr>
          <div class="content">
            <p>Vivencie sabores que carregam gerações de histórias. Ganhe convites para pequenas experiências
              gastronômicas internas, como apresentação de ingredientes, modos de preparo e curiosidades da culinária
              árabe que inspiram o nosso cardápio.</p>
          </div>
        </div>
    



   
        <div class="item">
          <div class="title quatro">Nível Mirage</div>
          <hr>
          <div class="content">
            <p>Entre para o círculo mais acolhedor do Al Yalla. Clientes Diamante são celebrados com mimos especiais em
              datas importantes, atendimento personalizado e experiências criadas para que cada visita se torne um
              momento inesquecível de conexão, afeto e sabor.</p>
          </div>
        </div>
      
  </div>


    </div>
  </section>
</div>


  <?php include '../../app/components/footer.php'; ?>

<script>
  const observador = new IntersectionObserver((entradas) => {
    entradas.forEach(entrada => {
      if (entrada.isIntersecting) {
        entrada.target.classList.add("aparecer");
      }
    });
  }, { threshold: 0.67 });

  // ATENÇÃO: agora o elemento .camelo EXISTE de verdade
  const camelo = document.querySelector('.camelo');
  observador.observe(camelo);
</script>


  <script>
  function animarContadores() {
    const elementos = document.querySelectorAll(".number");
    const duracao = 2300;
    const fps = 60;
    const intervalo = 1000 / fps;

    elementos.forEach(el => {
      const total = parseInt(el.getAttribute("data-total"));
      const prefixo = el.getAttribute("data-prefixo") || "";
      const sufixo = el.getAttribute("data-sufixo") || "";

      let valor = 0;
      let passos = Math.round(duracao / intervalo);
      let incremento = total / passos;

      let contador = setInterval(() => {
        valor += incremento;

        if (valor >= total) {
          valor = total;
          clearInterval(contador);
        }

        el.textContent = prefixo + Math.floor(valor) + sufixo;
      }, intervalo);
    });
  }

  // ---- OBSERVA A SECTION .stats ----
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {

        animarContadores();

        // impede repetir animação
        observer.unobserve(entry.target);
      }
    });
  }, { 
    threshold: 0.87 // 
  });

  // Observa a área onde estão os números
  observer.observe(document.querySelector(".stats"));
</script>


<script>
  const observerTextos = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {

        // anima título
        const titulo = entry.target.querySelector('h1');
        if (titulo) {
          titulo.classList.add('aparecer');
        }

        // anima os cards em cascata
        const cards = entry.target.querySelectorAll('.card');
        cards.forEach((card, index) => {
          setTimeout(() => {
            card.classList.add('aparecer');
          }, index * 200); // 200ms de delay entre cada card
        });

        // para de observar depois de animar
        observerTextos.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.38 // inicia quando 25% da section estiver visível
  });

  // observa a section inteira .bloco2
  observerTextos.observe(document.querySelector('.bloco2'));
</script>



  <script>
    const items = document.querySelectorAll('.item');

items.forEach(item => {
  item.addEventListener('mouseenter', () => {
    items.forEach(i => i.classList.remove('ativo'));
    item.classList.add('ativo');
  });
});
  </script>
</body>

</html>