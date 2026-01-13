<section class="main_cta_footer">


    <div class="main_cta_footer_content">
        <header>
            <h1>Quer vender mais?</h1>
            <p>Entre em contato com um de nossos consultores para que possamos entender as necessidades de marketing do
                seu
                negócio.</p>
        </header>
        <article>
            <h2><a href="<?= BASE; ?>/contato" class="btn">Sim, eu quero vender mais!</a></h2>
        </article>
    </div>
</section>

<footer class="main_footer" itemscope itemtype="https://schema.org/Organization">
    <meta itemprop="name" content="Cocrihar">
    <meta itemprop="image" content="<?= INCLUDE_PATH; ?>/_img/logo_amarela.svg">
    <div class="main_footer_content">
        <article class="main_footer_content_contact">
            <header>
                <h1>Contato</h1>
            </header>

            <h2>Endereço</h2>
            <p itemprop="address">Vila Santa Cecília, rua 40, n°20, Shopping 33 torre I , sala 501  - Volta Redonda, RJ </p>
            <h2>Telefone</h2>
            <p><a href="tel:<?=SITE_ADDR_PHONE_A;?>"><span itemprop="telephone"><?=SITE_ADDR_PHONE_A;?></span></a></p>
            <h2>E-mail</h2>
            <p><a href="mailto:contato@cocrihar.com"><span itemprop="email">contato@cocrihar.com</span></a></p>

        </article>
        <article class="main_footer_content_useful">
            <header>
                <h1>Links Úteis</h1>
            </header>
            <ul>
                <li><a href="<?=BASE;?>/termos-de-uso">Termos de Uso</a></li>
            </ul>
        </article>

        <article class="main_footer_content_social">
            <header><h1>Nos siga nas redes sociais</h1></header>
            <ul>
                <li><a target="_blank" href="https://www.facebook.com/<?= SITE_SOCIAL_FB_PAGE; ?>" class="icon-facebook icon-notext"
                       itemprop="url"></a></li>
                <li><a target="_blank" href="https://www.instagram.com/<?= SITE_SOCIAL_INSTAGRAM; ?>" class="icon-instagram icon-notext"
                       itemprop="url"></a></li>
                <li><a target="_blank" href="https://twitter.com/cocrihar" class="icon-twitter icon-notext" itemprop="url"></a></li>
<!--                <li><a href="https://www.youtube.com/user/--><?//= SITE_SOCIAL_YOUTUBE; ?><!--" class="icon-youtube icon-notext"-->
<!--                       itemprop="url"></a></li>-->
                <li><a target="_blank" href="https://www.linkedin.com/company/<?= SITE_SOCIAL_LINKEDIN; ?>"
                       class="icon-linkedin icon-notext" itemprop="url"></a></li>
            </ul>
        </article>
    </div>
</footer>
