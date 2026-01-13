<?php

include('includes/infocursos.php');


if(isset($_GET['categoria'])){
	$cursos = array_values(array_filter($cursos, fn($curso) => strpos($curso['categoria'], $_GET['categoria']) !== false));
}

?>


<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Itec = Cursos</title>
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
                <!--Header Area Start-->
                
				<?php include('includes/header.php') ?>
				
                <!--End of Header Area-->
                <!--Breadcrumb Banner Area Start-->
                <div class="breadcrumb-banner-area-cursos">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="breadcrumb-text">
                                    <h1 class="text-center">Nossos Cursos</h1>
                                    <div class="breadcrumb-bar">
                                        <ul class="breadcrumb text-center">
                                            <li><a href="index.php">Home</a></li>
                                            <li>cursos</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of Breadcrumb Banner Area-->  
				
				
				<?php if(isset($_GET['categoria'])): ?>
				
                
				
				
				<?php 
				
				$detalhes = "";
				
				switch($_GET['categoria']){
					case "Ensino Médio":
						$detalhes = "Formação completa do 1º ao 3º ano, preparando o aluno para vestibulares, ENEM e ingresso no mercado de trabalho.";
						break;
				
					case "Fundamental":
						$detalhes = "Ensino Fundamental com base sólida em leitura, escrita, matemática e ciências, desenvolvendo competências essenciais para as próximas etapas.";
						break;
				
					case "Cursos Profissionalizantes":
						$detalhes = "Cursos profissionalizantes focados em habilidades práticas para capacitação rápida e inserção no mercado de trabalho.";
						break;
				
					case "Cursos Técnicos":
						$detalhes = "Formação técnica especializada, unindo teoria e prática para qualificação profissional em diversas áreas.";
						break;
				
					default:
						$detalhes = "";
				}
				
				
				?>
				
				
				<style>
				
				.about-box-missao {
					background: var(--secondary-color);
				}
				
				
				</style>
				
               <div class="about-area mt-0">
                    <div class="container">
                        <div class="about-box-missao">
                            <div class="row align-items-center">
                                <div class="col-lg-7">
                                    <div class="about-container">
                                        <h3 style="color: white; line-height: 1.3;"><?= $_GET['categoria'] ?></h3>
                                        <h4 style="color: white; line-height: 1.3;"><?= $detalhes ?></h4>
                                              
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <!--About Image Area Start-->
                                    <div class="about-image-area" style="text-align: center;">
                                        <img src="img/home/missao.png" alt="">
                                    </div>
                                    <!--About Image Area End-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
				
				
				
				<?php else: ?>
				
				<style>
                /* Centraliza a linha de botões */
                .search-category .row {
                display: flex;
                justify-content: center;
                gap: 20px; /* espaçamento entre botões */
                flex-wrap: wrap; /* para responsividade */
                margin-top: 40px;               
                }
                </style>

                <div class="row mt-80" >
                    <div class="col-md-12">
                        <div class="section-title-wrapper">
                            <div class="section-title">
                                <h3 style="text-align: center;">Conheça Nossos <span style="color: secondary-color;">Cursos</span></h3>                                        
                            </div>
                        </div>
                    </div>
                </div>
				
    


                
				
				
				<?php endif; ?>
				
				
				<style>
                /* Container centralizado */
				.search-category .row {
					display: flex;
					justify-content: center;
					gap: 25px;
					flex-wrap: wrap;
					margin-top: 40px;
				}
				
				/* Card estilo o da imagem */
				.card-curso {
					background: var(--primary-color);
					color: #ffffff;
					width: 269px;
					height: 160px;
					border-radius: 15px;
					padding: 18px 12px;
					text-align: center;
					display: flex;
					flex-direction: column;
					justify-content: center;
					align-items: center;
					text-decoration: none;
					font-weight: 600;
					font-size: 16px;
					box-shadow: 0 4px 10px rgba(0,0,0,0.15);
					transition: transform .22s ease, box-shadow .22s ease, background .22s ease;
				}
				
				/* Ícone no topo do card */
				.card-curso .card-icon {
					width: 56px;
					height: 56px;
					margin-bottom: 12px;
					display: inline-flex;
					align-items: center;
					justify-content: center;
				}
				
				/* Ajuste do SVG para usar a cor do texto (white) */
				.card-curso .card-icon svg {
					width: 100%;
					height: 100%;
					display: block;
					stroke: currentColor;
					fill: none;
					stroke-width: 1.7;
				}
				
				/* Texto do card (permite quebra) */
				.card-curso .card-text {
					line-height: 1.05;
					font-size: 15px;
				}
				
				/* Hover */
				.card-curso:hover {
					background: var(--primary-color);
					transform: translateY(-5px);
					box-shadow: 0 10px 22px rgba(0,0,0,0.25);
				}
				</style>
				
               <div class="search-category">
					<div class="container" style="max-width: 100%;">
						<div class="row">
				
							<!-- Educação Infantil --><!--
							<a class="card-curso" href="cursos.php?categoria=Educação Infantil" aria-label="Educação Infantil">
								<span class="card-icon" aria-hidden="true">
									
									<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="true">
										<circle cx="12" cy="5" r="3" />
										<path d="M12 8v4" />
										<path d="M8 15h8v2a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-2z" />
										<rect x="7" y="17" width="10" height="4" rx="1" />
										<path d="M6 12l6-4 6 4" />
									</svg>
								</span>
								<span class="card-text">Educação<br>Infantil</span>
							</a>-->
							
							<!-- Fundamental I e II -->
							<a class="card-curso" href="cursos.php?categoria=Fundamental" aria-label="Fundamental I e II">
								<span class="card-icon" aria-hidden="true">
									<!-- ícone: mochila escolar -->
									<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="true">
										<path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
										<rect x="5" y="6" width="14" height="14" rx="2" />
										<path d="M9 12h6" />
										<path d="M12 12v5" />
										<circle cx="12" cy="17" r="1" />
									</svg>
								</span>
								<span class="card-text">Fundamental<br>I e II</span>
							</a>
							
							<!-- Ensino Médio -->
							<a class="card-curso" href="cursos.php?categoria=Ensino Médio" aria-label="Ensino Médio">
								<span class="card-icon" aria-hidden="true">
									<!-- ícone: chapéu de formatura (melhorado) -->
									<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="true">
										<path d="M22 10l-10-5-10 5 10 5z" />
										<path d="M6 12v5c0 2.5 2.5 4 6 4s6-1.5 6-4v-5" />
										<line x1="12" y1="15" x2="12" y2="21" />
										<circle cx="12" cy="21" r="1" />
									</svg>
								</span>
								<span class="card-text">Ensino<br>Médio</span>
							</a>
							
							<!-- Cursos Profissionalizantes -->
							<a class="card-curso" href="cursos.php?categoria=Cursos Profissionalizantes" aria-label="Cursos Profissionalizantes">
								<span class="card-icon" aria-hidden="true">
									<!-- ícone: maleta de trabalho -->
									<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="true">
										<rect x="3" y="7" width="18" height="13" rx="2" />
										<path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
										<path d="M3 13h18" />
										<path d="M10 13v3" />
										<path d="M14 13v3" />
									</svg>
								</span>
								<span class="card-text">Cursos<br>Profissionalizantes</span>
							</a>
							
							<!-- Cursos Técnicos -->
							<a class="card-curso" href="cursos.php?categoria=Cursos Técnicos" aria-label="Cursos Técnicos">
								<span class="card-icon" aria-hidden="true">
									<!-- ícone: chave inglesa + chave de fenda -->
									<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-hidden="true">
										<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
									</svg>
								</span>
								<span class="card-text">Cursos<br>Técnicos</span>
							</a>
				
						</div>
					</div>
				</div>
				
				
				
				
				
                <!--Course Area Start-->
                <div class="pt-50 pb-100">
                    <div class="container">
                        
                        <div class="row">
						<?php foreach($cursos as $t => $v): ?>
						
                            <div class="col-lg-4 col-md-6 col-12 mb-30">
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="curso-detalhes.php?curso=<?= $v['titulo'] ?>"><img src="<?= $v['img'] ?>" alt=""></a>                                        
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
							
							<!--
							
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="fundamental_medio.html"><img src="img/home/medio.png" alt=""></a>
                                        <div class="courses-hover-info">                                            
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Ensino Médio</a></h4>
                                        <p>Ensino médio com foco no mercado e continuidade da educação empreendedora, 
                                        com cursos profissionalizantes para aprimoramento das habilidades e na formação de grandes profissionais,</p>
                                     <div class="single-item-content">
                                        <a href="#.html" class="button-default" style="border-radius: 5px;">Conheça</a>                                                                                  
                                    </div>                                     
                                    </div>
                                    
                                </div>
                            </div>
							
							
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/home/enfermagem.png" alt=""></a>                                        
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html"> Curso Técnico - Enfermagem</a></h4>
                                        <p>O curso técnico de maior expressão na região, com material didático atualizado e 
                                        super tecnológico, amplo campo de estágio e de fácil acesso.</p>
                                     <div class="single-item-content">
                                        <a href="#.html" class="button-default" style="border-radius: 5px;">Conheça</a>                                                                                  
                                    </div>                                    
                                    </div>                                     
                                </div>
                            </div>
							
							
                            <div class="mt-30 col-lg-4 col-md-6 col-12">
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/home/analises-clinicas.png" alt=""></a>                                        
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Curso Técnico - Análises Clínicas</a></h4>
                                        <p>A porta de entrada para se profissionalizar nessa área com eficiência e maior 
                                        facilidade de entrada nesse mercado carente de profissionais. </p>
                                     <div class="single-item-content">
                                        <a href="#.html" class="button-default" style="border-radius: 5px;">Conheça</a>                                                                                  
                                    </div>                                         
                                    </div>
                                    
                                </div>
                            </div>
							
							
                            <div class="mt-30 col-lg-4 col-md-6 col-12">
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/home/administrativo.png" alt=""></a>                                        
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Assistente Administrativo</a></h4>
                                        <p>Atua nos processos administrativos de empresas urbanas e rurais, apoiando 
                                        setores como RH, finanças, produção, logística e vendas, conforme procedimentos operacionais e a legislação vigente.</p>
                                     <div class="single-item-content">
                                        <a href="#.html" class="button-default" style="border-radius: 5px;">Conheça</a>                                                                                  
                                    </div>                                        
                                    </div>                                    
                                </div>
                            </div>
							
							
                            <div class="mt-30 col-lg-4 col-md-6 col-12">
                                <div class="single-item">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/home/contabilidade.png" alt=""></a>                                        
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Assistente de Contabilidade</a></h4>
                                        <p>Preparar o aluno para executar rotinas contábeis, como organização e 
                                        classificação de documentos, lançamentos, apuração de impostos, conciliações, emissão de notas e arquivamento.</p>
                                     <div class="single-item-content">
                                        <a href="#.html" class="button-default" style="border-radius: 5px;">Conheça</a>                                                                                  
                                    </div>                                          
                                    </div>
                                     
                                </div>
                            </div> 

							
							
							
                            <div class="row">
                            <div class="col-md-12">
                                <div class="pagination-content number">
                                    <ul class="pagination">
                                        <li><a href="#"><i class="zmdi zmdi-chevron-left"></i></a></li>
                                        <li><a href="#">1</a></li>
                                        <li><a href="#">2</a></li>
                                        <li><a href="#">3</a></li>
                                        <li><a href="#">4</a></li>
                                        <li class="current"><a href="#"><i class="zmdi zmdi-chevron-right"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
						-->
						
						
                        </div>
                    </div>
                </div>
                <!--End of Course Area-->

                <!--Course Area Start-->
                <!--<div class="course-area bg-white section-padding">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="section-title-wrapper">
                                    <div class="section-title">
                                        <h3>POPULAR COURSES</h3>
                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
						
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item mb-50">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/course/1.jpg" alt=""></a>
                                        <div class="courses-hover-info">
                                            <div class="courses-hover-action">
                                                <div class="courses-hover-thumb">
                                                    <img src="img/teacher/1.png" alt="small images">
                                                </div>
                                                <h4><a href="#">Derek Spafford</a></h4>
                                                <span class="crs-separator">/</span>
                                                <p>Professor</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Photoshop CC 2017</a></h4>
                                        <p>There are many variations of sages of Lorem Ipsum available, but the mrity have suffered alteration in some orm.</p>
                                        <div class="single-item-content">
                                           <div class="single-item-comment-view">
                                               <span><i class="zmdi zmdi-accounts"></i>59</span>
                                               <span><i class="zmdi zmdi-favorite"></i>19</span>
                                           </div>
                                           <div class="single-item-rating">
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star-half"></i>
                                           </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item mb-50">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/course/2.jpg" alt=""></a>
                                        <div class="courses-hover-info">
                                            <div class="courses-hover-action">
                                                <div class="courses-hover-thumb">
                                                    <img src="img/teacher/1.png" alt="small images">
                                                </div>
                                                <h4><a href="#">Derek Spafford</a></h4>
                                                <span class="crs-separator">/</span>
                                                <p>Professor</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Illustrator CC 2017</a></h4>
                                        <p>There are many variations of sages of Lorem Ipsum available, but the mrity have suffered alteration in some orm.</p>
                                        <div class="single-item-content">
                                           <div class="single-item-comment-view">
                                               <span><i class="zmdi zmdi-accounts"></i>59</span>
                                               <span><i class="zmdi zmdi-favorite"></i>19</span>
                                           </div>
                                           <div class="single-item-rating">
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star-half"></i>
                                           </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item mb-50">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/course/3.jpg" alt=""></a>
                                        <div class="courses-hover-info">
                                            <div class="courses-hover-action">
                                                <div class="courses-hover-thumb">
                                                    <img src="img/teacher/1.png" alt="small images">
                                                </div>
                                                <h4><a href="#">Derek Spafford</a></h4>
                                                <span class="crs-separator">/</span>
                                                <p>Professor</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Indesign CC 2017</a></h4>
                                        <p>There are many variations of sages of Lorem Ipsum available, but the mrity have suffered alteration in some orm.</p>
                                        <div class="single-item-content">
                                           <div class="single-item-comment-view">
                                               <span><i class="zmdi zmdi-accounts"></i>59</span>
                                               <span><i class="zmdi zmdi-favorite"></i>19</span>
                                           </div>
                                           <div class="single-item-rating">
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star-half"></i>
                                           </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item mb-50">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/course/4.jpg" alt=""></a>
                                        <div class="courses-hover-info">
                                            <div class="courses-hover-action">
                                                <div class="courses-hover-thumb">
                                                    <img src="img/teacher/1.png" alt="small images">
                                                </div>
                                                <h4><a href="#">Derek Spafford</a></h4>
                                                <span class="crs-separator">/</span>
                                                <p>Professor</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Photoshop CC 2017</a></h4>
                                        <p>There are many variations of sages of Lorem Ipsum available, but the mrity have suffered alteration in some orm.</p>
                                        <div class="single-item-content">
                                           <div class="single-item-comment-view">
                                               <span><i class="zmdi zmdi-accounts"></i>59</span>
                                               <span><i class="zmdi zmdi-favorite"></i>19</span>
                                           </div>
                                           <div class="single-item-rating">
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star-half"></i>
                                           </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item mb-50">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/course/5.jpg" alt=""></a>
                                        <div class="courses-hover-info">
                                            <div class="courses-hover-action">
                                                <div class="courses-hover-thumb">
                                                    <img src="img/teacher/1.png" alt="small images">
                                                </div>
                                                <h4><a href="#">Derek Spafford</a></h4>
                                                <span class="crs-separator">/</span>
                                                <p>Professor</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Illustrator CC 2017</a></h4>
                                        <p>There are many variations of sages of Lorem Ipsum available, but the mrity have suffered alteration in some orm.</p>
                                        <div class="single-item-content">
                                           <div class="single-item-comment-view">
                                               <span><i class="zmdi zmdi-accounts"></i>59</span>
                                               <span><i class="zmdi zmdi-favorite"></i>19</span>
                                           </div>
                                           <div class="single-item-rating">
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star-half"></i>
                                           </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-item mb-50">
                                    <div class="single-item-image overlay-effect">
                                        <a href="courses-details.html"><img src="img/course/6.jpg" alt=""></a>
                                        <div class="courses-hover-info">
                                            <div class="courses-hover-action">
                                                <div class="courses-hover-thumb">
                                                    <img src="img/teacher/1.png" alt="small images">
                                                </div>
                                                <h4><a href="#">Derek Spafford</a></h4>
                                                <span class="crs-separator">/</span>
                                                <p>Professor</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="single-item-text">
                                        <h4><a href="courses-details.html">Indesign CC 2017</a></h4>
                                        <p>There are many variations of sages of Lorem Ipsum available, but the mrity have suffered alteration in some orm.</p>
                                        <div class="single-item-content">
                                           <div class="single-item-comment-view">
                                               <span><i class="zmdi zmdi-accounts"></i>59</span>
                                               <span><i class="zmdi zmdi-favorite"></i>19</span>
                                           </div>
                                           <div class="single-item-rating">
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star"></i>
                                               <i class="zmdi zmdi-star-half"></i>
                                           </div>
                                        </div>   
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="pagination-content number">
                                    <ul class="pagination">
                                        <li><a href="#"><i class="zmdi zmdi-chevron-left"></i></a></li>
                                        <li><a href="#">1</a></li>
                                        <li><a href="#">2</a></li>
                                        <li><a href="#">3</a></li>
                                        <li><a href="#">4</a></li>
                                        <li class="current"><a href="#"><i class="zmdi zmdi-chevron-right"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>-->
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