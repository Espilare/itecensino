<?php

include('includes/infocursos.php');

include('includes/posts.php');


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
        
		
		<script src="js/vendor/jquery-3.6.0.min.js"></script>
        <script src="js/vendor/jquery-migrate-3.3.2.min.js"></script>
		
	    
		
		<link rel="stylesheet" href="owl.carousel.min.css">
		<script src="owl.carousel.min.js"></script>
		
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
		<style>
		
		@media only screen and (max-width: 750px){
			.blackfriday{
				background-image: url(img/home/blackfriday_mobile.png) !important;
			}
			
			.itec_26{
				background-image: url(img/home/banner_itec_26_mobile.png) !important;
			}
			
		}
		
		</style>
        <!--Main Wrapper Start-->
        <div class="as-mainwrapper">
            <!--Bg White Start-->
            <div class="bg-white">
                <?php include('includes/header.php') ?>
                <!--Slider Area Start-->
                <div class="slider-area">
                    <div class="hero-slider owl-carousel">
                        
						<div class="single-slider itec_26" style="background-image: url(img/home/banner_itec_26.png)" style='cursor:pointer' onclick="window.location = 'https://itecensino.com.br/matricula.php'" >   
                            <div class="hero-slider-content">
								
							
                                <!--<h1 class="primary-color"><br><br><br><br><br><br></h1>
                                <p class="secondary-color"></p>
                                <div class="slider-btn" style='margin-top:75px'>
                                    <a class="button-default" href="matricula.php">Ver Resultado</a>
                                </div>-->
                            
                                
                            </div>
                        </div>
						
						<!--<div class="single-slider blackfriday" style="background-image: url(img/home/blackfriday.png)" style='cursor:pointer' onclick="window.location = 'https://itecensino.com.br/matricula.php'" >   
                            <div class="hero-slider-content">
								
							
                                <!--<h1 class="primary-color"><br><br><br><br><br><br></h1>
                                <p class="secondary-color"></p>
                                <div class="slider-btn" style='margin-top:75px'>
                                    <a class="button-default" href="matricula.php">Ver Resultado</a>
                                </div>--><!--
                            
                                
                            </div>
                        </div>-->
						
						<!--<div class="single-slider" style="background-image: url(img/home/Banner7.png)" style='cursor:pointer' >   
                            <div class="hero-slider-content">
								
							
                                <h1 class="primary-color"><br><br><br><br><br><br></h1>
                                <p class="secondary-color"></p>
                                <div class="slider-btn" style='margin-top:75px'>
                                    <a class="button-default" href="RESULTADO_BOLSAO_2026.pdf">Ver Resultado</a>
                                </div>
                            
                                
                            </div>
                        </div>-->
						
                        <div class="single-slider" style="background-image: url(img/home/banner_traumatologia.png)">   
                            <div class="hero-slider-content">
                                <h1 class="primary-color">Curso Técnico<br><span class="secondary-color" style=" margin-top: 8px;"> RADIOLOGIA</span></h1>
                                <p class="secondary-color">A área que mais cresce no Brasil, agora de volta no ITEC!</p>
                                <div class="slider-btn">
                                    <a class="button-default" href="matricula.php">Matricule-se</a>
                                </div>
                            </div>
                        </div>
                      
                        <div class="single-slider" style="background-image: url(img/home/banner2.png)">   
                            <div class="hero-slider-content">
                                <h1 class="primary-color">Curso Técnico<br><span class="secondary-color" style=" margin-top: 8px;"> ENFERMAGEM</span></h1>
                                <p class="secondary-color">O curso que mais coloca técnicos no mercado de trabalho é aqui. </p>
                                <div class="slider-btn">
                                    <a class="button-default" href="matricula.php">Matricule-se</a>
                                </div>
                            </div>
                        </div>
                       
                        <div class="single-slider" style="background-image: url(img/home/banner1.png)"> 
                            <div class="hero-slider-content">
                                <h1 class="primary-color">Ensino Fundamental <br>+ Ensino Médio </h1>
                                <p class="secondary-color">O melhor custo benefício para um ensino de qualidade está aqui. Garanta já a sua vaga. </p>
                                <div class="slider-btn">
                                    <a class="button-default" href="cursos.php">Saiba Mais!</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="single-slider" style="background-image: url(img/home/banner5.png)">   
                            <div class="hero-slider-content">
                                <h1 class="primary-color">MÉDIO + TÉCNICO</h1>
                                <p class="secondary-color">Ganhe tempo e saia na frente. Faça o Ensino Médio junto com o técnico. Economia de tempo e dinheiro pra você se 
                                    profissionalizar e estar pronto pro mercado.</p>
                                <div class="slider-btn">
                                    <a class="button-default" href="matricula.php">Matricule-se</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="single-slider" style="background-image: url(img/home/banner4.png)">   
                            <div class="hero-slider-content" >
                                <h1 class="primary-color">Cursos<br> Profissionalizantes</h1>
                                <p class="secondary-color">Aqui no ITEC, o foco da educação é te inserir no mercado de trabalho de forma prática. Escolha um dos nossos mais de 50 cursos profissionalizantes e esteja preparado para as oportunidades.
                                </p>
                                <div class="slider-btn">
                                    <a class="button-default" href="matricula.php">Matricule-se</a>
                                </div>
                            </div>
                        </div>
                       
                        <div class="single-slider" style="background-image: url(img/home/banner6_new.jpeg)">   
                            <div class="hero-slider-content" style="margin-left: 840px;">
                                <h1 class="primary-color">Curso Técnico<br><span class="secondary-color">ANÁLISES CLÍNICAS</span></h1>
                                <p class="secondary-color">Com alta demanda no mercado de trabalho, a carreira de Análises Clínicas é perfeita para você que quer trabalhar em hospitais, 
                                    laboratórios e com pesquisa. Temos parcerias com grandes instituições e especialistas que vão te preparar para o futuro.</p>
                                <div class="slider-btn">
                                    <a class="button-default" href="matricula.php">Matricule-se</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
				
				<script>

				//$('.hero-slider').owlCarousel({
				//	items: 1,
				//	loop: true,
				//	autoplay: true,
				//	
				//	nav: true,
				//	dots: false,
				//	autoplayHoverPause: false
				//});
				//
				//var slideControl = 0;
				//
				//function nextSlide(){
				//	const button = document.getElementsByClassName("owl-next")[0];
				//	button.click();
				//	
				//}
				//
				//setInterval(nextSlide,10000);
				
				</script>
				
                <!--Slider Area End-->
				<style>
				
				
				@media only screen and (max-width: 750px){
				
					.main_img{
						width:110%;
					}
					.single-slider{
						background-position-x: left;
					}
					
					
					
				}
				
				</style>
				
                <!--About Area Start--> 
                <div class="about-area mt-95">
                    <div class="container">
                        <div class="row">                            
                            <div class="col-lg-6">
                                <!--About Image Area Start-->
                                <div class="about-image-area" style="margin-left: -7vh;">
                                    <img class='main_img' src="img/home/img1.png" alt="">
                                </div>
                                <!--About Image Area End-->
                            </div>
                            <div class="col-lg-6" style="padding-left: 3vh;">
                                <div class="about-container">
                                    <h3 class="primary-color mobile_fix_h3">A sua melhor escolha<br> é o
                                    <span class="secondary-color"> ITEC </span> e podemos provar!</h3>
                                    <p>Além de te preparar para o mercado com o melhor custo benefício, no Ensino Regular (Fundamental + Médio) 
                                        a gente trabalha a educação empreendedora em nossos alunos, possibilitando mais protagonismo e conhecimento 
                                        para os próximos passos da sua carreira.</p>
                                        <p>No Ensino Técnico a gente é comprometido em inserir os alunos no campo 
                                        de estágio para possibilitar além da conclusão do curso, o conhecimento prático necessário para a entrada no 
                                        mercado de trabalho. </p>                                   
                                    <a class="button-default" href="sobrenos.php">Conheça a Nossa História</a>	      
									
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of About Area-->
                <!--Course Area Start-->
                <div class="course-area section-padding">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="section-title-wrapper">
                                    <div class="section-title">
                                        <h3 class='mobile_fix_h3'>Conheça Nossos Cursos</h3>                                        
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
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="cursos.php"><img src="<?= $v['img'] ?>" alt=""></a>                                        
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

                <div class="testimonial-area">
                    <div class="container">
                        <div class="row mt-80" >
                            <div class="col-md-12">
                                <div class="section-title-wrapper">
                                    <div class="section-title">
                                        <h3 style="text-align: center;" class='mobile_fix_h3'>Depoimentos de <span style="color: primary-color;">nossos Alunos</span></h3>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="testimonial-slider owl-carousel">
                                <div class="col-12">
                                    <!--Single Testimonial Area Start-->
                                    <div class="single-testimonial-area"> 
                                        <div class="testimonial-image">
                                            <img src="img/home/sara.png" alt="">
                                        </div>                                       
                                        <div class="testimonial-content">
                                            <p class="author-desc">  Meu interesse pela área da saúde vai além da arte do cuidar. Cuidar, do qual, a 
                                                instituição nos fornece através dos professores,amigos e colaboradores.O cuidado em se atentar às 
                                                necessidades que nós, estudantes, precisamos em nossa carreira e formação pessoal. O Itec, por si só, 
                                                já carrega um grande nome, um verdadeiro 'coração de mãe'. Digo isso pois a minha inscrição foi feita 
                                                através de indicações familiares, onde tais, já estão empregados na área. Cada dia que se passa, o meu amor 
                                                pela enfermagem cresce. O técnico é a base, e apenas um trampolim para maiores sonhos. Eu Sara, te convido 
                                                por meio dessas afirmações a vir fazer parte dessa equipe.</p>
                                            <p class="testimonial-author">Sara - Aluna</p>
                                        </div>
                                    </div>
                                    <!--Single Testimonial Area End-->
                                </div>
                                <div class="col-12">
                                    <!--Single Testimonial Area Start-->
                                    <div class="single-testimonial-area">
                                        <div class="testimonial-image">
                                            <img src="img/home/bruno.png" alt="">
                                        </div>
                                        <div class="testimonial-content">
                                            <p class="author-desc">Conheci o Itec através da minha irmã, que se formou como técnica de enfermagem 
                                                na instituição. Para eu escolher a escola em que começei a 
                                                estudar não foi difícil assim, atendimento com excelência, cordialidade e clara… Escola super flexível 
                                                para os alunos. Onde te escutam e te ajudam… desde a secretaria até a sala de aula… desde o porteiro até 
                                                a diretora. Eu amo o curso que faço, estou cada dia mais apaixonado na profissão, os professores nos deixam 
                                                apaixonados pela vivência que nos contam… a realidade… e a sabedoria. Sem dúvida indico o Itec para todos.</p>
                                            <p class="testimonial-author">Bruno Arruda - Aluno</p>
                                        </div>
                                    </div>
                                    <!--Single Testimonial Area End-->
                                </div>
                                <div class="col-12">
                                    <!--Single Testimonial Area Start-->
                                    <div class="single-testimonial-area">
                                        <div class="testimonial-image">
                                            <img src="img/home/geisiane.png" alt="">
                                        </div>
                                        <div class="testimonial-content">
                                            <p class="author-desc"> Desde então escolhi fazer o Técnico em Enfermagem, e o ITEC foi uma instituição que me abriu 
                                                as portas, de braços abertos. Passei por um momento em minha vida, onde precisei passar por uma séria cirurgia, e 
                                                tive um grande acolhimento por toda a instituição e sala de aula. Nesta Instituição conheci Professores que sempre 
                                                nos ensinam, que nós futuros Técnicos de Enfermagem, precisamos ser para os nossos futuros pacientes, sermos excelentes 
                                                profissionais, e além de tudo, gostar, amar o que vamos nos tornar.</p>
                                            <p class="testimonial-author">Geisiane Belmiro - Aluna</p>
                                        </div>
                                    </div>
                                    <!--Single Testimonial Area End-->
                                </div>                                                               
                            </div>
                        </div>
                    </div>
                </div>
                <!--Testimonial Area End-->

                <!--About Area Start--> 
                <div class="about-area mt-0 mb-100">
                    <div class="container">
                        <div class="about-box">
                            <div class="row align-items-center">
                                <div class="col-lg-7">
                                    <div class="about-container">
                                        <h3 class='mobile_fix_h3'>Dê mais um passo rumo ao sucesso<span class="secondary-color" style="font-weight: 800;"><br>COM O ITEC!</span></h3>
                                        <p>Com 10 anos de experiência, já formamos mais de cinco mil alunos. Somos referência em diversos cursos, 
                                            proporcionando conhecimento sólido e oportunidades de crescimento. Conte conosco para alcançar seus 
                                            objetivos educacionais e profissionais!.</p>
                                        <a class="button-default" href="matricula.php">Matricule-se!</a>	      
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <!--About Image Area Start-->
                                    <div class="about-image-area img-full">
                                        <img src="img/home/sucesso.png" alt="">
                                    </div>
                                    <!--About Image Area End-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of About Area-->
                
                <!--Fun Factor Area Start-->
                <div class="fun-factor-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-12">
                                <div class="single-fun-factor mb-30">
                                    <h2><span class="counter">15</span>+</h2>
                                    <h4>Anos no mercado</h4>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12">
                                <div class="single-fun-factor mb-30">
                                    <h2><span class="counter">5</span>mil+</h2>
                                    <h4>alunos formados</h4>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-12">
                                <div class="single-fun-factor mb-30">
                                    <h2><span class="counter">50</span>+</h2>
                                    <h4>Cursos Profissionalizantes</h4>
                                </div>
                            </div>                            
                        </div>
                    </div>
                </div>
                <!--End of Fun Factor Area-->                
                
                

                <!--Contact Area Start-->
                <div class="contact-area pt-100 pb-100">
                    <div class="container c-mobile">
                        <div class="row g-0">
                           <div class="col-md-12 col-lg-6 green-background" style="background-image: url(img/home/entre-contato.png); background-size: cover;">
                                <div > 
                                    
                                </div>
                            </div>
                           <div class="col-md-12 col-lg-6 blue-background">
                                <div class="contact-form-wrap" style="">
                                    <h2 class="contact-title" style="margin-bottom: 10px;">Chegou a Hora de Mudar<br><span class="secondary-color" style="font-size: 50px; line-height: 60px;"> O SEU FUTURO!</span></h2>
                                    <p style="color: white;">Dê mais um passo em direção ao sucesso, faça agora o seu cadastro e garanta uma bolsa desconto especial!
                                    </p>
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
											<!--<div class="col-12">
												<div class="contact-form-style mb-20">
													<input name="curso" placeholder="Curso" type="text">
												</div>
											</div>        -->                                    
											<div class="col-md-12">
												<div class="contact-form-style">
													<textarea id="form-message" name="message" placeholder="Sua mensagem"></textarea>
													<button class="button-default" type="submit" style="background: var(--secondary-color);"><span>Enviar</span></button>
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
				
				
                <!--Contact Area End-->

                 <!--Blog News Area Start--> 
                <div class="latest-area section-padding bg-white">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="section-title-wrapper">
                                    <div class="section-title">
                                        <h3 class='mobile_fix_h3'>Acompanhe nosso Blog</h3>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
						<?php $cont = 0; ?>
						<?php foreach($posts as $post): ?>
						
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-latest-item">
                                    <div class="single-latest-image">
                                        <a href="blog-interna.php?id=<?= $cont ?>"><img src="<?= $post['imagem'] ?>" alt=""></a>
                                    </div>
                                    <div class="single-latest-text">
                                        <h3><a href="blog-interna.php?id=<?= $cont ?>"><?= $post['titulo'] ?></a></h3>
                                        <div class="single-item-comment-view">
                                           <!--<span><i class="zmdi zmdi-calendar-check"></i>20 maio 2025</span>-->                                       
                                       </div>
                                       <p></p>
                                       <a href="blog-interna.php?id=<?= $cont ?>" class="button-default">Leia Mais</a>
                                    </div>
                                </div>
                            </div>
						<?php $cont++; ?>
						<?php endforeach; ?>
						
							
							
                        </div>
                    </div>
                </div>
                <!--End of Latest News Area--> 
                
				
				<?php include('includes/footer.php') ?>
				
            </div>   
            <!--End of Bg White--> 
        </div>    
        <!--End of Main Wrapper Area--> 
        
        
        
		<!-- jquery
		============================================ -->		
        <script src="js/vendor/modernizr-3.6.0.min.js"></script>
        
        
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

