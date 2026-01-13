<section class="main_services">
    <div class="header_container">
        <header class="main_services_header">
            <div class="main_services_header_content">
                <h1>Nossos Serviços</h1>
                <p>Separamos nossos serviços em planos de assintura para aumentar seus resultados e melhorar
                    sua
                    experiência de compra. Garantindo sempre o melhor retorno sobre seus investimentos em
                    marketing.</p>
            </div>
        </header>
    </div>
    <div class="main_services_content">
        <?php
        if (!$Read):
            $Read = new Read;
        endif;

        $Read->ExeRead(DB_SERVICO, "WHERE service_status = 1");
        if ($Read->getResult()):
            foreach ($Read->getResult() as $Servico):
                extract($Servico);
                require REQUIRE_PATH . '/inc/service.inc.php';
            endforeach;
        endif;
        ?>
    </div>
</section>