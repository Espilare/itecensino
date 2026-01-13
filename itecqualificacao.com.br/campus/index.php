<?php
ob_start();
session_start();
require '../_app/Config.inc.php';

if (isset($_SESSION['userLogin']) && isset($_SESSION['userLogin']['user_level']) && $_SESSION['userLogin']['user_level'] >= 6):
    header('Location: dashboard.php?wc=home');
    exit;
endif;

$Cookie = filter_input(INPUT_COOKIE, 'workcontrol', FILTER_VALIDATE_EMAIL);
?><!DOCTYPE html>
<html lang="pt-br">
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
        <base href="<?= BASE; ?>/campus/">
        <link rel="base" href="<?= BASE; ?>/campus/">

        <title>Bem-vindo(a) ao <?= ADMIN_NAME ?></title>
        <meta name="description" content="<?= ADMIN_DESC; ?>"/>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="robots" content="noindex, nofollow"/>

		<!--begin::Fonts -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700|Roboto:300,400,500,600,700">

		<!--end::Fonts -->

		<!--begin::Page Custom Styles(used by this page) -->
		<link href="_assets/css/pages/login/login-3.css" rel="stylesheet" type="text/css" />

		<!--end::Page Custom Styles -->

		<!--begin::Global Theme Styles(used by all pages) -->
		<link href="_assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="_assets/css/style.bundle.css" rel="stylesheet" type="text/css" />

		<!--end::Global Theme Styles -->

        <link rel="shortcut icon" href="_img/favicon.png" />
	</head>

	<!-- end::Head -->

	<!-- begin::Body -->
	<body class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--fixed kt-subheader--solid kt-aside--enabled kt-aside--fixed kt-page--loading">

		<!-- begin:: Page -->
		<div class="kt-grid kt-grid--ver kt-grid--root">
			<div class="kt-grid kt-grid--hor kt-grid--root  kt-login kt-login--v3 kt-login--signin" id="kt_login">
				<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
					<div class="kt-grid__item kt-grid__item--fluid kt-login__wrapper">
						<div class="kt-login__container">
							<div class="kt-login__logo">
								<a href="#">
									<img src="_img/logoxl.png">
								</a>
							</div>
							<div class="kt-login__signin">
                                <form class="kt-form" action="" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="callback" value="Login">
                                    <input type="hidden" name="callback_action" value="client_login">
									<div class="input-group">
                                        <input class="form-control" name="user_email" value="<?= $Cookie ? $Cookie : ''; ?>" placeholder="E-mail" type="email">
									</div>
									<div class="input-group">
										<input class="form-control" name="user_password" type="password" placeholder="Senha">
									</div>
									<div class="row kt-login__extra">
										<div class="col">
											<label class="kt-checkbox">
												<input type="checkbox" name="user_remember" value="1" <?= $Cookie ? 'checked' : '' ?>> Lembrar senha
												<span></span>
											</label>
										</div>
										<div class="col kt-align-right">
											<a href="javascript:;" id="kt_login_forgot" class="kt-login__link">Esqueceu a senha ?</a>
										</div>
									</div>
									<div class="kt-login__actions">
										<button type="submit" id="kt_login_signin_submit" class="btn btn-brand btn-elevate kt-login__btn-primary">Fazer Login</button>
									</div>
								</form>
							</div>
							<div class="kt-login__forgot">
								<form class="kt-form" action="" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="callback" value="Login">
                                    <input type="hidden" name="callback_action" value="admin_recover">
									<div class="input-group">
                                        <input class="form-control" name="user_email" value="<?= $Cookie ? $Cookie : ''; ?>" placeholder="Insira seu email abaixo para recuperar" autocomplete="off">
									</div>
									<div class="kt-login__actions">
										<button type="submit" id="kt_login_forgot_submit" class="btn btn-brand btn-elevate kt-login__btn-primary">Recuperar</button>&nbsp;&nbsp;
										<button id="kt_login_forgot_cancel" class="btn btn-light btn-elevate kt-login__btn-secondary">Cancelar</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- end:: Page -->

		<!-- begin::Global Config(global config for global JS sciprts) -->
		<script src="_js/global.js" type="text/javascript"></script>
		<!-- end::Global Config -->

		<!--begin::Global Theme Bundle(used by all pages) -->
		<script src="_assets/plugins/global/plugins.bundle.js" type="text/javascript"></script>
		<script src="_assets/js/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Global Theme Bundle -->

		<script src="_assets/js/pages/custom/login/login-general.js" type="text/javascript"></script>
		<script src="_js/workcontrol.js" type="text/javascript"></script>
	</body>

	<!-- end::Body -->
</html>
<?php
ob_end_flush();
