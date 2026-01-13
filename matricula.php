<?php

include('includes/infocursos.php');


if(isset($_GET['categoria'])){
	$cursos = array_values(array_filter($cursos, fn($curso) => strpos($curso['categoria'], $_GET['categoria']) !== false));
}

?>

<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Itec - Cursos Profissionalizantes</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        
		<!-- favicon
		============================================ -->		
        <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
	   
		<!-- Bootstrap CSS
		============================================ -->		
        <link rel="stylesheet" href="css/bootstrap.min.css">
        
		<!-- Fontawsome CSS
		============================================ -->
        <link rel="stylesheet" href="css/font-awesome.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha384-XXXXXXXX" crossorigin="anonymous">
        
        <!-- Metarial Iconic Font CSS
		============================================ -->
        <link rel="stylesheet" href="css/material-design-iconic-font.min.css">
        
        <!-- Plugin CSS
		============================================ -->
        <link rel="stylesheet" href="css/plugin.css">
        
		<!-- Style CSS
		============================================ -->
        <link rel="stylesheet" href="style.css">
        
		<!-- Responsive CSS
		============================================ -->
        <link rel="stylesheet" href="css/responsive.css">
        
		
	    
    </head>
    <body>
        <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
        <!--Loading Area Start-->
        <div class="loading">
    		<div class="text-center middle">
    			<div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
    		</div>
    	</div>
        <!--Loading Area End-->

        <!--Main Wrapper Start-->
        <div class="as-mainwrapper">
            <!--Bg White Start-->
            <div class="bg-white">
                <?php include('includes/header.php') ?>
                <!--Slider Area Start-->
                <div class="slider-area">
                    <div class="hero-slider owl-carousel">                        
                        <!--Single Slider Start-->
                        <div class="single-slider-matricula" style="background-image: url(img/home/matricula.png)">   
                            <div class="hero-slider-content" style="margin-left: 350px; margin-top: -95px;">
                                <h1 class="primary-color" style="font-size: 72px; line">Invista no<br> seu futuro!<br>Venha para<br><span class="secondary-color" style="font-weight: 800;"> o ITEC!</span></h1>
                                <!--<p class="secondary-color">Escolha entre um dos nossos mais de 50 cursos profissionalizantes e esteja preparado para o sucesso!
                                </p>-->
                                <div class="slider-btn">
                                    <a class="button-default" href="blog-interna.php?id=0">Mais Informações</a>
                                </div>
                            </div>
                        </div>
                        <!--Single Slider End-->                        
                    </div>
                </div>
                <!--Slider Area End-->

                <!--About Area Start--> 
                <div class="about-area mb-100 mt--250">
                    <div class="container" style="text-align: center;">
                        <div class="about-box" style="backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.3);">
                            <div class="row align-items-center">
                                <div class="col-md-12 col-lg-12">
                                    <div class="contact-form-wrap" style="padding: 42px 60px;">
                                        <h2 class="contact-title" style="font-size: 46px; margin-bottom: 10px; text-align: center; color: var(--primary-color);">Chegou a Hora de Mudar<br><span class="secondary-color" style="font-size: 70px; line-height: 76px;"> O SEU FUTURO!</span></h2>
                                        <h4 class="mb-30" style="color: var(--primary-color); text-align: center;">Dê mais um passo em direção ao sucesso, faça agora<br> o seu cadastro e garanta um desconto especial!
                                        </h4>
                                        <form id="contact-form" action="mail.php" method="post">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="contact-form-style mb-20">
                                                        <input id="form-name" name="name" placeholder="Nome*" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="contact-form-style mb-20">
                                                        <input id="form-phone" name="phone" placeholder="Telefone*" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="contact-form-style mb-20">
                                                        <input id="form-email" name="email" placeholder="Email*" type="email">
                                                    </div>
                                                </div>
                                                <!--
												<div class="col-12">
                                                    <div class="contact-form-style mb-20">
                                                        <input name="email" placeholder="Curso" type="email">
                                                    </div>
                                                </div>  
												-->
                                                <div class="col-md-12">
                                                    <div class="contact-form-style" style="justify-content: center;">
                                                        <textarea id='form-message' name="message" placeholder="Sua mensagem"></textarea>
                                                        <button class="button-default" type="submit" style="background: var(--secondary-color) none repeat scroll 0 0;"><span>Enviar</span></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <p class="form-messege"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of About Area-->
                
				<script>
				document.addEventListener("DOMContentLoaded", function() {
					const form = document.querySelector("#contact-form");
				
					form.addEventListener("submit", function(e) {
						e.preventDefault(); // Stop default submission
				
						const nome = document.querySelector("#form-name").value.trim();
						const phone = document.querySelector("#form-phone").value.trim();
						const email = document.querySelector("#form-email").value.trim();
						const mensagem = document.querySelector("#form-message").value.trim();
				
						if (!nome || !email || !mensagem) {
							alert("Por favor, preencha todos os campos!");
							return;
						}
				
						const xhr = new XMLHttpRequest();
						xhr.open("POST", "include/enviar-contato.php", true);
						xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
				
						xhr.onload = function() {
							if (xhr.status === 200) {
								try {
									const response = JSON.parse(xhr.responseText);
									if (response.status) {
										alert("Mensagem enviada com sucesso!");
										//location(reload);
										//form.reset();
									} else {
										alert("Erro ao enviar: " + (response.message || "Tente novamente."));
									}
								} catch (error) {
									console.log(error);alert("Erro inesperado na resposta.");
								}
							} else {
								alert("Erro ao conectar com o servidor.");
							}
						};
				
						const params = `nome=${encodeURIComponent(nome)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}&mensagem=${encodeURIComponent(mensagem)}`;
						xhr.send(params);
					});
				});
				</script>
				
                <!--Course Area Start-->
                <div class="section-padding" style='display:none'>
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="section-title-wrapper">
                                    <div class="section-title">
                                        <h3 style="text-align: center;">Conheça Nossos Cursos</h3>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
							<?php $i = 0; ?>
                            <?php foreach($cursos as $t => $v): ?>
							<?php $i++; 
									if($i > 6){
										break;
									}
							?>
                            <div class="col-lg-4 col-md-6 col-12 mb-30px">
                                <div class="single-item mb-30">
                                    <div class="single-item-image overlay-effect">
                                        <a href="fundamental_medio.html"><img src="<?= $v['img'] ?>" alt=""></a>                                        
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="curso-detalhes.php?curso=<?= $v['titulo'] ?>"><?= $v['titulo'] ?></a></h4>
                                        <p><?= mb_substr($v['sobre'],0,75,'UTF-8') . "..." ?></p>
                                        <div class="single-item-content">
                                            <a href="curso-detalhes.php?curso=<?= $v['titulo'] ?>" class="button-default" style="border-radius: 5px;">Conheça</a>                                                                                  
                                        </div> 
                                        
                                    </div>
                                </div>
                            </div>
						
						<?php endforeach; ?>
                               
                            </div>
                            <div class="col-md-12 col-sm-12 text-center">
                                <a href="cursos.php" class="button-default button-large">Conheça Mais Cursos<i class="zmdi zmdi-chevron-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of Course Area-->                           
                
				
				<?php include('includes/footer.php') ?>
				
            </div>   
            <!--End of Bg White--> 
        </div>    
        <!--End of Main Wrapper Area--> 
        
        
        
		<!-- jquery
		============================================ -->		
        <script src="js/vendor/modernizr-3.6.0.min.js"></script>
        <script src="js/vendor/jquery-3.6.0.min.js"></script>
        <script src="js/vendor/jquery-migrate-3.3.2.min.js"></script>
        
		<!-- popper JS
		============================================ -->		
        <script src="js/popper.min.js"></script>
        
		<!-- bootstrap JS
		============================================ -->		
        <script src="js/bootstrap.min.js"></script>
        
		<!-- AJax Mail JS
		============================================ -->		
        <script src="js/ajax-mail.js"></script>
        
		<!-- plugins JS
		============================================ -->		
        <script src="js/plugins.js"></script>
        
		<!-- main JS
		============================================ -->		
        <script src="js/main.js"></script>
    </body>
</html>