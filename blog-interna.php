<?php 

include('includes/posts.php');

$id = isset($_GET['id']) ? $_GET['id'] : 1;

?>

<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Blog</title>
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
                <?php include('includes/header.php'); ?>
                <!--Breadcrumb Banner Area Start-->
                <div class="breadcrumb-banner-area-blog">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="breadcrumb-text">
                                    <h1 class="text-center">Blog</h1>
                                    <div class="breadcrumb-bar">
                                        <ul class="breadcrumb text-center">
                                            <li><a href="index.php">Home</a></li>
                                            <li>Blog</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--End of Breadcrumb Banner Area-->
                <!--Blog Area Start--> 
                <div class="blog-area pt-100 pb-100">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-8 blog-post-item offset-lg-2">
                                <div class="blog-wrapper blog-details">
                                    <div class="blog-img img-full">
                                        <img src="<?= $posts["$id"]['imagem'] ?>" alt="">
                                    </div>
                                    <div class="blog-content">
                                        <div class="single-item-comment-view">
                                           <span><i class="zmdi zmdi-calendar-check"></i>16 de junho de 2025</span>                                           
                                       </div>
                                        <h2 style="font-weight: 700;"><?= $posts["$id"]['titulo'] ?></h2>
                                        <?= $posts["$id"]['conteudo'] ?>
                                    </div>
                                </div>
                               
                                <div class="common-tag-and-next-prev mt-60">
                                    <div class="next-prev-post">
                                        <ul>
                                            <li><a href="blog-interna.php?id=<?= $id - 1 ?>"><i class="zmdi zmdi-long-arrow-left"></i> Anterior</a></li>
                                            <li><a href="blog-interna.php?id=<?= $id + 1 ?>">Próximo<i class="zmdi zmdi-long-arrow-right"></i></a></li>
                                        </ul>
                                    </div>
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>
                <!--Blog Area End--> 
                <?php include('includes/footer.php'); ?>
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


<style>

.post {
  max-width: 800px;
  margin: 0 auto;
  padding: 2rem 1rem;
  line-height: 1.7;
  font-size: 1.05rem;
  color: #333;
}

.post-header {
  margin-bottom: 2rem;
}

.post-header h1 {
  font-size: 2rem;
  line-height: 1.3;
  margin-bottom: 0.75rem;
}

.post-header .post-subtitle {
  font-size: 1.2rem;
  color: #555;
}

.section {
  margin-top: 3rem;
  margin-bottom: 2rem;
}

.section h2 {
  font-size: 1.6rem;
  margin-bottom: 1rem;
  color: #222;
  line-height: 1.3;
  border-left: 4px solid #f4c542; /* detalhe amarelo suave */
  padding-left: 0.6rem;
}

.section p {
  margin-bottom: 1rem;
}

ul.bullets {
  margin: 1rem 0 1.5rem 1.5rem;
  padding: 0;
  list-style: disc;
}

ul.bullets li {
  margin-bottom: 0.6rem;
}


.post-footer {
  margin-top: 3rem;
  padding-top: 1.5rem;
  border-top: 1px solid #eee;
  font-size: 0.9rem;
  color: #666;
  text-align: center;
}

</style>