<!-- Breadcrumbs Start -->
<div class="rs-breadcrumbs bg7 ">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">Fale Conosco</h1>
                    <ul>
                        <li>
                            <a class="active" href="<?=BASE;?>">Home</a>
                        </li>
                        <li>Fale Conosco</li>
                    </ul>
                </div>
            </div>
        </div>
    </div><!-- .breadcrumbs-inner end -->
</div>
<!-- Breadcrumbs End -->

<!-- Contact Section Start -->
<div class="contact-page-section sec-spacer">
    <div class="container">
<!--        <div id="googleMap"></div>-->
        <div class="row contact-address-section">
            <div class="col-md-4 pl-0">
                <div class="contact-info contact-address">
                    <i class="fa fa-map-marker"></i>
                    <h4>Endereço</h4>
                    <p> <?= SITE_ADDR_ADDR; ?><br><?= SITE_ADDR_CITY; ?>, <?= SITE_ADDR_UF; ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-info contact-phone">
                    <i class="fa fa-phone"></i>
                    <h4>Telefone</h4>
                    <a href="<?= SITE_ADDR_PHONE_A; ?>"> <?= SITE_ADDR_PHONE_A; ?></a>
                    <a href="<?= SITE_ADDR_PHONE_B; ?>"><?= SITE_ADDR_PHONE_B; ?></a>
                </div>
            </div>
            <div class="col-md-4 pr-0">
                <div class="contact-info contact-email">
                    <i class="fa fa-envelope"></i>
                    <h4>Email</h4>
                    <a href="mailto:infoname@gmail.com"><p><?= SITE_ADDR_EMAIL; ?></p></a>
                    <a href="<?= SITE_ADDR_SITE; ?>"><p><?= SITE_ADDR_SITE; ?></p></a>
                </div>
            </div>
        </div>

        <div class="contact-comment-section">
            <h3>Fale Conosco</h3>
            <div id="form-messages"></div>
            <form class="form-message jwc_contact_form"   name="wc_send_contact" action="" method="post" enctype="multipart/form-data">
                <fieldset>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Primeiro Nome*</label>
                                <input name="nome"  class="form-control" type="text">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Telefone*</label>
                                <input name="phone"  class="form-control" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Email*</label>
                                <input name="email"  class="form-control" type="email">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Assunto *</label>
                                <input name="subject"  class="form-control" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label>Mensagem *</label>
                                <textarea cols="40" rows="10"  name="message" class="textarea form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group mb-0">
                                <input class="btn-send" type="submit" id="submit-button" value="Enviar Agora">
                            </div>
<!--                            <button name="submit" type="submit" id="submit-button" tabindex="5" value="Submit" class="btn-send"><i class= "btn-send"></i>Enviar agora</button>-->
                            <img style="display: none" src="<?= BASE; ?>/_cdn/widgets/contact/images/load.gif" alt="Aguarde, enviando contato!" title="Aguarde, enviando contato!"/>

                        </div>
                    </div>
                </fieldset>
            </form>
            <div style="display: none;" class="wc_contant_sended jwc_contant_sended">
                <p class="h2"><span>&#10003;</span><br>Mensagem enviada com sucesso!</p>
                <p><b>Prezado(a) <span class="jwc_contant_sended_name">NOME</span>. Obrigado por entrar em contato,</b></p>
                <p>Informamos que recebemos sua mensagem, e que vamos responder o mais breve possível.</p>
                <p><em>Atenciosamente <?= SITE_NAME; ?>.</em></p>
                <a href="<?=BASE;?>" ><span class="btn solid-btn sb-h" style="margin-top: 20px;"><i class="icon icon-line-square-cross" ></i>FECHAR</span></a>
            </div>
        </div>
    </div>
</div>
<!-- Contact Section End -->