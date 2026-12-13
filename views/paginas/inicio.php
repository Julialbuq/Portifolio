<section class="hero" aria-labelledby="titulo-pagina">
    <span class="etiqueta">SEJA BEM VINDO AO PORTIFÓLIO DA</span>
    <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
    <a class="botao" href="?pagina=sobre">Saber mais <span aria-hidden="true">→</span></a>
    <img src="foto portifolio.jpeg"
         alt=""
         class="foto-perfil"> 
</section>


<section class="secao" aria-labelledby="titulo-recursos">
    <h2 id="titulo-recursos">Três projetos já feitos 🌟</h2>
    <div class="grade">
        <article class="cartao">
            <span class="numero">01</span>
            <h3>Snake</h3>
            <p>O famoso jogo da cobrinha! </p>
            <a href="https://github.com/Julialbuq/Projeto_jogo.git"
       target="_blank"
       rel="noopener noreferrer"
       class="botao">
        Ver código no GitHub 
            </a>
        </article>
        <article class="cartao">
            <span class="numero">02</span>
            <h3>Blocos</h3>
            <p>Jogo de quebrar os blocos com a bolinha!</p>
            <a href="https://github.com/Julialbuq/Projeto_jogo.git"
       target="_blank"
       rel="noopener noreferrer"
       class="botao">
        Ver código no GitHub 
            </a>
        </article>
        <article class="cartao">
            <span class="numero">03</span>
            <h3>Ping-Pong</h3>
            <p>Jogo em que a bolinha fica betendo nas paredes!</p>
            <a href="https://github.com/Julialbuq/Projeto_jogo.git"
       target="_blank"
       rel="noopener noreferrer"
       class="botao">
        Ver código no GitHub 
            </a>
        </article>
    </div>
</section>
