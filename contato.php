<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Itec</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0">
        
		<!-- favicon
		============================================ -->		
        <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
	   
		<!-- Bootstrap CSS
		============================================ -->		
        <link rel="stylesheet" href="css/bootstrap.min.css">
        
		<!-- Fontawsome CSS
		============================================ -->
        <link rel="stylesheet" href="css/font-awesome.min.css">
        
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
                
				
				<?php include('includes/header.php')?>			
				
                <!--Breadcrumb Banner Area Start-->
				
                <!--Breadcrumb Banner Area Start-->
                <div class="breadcrumb-banner-area-cursos">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="breadcrumb-text">
                                    <h1 class="text-center">Entre em Contato</h1>
                                    <div class="breadcrumb-bar">
                                        <ul class="breadcrumb text-center">
                                            <li><a href="index.html">Home</a></li>
                                            <li>contato</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <!--End of Breadcrumb Banner Area-->
                <!--Contact Area Start-->
                <div class="contact-area pt-100 pb-100">
                    <div class="container">
                        <div class="row g-0">
                           <div class="col-md-12 col-lg-6 blue-bg">
                                <div class="edubuzz-address">
                                    <h2 class="contact-title">Pronto para transformar o seu futuro?</h2>
                                    <p>Junte-se ao ITEC e descubra como uma formação de excelência pode ampliar suas oportunidades profissionais. Clique aqui e fale com nossa equipe de matrículas para garantir sua vaga hoje mesmo.</p>
                                    <ul>
                                        <li><i class="fa fa-fax"></i> Unidades: Volta Redonda, Barra Mansa, Resende, Angra dos Reis, Parque Mambucaba.</li>
                                        <li><a href="https://api.whatsapp.com/send/?phone=552435120102&text=Ol%C3%A1%2C+vim+pelo+site+do+ITEC%21+Gostaria+de+mais+informa%C3%A7%C3%B5es%2C+pode+me+ajudar%3F&type=phone_number&app_absent=0" style="color: white;"><i class="fa fa-phone"></i> Telefone : (24) 3512-0102</a></li>
										<li><a href="https://api.whatsapp.com/send/?phone=5524974003287&text=Ol%C3%A1%2C+vim+pelo+site+do+ITEC%21+Gostaria+de+mais+informa%C3%A7%C3%B5es%2C+pode+me+ajudar%3F&type=phone_number&app_absent=0" style="color: white;"><i class="fa fa-phone"></i> Telefone : (24) 97400-3287</a></li>                                      
                                    </ul>
                                    <div class="contact-social">
                                        <h3><strong>Nos siga nas redes sociais.</strong></h3>
                                        <ul>
                                            <li><a href="https://www.facebook.com/itec.ensino/?locale=pt_BR"><i class="zmdi zmdi-facebook"></i></a></li>                                            
                                            <li><a href="https://www.instagram.com/itec.ensino/"><i class="zmdi zmdi-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
							
							
							
                           <div class="col-md-12 col-lg-6 yellow-bg">
								<div class="contact-form-wrap">
									<h2 class="contact-title">Entre em Contato!</h2>
									<form id="contact-form">
										<div class="row">
											<div class="col-12">
												<div class="contact-form-style mb-20">
													<input name="name" id="form-name" placeholder="Nome*" type="text">
												</div>
											</div>
											<div class="col-12">
												<div class="contact-form-style mb-20">
													<input name="phone" id="form-phone" placeholder="Telefone*" type="text">
												</div>
											</div>
											<div class="col-12">
												<div class="contact-form-style mb-20">
													<input name="email" id="form-email" placeholder="Email*" type="email">
												</div>
											</div>
											<div class="col-md-12">
												<div class="contact-form-style">
													<textarea name="message" id="form-message" placeholder="Envie sua mensagem"></textarea>
													<button id="submitContactForm" class="button-default" type="submit"><span>Send Email</span></button>
												</div>
											</div>
										</div>
									</form>
									<p class="form-messege"></p>
								</div>
							</div>
							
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
							
							
							
							
							
                        </div>
                    </div>
                </div>
                <!--Contact Area End-->
               <?php include('includes/footer.php')?>		
			   
			   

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
       
        
		<!-- plugins JS
		============================================ -->		
        <script src="js/plugins.js"></script>
        
		<!-- main JS
		============================================ -->		
        <script src="js/main.js"></script>
    </body>
</html>