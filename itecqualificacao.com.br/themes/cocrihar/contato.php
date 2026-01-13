<section class="contact_section">
    <article class="contact_container">
        <header class="contact_container_header">
            <div class="contact_container_header_content">
                <h1>Fale com a gente</h1>
                <p>Preencha os campos com suas informações para que possamos entrar em contato.
                    Ou se preferir, ligue ou envie um e-mail.</p>
            </div>
            <div class="contact_info">
                <h2>Telefone</h2>
                <p><?= SITE_ADDR_PHONE_A; ?></p>
            </div>
            <div class="contact_info">
                <h2>E-mail</h2>
                <p>contato@cocrihar.com</p>
            </div>
        </header>
        <form name="contact_form" action="" method="post" class="j_contact_form">
            <div class="contact_form_container">
                <div class="error icon icon-warning">Esta é uma mensagem de erro!</div>
                <div class="contact_form_field_2">
                    <label for="name">Nome</label>
                    <input name="nome" type="text" placeholder="Nome">
                </div>
                <div class="contact_form_field_2">
                    <label for="name">Telefone</label>
                    <input class="formPhone" name="phone" type="text" placeholder="(24) 9999-9999">
                </div>
                <div class="contact_form_field_2">
                    <label for="email">E-mail</label>
                    <input name="email" type="email" placeholder="mail@mail.com">
                </div>
                <div class="contact_form_field_2">
                    <label for="empresa">Empresa</label>
                    <input name="empresa" type="text" placeholder="Empresa">
                </div>
                <div class="contact_form_field_2">
                    <label for="cargo">Cargo</label>
                    <input name="cargo" type="text" placeholder="Cargo">
                </div>
                <div class="contact_form_field_2">
                    <label for="assunto">Assunto</label>
                    <select name="assunto">
                        <optgroup label="Contratar Plano">
                            <option value="starter" <?= ($URL[1] == 'starter' ? 'selected' : ''); ?>>
                                Starter
                            </option>
                            <option value="professional" <?= ($URL[1] == 'professional' ? 'selected' : ''); ?>>
                                Professional
                            </option>
                            <option value="premium" <?= ($URL[1] == 'premium' ? 'selected' : ''); ?>>
                                Premium
                            </option>
                        </optgroup>
                        <optgroup label="Trabalhe Conosco">
                            <option value="curriculum">Enviar Currículum</option>
                        </optgroup>
                    </select>
                </div>
                <div class="contact_form_field_1">
                    <label for="message">Mensagem</label>
                    <textarea name="message" type="text" placeholder="Mensagem"></textarea>
                </div>
                <div class="button_container">
                    <input type="submit" name="enviar" value="enviar mensagem" class="btn btn_yellow j_send_contact">
                    <img class="preloader" src="<?= INCLUDE_PATH ?>/_img/loader.svg" alt="">
                </div>
            </div>
        </form>
        <div class="jwc_contact_sended">
            <div class="jwc_contact_image">
                <img class="" src="<?= INCLUDE_PATH; ?>/_img/checked.svg" alt="" title=""/>
            </div>
            <p class="jwc_contact_sended_message">Olá <span
                        class="jwc_contact_sended_name"></span>, recebemos sua mensagem e responderemos o mais breve
                possível
            </p>
        </div>
    </article>
</section>