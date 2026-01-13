<section class="clients_section">
    <div class="header_container">
        <header class="clients_section_header">
            <h1>Nossos Clientes</h1>
            <p>Estas são algumas das empresas que acreditam no nosso trabalho.</p>
        </header>
    </div>
    <div class="clients_section_content">
        <?php
        if (!$Read):
            $Read = new Read;
        endif;

        $Read->ExeRead(DB_EMPRESA, "WHERE empresa_status = 1");
        if ($Read->getResult()) {
            foreach ($Read->getResult() as $Case) {
                extract($Case);
                ?>
                <article class="client_logo">
                    <img src="<?= BASE; ?>/tim.php?src=uploads/<?= $empresa_cover; ?>&w=430&h=430" alt="">
                </article>
                <?php
            }
        }
        ?>
    </div>
</section>