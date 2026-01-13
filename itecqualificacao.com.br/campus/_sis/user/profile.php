<?php
// if (!APP_ || empty($Admin)):
//     die('<div style="text-align: center; margin: 5% 0; color: #C54550; font-size: 1.6em; font-weight: 400; background: #fff; float: left; width: 100%; padding: 30px 0;"><b>OPÇAO INDISPONÍVEL:</b><br/> Essa opção do sistema está desativada temporariamente</div>');
// endif;

// AUTO INSTANCE OBJECTS
if (empty($Read)): $Read = new Read; endif;
if (empty($Create)): $Create = new Create; endif;

$Read->ExeRead(DB_USERS, "WHERE user_id = :id", "id={$_SESSION['userLogin']['user_id']}");
if ($Read->getResult()):
    $FormData = array_map('htmlspecialchars', $Read->getResult()[0]);
    extract($FormData);
    
else:
    $_SESSION['trigger_controll'] = "<b>OPPSS {$Admin['user_name']}</b>, algo errado aconteceu no sistema! Entre em contato com nosso suporte!";
    header('Location: dashboard.php?wc=home');
    exit;
endif; 
    
$SendToEnd = ''
. '<script src="_assets/js/pages/components/extended/sticky-panels.js" type="text/javascript"></script>'; ?>

<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-container kt-container--fluid ">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">
                Meu Perfil
            </h3>
            <span class="kt-subheader__separator kt-subheader__separator--v d-none d-sm-inline-block"></span>
            <div class="kt-subheader__group" id="kt_subheader_search">
                <span class="kt-subheader__desc" id="kt_subheader_total">
                    <?= $user_name .' '. $user_lastname ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
    <div class="kt-grid kt-grid--desktop kt-grid--ver kt-grid--ver-desktop kt-app" data-sticky-container>
        
        <div class="kt-grid__item kt-app__toggle kt-app__aside ">
            <div class="kt-portlet kt-portlet--height-fluid- kt-portlet sticky" data-sticky="true" data-margin-top="100px" data-sticky-for="1023" data-sticky-class="kt-sticky">
                <div class="kt-portlet__body kt-portlet__body--fit-y mt-5">
                    <div class="kt-widget kt-widget--user-profile-1">
                        <div class="kt-widget__head d-flex align-items-center">                            
                            <div class="kt-avatar kt-avatar--outline kt-avatar--circle-" id="kt_user_edit_avatar">
                                <?php
                                $UserThumb = "../uploads/{$user_thumb}";
                                $user_thumb = (file_exists($UserThumb) && !is_dir($UserThumb)) ? BASE . "/tim.php?src=uploads/{$user_thumb}&w=500&h=500" : false;
                                if ($user_thumb):
                                    echo "<div class='kt-avatar__holder border-0 user_thumb' style='background-image: url(&quot;{$user_thumb}&quot;);'></div>";
                                else:
                                    echo '<div class="kt-media kt-media--xl kt-media--circle kt-media--info"><span>' .(substr($user_name,0,1)) . (substr($user_lastname,0,1)). '</span></div>';
                                endif; ?>

                                <form class="auto_save" action="" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="callback" value="Users"/>
                                    <input type="hidden" name="callback_action" value="managerThumb"/>
                                    <input type="file" style='display:none' id='wc_loadimage' class="wc_loadimage" name="user_thumb"/>

                                    <label for="wc_loadimage" class="kt-avatar__upload" data-toggle="kt-tooltip" title="" data-original-title="Alterar imagem de perfil">
                                        <i class="fa fa-pen"></i>
                                    </label>
                                </form>
                            </div>
                            <div class="kt-widget__content">
                                <div class="kt-widget__section">
                                    <span class="kt-widget__username">
                                        <?= !empty($user_name) ? $user_name .' '. $user_lastname : 'Novo usuário' ?>
                                        <i class="flaticon2-correct kt-font-success"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="kt-widget__body">
                            <div class="kt-widget__content">
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Email:</span>
                                    <span class="kt-widget__data text-nowrap" style="text-overflow: ellipsis;max-width: 200px;overflow: hidden;"><?= $user_email ?></span>
                                </div>
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Telefone:</span>
                                    <span class="kt-widget__data"><?= !empty($user_telephone) ? $user_telephone : '<span class="kt-font-danger">Não informado</span>' ?></span>
                                </div>
                                <div class="kt-widget__info">
                                    <span class="kt-widget__label">Documento:</span>
                                    <span class="kt-widget__data"><?= !empty($user_document) ? $user_document : '<span class="kt-font-danger">Não informado</span>' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="kt-grid__item kt-grid__item--fluid kt-app__content">
            <div class="row tab-content">
                <div class="col tab-pane active" role="tabpanel" id="profile">
                    <form class="auto_save" name="user_manager" action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="callback" value="Users"/>
                        <input type="hidden" name="callback_action" value="manager"/>

                        <div class="kt-portlet kt-portlet--height-fluid">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        Dados Gerais
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body pb-0">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Primeiro nome:</label>
                                        <input class="form-control form-control-lg" value="<?= $user_name; ?>" type="text" name="user_name" placeholder="Primeiro Nome:" required />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Sobrenome:</label>
                                        <input class="form-control form-control-lg" value="<?= $user_lastname; ?>" type="text" name="user_lastname" placeholder="Sobrenome:" required />
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Telefone:</label>
                                        <input class="form-control formPhone" value="<?= $user_telephone; ?>" type="text" name="user_telephone" placeholder="(55) 5555.5555" />
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Celular</label>
                                        <input class="form-control formPhone" value="<?= $user_cell; ?>" type="text" name="user_cell" placeholder="(55) 5555.5555" />
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Data de Nascimento:</label>
                                        <input class='form-control formDate w-100' value="<?= !empty($user_datebirth) ? date("d/m/Y", strtotime($user_datebirth)) : ''; ?>" type="text" name="user_datebirth" placeholder="Informe a data de nascimento"/>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Gênero:</label>
                                        <select class="form-control" name="user_genre" required>
                                            <option selected disabled value="">Selecione o Gênero:</option>
                                            <option value="1" <?= ($user_genre == 1 ? 'selected="selected"' : ''); ?>>Masculino</option>
                                            <option value="2" <?= ($user_genre == 2 ? 'selected="selected"' : ''); ?>>Feminino</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>CPF:</label>
                                        <input class="formCpf form-control" value="<?= $user_document; ?>" type="text" name="user_document" placeholder="Informe o CPF" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="kt-portlet kt-portlet--height-fluid">
                            <div class="kt-portlet__head mt-3">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        Dados de Acesso
                                    </h3>
                                </div>
                            </div>
                            <div class="kt-portlet__body pb-0">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Email de Acesso:</label>
                                        <input class="form-control" value="<?= $user_email; ?>" type="email" name="user_email" placeholder="E-mail:" required />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Nova Senha de Acesso</label>
                                        <input class="form-control" value="" type="password" name="user_password" placeholder="Senha:"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3 mb-5 d-block">
                            <button type="submit" class="btn btn-primary btn-lg">Atualizar Dados do Perfil</button>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</div>
