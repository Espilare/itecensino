<?php


include('includes/infocursos.php');

$resultados = array_values(array_filter($cursos, fn($curso) => strpos($curso['titulo'], $_GET['curso']) !== false));

?>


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
                <!--Header Area Start-->
                <?php include('includes/header.php') ?>
                <!--End of Header Area-->
                <!--Breadcrumb Banner Area Start-->
                <div class="breadcrumb-banner-area-cursos-interna">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="breadcrumb-text">
                                    <h1 class="text-center"><?= $resultados[0]['titulo']; ?></h1>
                                    <div class="breadcrumb-bar">
                                        <ul class="breadcrumb text-center">
                                            <li><a href="index.php">Home</a></li>
                                            <li><?= $resultados[0]['titulo']; ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of Breadcrumb Banner Area-->
				
				<style>
				
				.title_custom {
					font-size: 42px !important;
					margin-bottom: 20px;
					padding-top: 22px;
					color: var(--primary-color);
					font-weight: 700 !important;
					/* max-width: 540px; */
					line-height: 1.2;
					/* text-transform: capitalize; */
				}
				
				.custom_box{
					background: var(--primary-color) !important;
					color: white !important;
					padding: 15px 34px;
					font-weight: 300 !important;
					text-transform: none !important;
				}
				
				</style>
				
                <!--Course Area Start-->
                <div class="course-details-area section-padding">
                    <div class="container">
                        <div class="row">
                           <div class="col-lg-9 col--12">
                                <div class="course-details-right-sidebar">
                                    <div class="events-details-img1 img-full">

											<h3 class="title_custom"><?= $resultados[0]['titulo']; ?></h3>

                                        <img alt="" src="<?= $resultados[0]['img']; ?>">
                                    </div>
                                    <div class="about-lectures ">
                                        <h3 class="custom_box">Sobre o Curso</h3>
                                        <p><?= $resultados[0]['sobre'];  ?></p>
                                    </div>
                                    <div class="event-content">
                                        <h3 class="content2 ">Área de atuação</h3>
                                        <p><?= $resultados[0]['area'];  ?></p>
                                    </div>
                                    <div class="course-duration mb-30 mt-30">
                                        <div class="duration-title">
                                            <div class="text"><span>Módulos</span></div>
                                        </div>
                                        <div class="duration-text">
										
											<?php 
											
											$resultados[0]['titulo']; 
											
											$modulos = explode(";",$resultados[0]['modulos']);
											
											foreach($modulos as $modulo){
												echo "<div class='text'><span>$modulo</span></div>";
											}
											
											
											?>
											
                                            <!--
                                            <div class="text"><span>Dinamismo e Compromisso Com o Sucesso</span></div>
                                            <div class="text"><span>Empreendedor De Sucesso</span></div>
                                            <div class="text"><span>Excel - Essencial 365</span></div>
                                            <div class="text"><span>Excel - Intermediário 365</span></div>
                                            <div class="text"><span>Rotinas Administrativas</span></div>
                                            <div class="text"><span>Gestão De Pessoas</span></div>
											-->
											
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-lg-3 mt-37">
                                <div class="sidebar-widget">
                                   <div class="single-sidebar-widget" style="margin-bottom: 40px;">
                                        <h3 class="sidebar-title">Informações</h3>
                                        <ul class="course-menu">
                                            <!--<li>Carga horária:<span><?= $resultados[0]['cargahoraria'];  ?></span></li>-->
                                            <li>Duração:<span><?= $resultados[0]['tempo'];  ?></span></li>                                            
                                        </ul>
                                    </div>     
									
																		
                                    <div class="single-sidebar-widget">
                                        <a href="matricula.php"><img src="img/cursos/banner-lateral.png"></a>
                                    </div> 									
									
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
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