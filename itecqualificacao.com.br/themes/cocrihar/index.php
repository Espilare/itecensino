<main>
    <article class="main_cta">
        <a href="https://materiais.cocrihar.com/raiox-educacional" target="_blank" class="main_cta_content wc_goto">
            <picture>
                <source srcset="<?= INCLUDE_PATH; ?>/_img/raioxmktm.jpg" media="(max-width: 480px)">
                <img src="<?= INCLUDE_PATH; ?>/_img/raioxmkt.jpg" alt="Raio X do Marketing">
            </picture>
        </a>
    </article>
    <section class="main_features">
        <div class="main_features_content">
            <header class="main_features_content_header">
                <div class="main_feature_content_header_content">
                    <h1>Você deseja aumentar os resultados da sua empresa?</h1>
                    <p class="tagline">Nós também, e é por isso que trabalhamos com excelência para que você venda mais
                        e tenha uma presença de marca mais forte!</p>
                </div>
            </header>

            <article>
                <header>
                    <div class="feature_image">
                        <img src="<?= INCLUDE_PATH; ?>/_img/atendimento_premium.png" alt="">
                    </div>
                    <div class="feature_content">
                        <h2>Atendimento Premium</h2>
                        <p>Você valoriza seu tempo e nós também, por isso buscamos manter uma comunicação eficaz e
                            direta.</p>
                    </div>
                </header>
            </article>

            <article>
                <header>
                    <div class="feature_image">
                        <img src="<?= INCLUDE_PATH; ?>/_img/comprovacao_roi.png" alt="">
                    </div>
                    <div class="feature_content">
                        <h2>Comprovação de ROI</h2>
                        <p>Trabalhamos com análise de dados alinhada ao marketing para que você tenha relatórios ao
                            final de todo mês. Afinal, números não mentem.</p>
                    </div>
                </header>
            </article>

            <article>
                <header>
                    <div class="feature_image">
                        <img src="<?= INCLUDE_PATH; ?>/_img/equipe_capacitada.png" alt="">
                    </div>
                    <div class="feature_content">
                        <h2>Equipe altamente capacitada</h2>
                        <p>Sem um time de excelência não se faz um trabalho excelente. É por isso que nosso time é
                            composto por especialistas em marketing, vendas e tecnologia.</p>
                    </div>
                </header>
            </article>

            <article>
                <header>
                    <div class="feature_image">
                        <img src="<?= INCLUDE_PATH; ?>/_img/estrategias_modernas.png" alt="">
                    </div>
                    <div class="feature_content">
                        <h2>Estratégias modernas</h2>
                        <p>O mundo mudou, e com ele, o jeito de fazer marketing. Por isso criamos estratégias usando as
                            mais modernas ferramentas de marketing digital para que você esteja presente na vida de seu
                            cliente, onde e quando ele precisar de você.</p>
                    </div>
                </header>
            </article>
        </div>
    </section>
    <section class="main_services" id="services">
        <div class="main_services_content">
            <header class="main_services_header">
                <div class="main_services_header_content">
                    <h1>Nossos Serviços</h1>
                    <p>Separamos nossos serviços em planos de assinatura para aumentar seus resultados e melhorar
                        sua
                        experiência de compra. Garantindo sempre o melhor retorno sobre seus investimentos em
                        marketing.</p>
                </div>
            </header>

            <?php
            if (!$Read):
                $Read = new Read;
            endif;

            $Read->ExeRead(DB_SERVICO, "WHERE service_name = 'starter' or service_name = 'professional' or service_name = 'premium'");
            if ($Read->getResult()):
                foreach ($Read->getResult() as $Servico):
                    extract($Servico);
                    require REQUIRE_PATH . '/inc/service_short.inc.php';
                endforeach;
            endif;
            ?>
            <div class="spacer">
                <a class="btn btn_medium btn_yellow" href="<?= BASE; ?>/servicos">Ver todos os planos</a>
            </div>
        </div>
    </section>
    <section class="main_rating">
        <div class="main_rating_content">
            <header class="main_rating_content_header">
                <h1>Veja o que nossos clientes estão dizendo!</h1>
            </header>

            <article itemscope itemtype="https://schema.org/Review">
                <div class="content">
                    <span class="ds_none" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                        <span itemprop="ratingValue">5</span>
                    </span>
                    <header itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <div class="rating_stars">
                            <span class="icon-star-full icon-notext"></span>
                            <span class="icon-star-full icon-notext"></span>
                            <span class="icon-star-full icon-notext"></span>
                            <span class="icon-star-full icon-notext"></span>
                            <span class="icon-star-full icon-notext"></span>
                        </div>
                        <h2 itemprop="name">Ricardo</h2>
                        <span itemprop="worksFor" itemscope itemtype="https://schema.org/Organization"><span
                                    itemprop="name">Criare Consulting</span></span>
                    </header>
                    <div class="rating_content">
                        <h3>Excelente Empresa de Marketing</h3>
                        <p itemprop="reviewBody">Ótima parceira de negócios, onde podemos contar com profissionais
                            competentes para manter nossa estratégica de Marketing sempre ativa, gerando conteúdo para
                            as redes sociais e criando ações para sermos vistos no mercado o tempo todo!</p>
                    </div>
                </div>
                <span class="ds_none" itemprop="itemReviewed" itemscope itemtype="https://schema.org/Organization">
                    <meta itemprop="name" content="Cocrihar">

                </span>
            </article>

<!--            <article itemscope itemtype="https://schema.org/Review">-->
<!--                <div class="content">-->
<!--                    <span class="ds_none" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">-->
<!--                        <span itemprop="ratingValue">5</span>-->
<!--                    </span>-->
<!--                    <header itemprop="author" itemscope itemtype="https://schema.org/Person">-->
<!--                        <div class="rating_stars">-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                        </div>-->
<!--                        <h2 itemprop="name">Rafael Faria Ferreira</h2>-->
<!--                        <span itemprop="worksFor" itemscope itemtype="https://schema.org/Organization"><span-->
<!--                                    itemprop="name">COCRIHAR</span></span>-->
<!--                    </header>-->
<!--                    <div class="rating_content">-->
<!--                        <h3>Um ótimo investimento</h3>-->
<!--                        <p itemprop="reviewBody">Desde que eu contratei a Cocrihar meus resultados tem aumentado de-->
<!--                            forma exponencial. Quando-->
<!--                            se-->
<!--                            trata de marketing, eles realmente sabem o que fazem.</p>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <span class="ds_none" itemprop="itemReviewed" itemscope itemtype="https://schema.org/Organization">-->
<!--                    <meta itemprop="name" content="Cocrihar">-->
<!---->
<!--                </span>-->
<!--            </article>-->
<!---->
<!--            <article itemscope itemtype="https://schema.org/Review">-->
<!--                <div class="content">-->
<!--                    <span class="ds_none" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">-->
<!--                        <span itemprop="ratingValue">5</span>-->
<!--                    </span>-->
<!--                    <header itemprop="author" itemscope itemtype="https://schema.org/Person">-->
<!--                        <div class="rating_stars">-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                            <span class="icon-star-full icon-notext"></span>-->
<!--                        </div>-->
<!--                        <h2 itemprop="name">Rafael Faria Ferreira</h2>-->
<!--                        <span itemprop="worksFor" itemscope itemtype="https://schema.org/Organization"><span-->
<!--                                    itemprop="name">COCRIHAR</span></span>-->
<!--                    </header>-->
<!--                    <div class="rating_content">-->
<!--                        <h3>Um ótimo investimento</h3>-->
<!--                        <p itemprop="reviewBody">Desde que eu contratei a Cocrihar meus resultados tem aumentado de-->
<!--                            forma exponencial. Quando-->
<!--                            se-->
<!--                            trata de marketing, eles realmente sabem o que fazem.</p>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <span class="ds_none" itemprop="itemReviewed" itemscope itemtype="https://schema.org/Organization">-->
<!--                    <meta itemprop="name" content="Cocrihar">-->
<!---->
<!--                </span>-->
<!--            </article>-->

        </div>
    </section>
</main>