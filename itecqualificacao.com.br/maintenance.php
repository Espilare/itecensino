<style>
.workcontrol_maintenance_content{
    display: block;
    background: #999 url(<?=REQUIRE_PATH;?>/images/bg/maintenance1.png) top center no-repeat;
    background-attachment: fixed;
    background-size: cover;
    /*background: #008068;*/
    position: fixed;
    width: 100%;
    height: 100%;
}

.workcontrol_maintenance_content .maintenance_box{
    display: block;
    width: 600px;
    margin: 10% auto;
    max-width: 90%;
    background: rgba(255,255,255,0.7);
    padding: 50px;
    text-align: center;
}
.workcontrol_maintenance_content .maintenance_box img{
 width:50%;   
 /*margin-left: 25%;*/
}
.workcontrol_maintenance_content .maintenance_box h1{
    font-size: 2em;
    font-weight: 600;
    color: #C54550;
    text-shadow: 1px 1px 0 #eee;
    text-align: center;
}

.workcontrol_maintenance_content .maintenance_box p {
    display: inline-block;
    margin: 5px 0;
    text-align: center;
}
.workcontrol_maintenance_content .maintenance_box a {
    display: inline-block;
    text-align: center;
}

</style>
<article class="workcontrol_maintenance_content">
    <div class="maintenance_box al-center">
        <img class="main_logo" src="<?= INCLUDE_PATH; ?>/images/logox.png" alt="<?= SITE_NAME; ?> - <?= SITE_SUBNAME; ?>" title="<?= SITE_NAME; ?> - <?= SITE_SUBNAME; ?>"/>
        <h1>Nosso site está em construção!</h1>
        <p>Neste momento, estamos trabalhando para melhorar ainda mais sua experiência em nosso site.</p>
        <p><b>Inauguraremos uma nova plataforma de comunicação com você !</b></p>
        <p> Volta Redonda <br> <a href="2433407528">(24)3340-7528</a> / <a href="24999087528">(24)999087528</a> </p> <br>
        <p> Resende <br> <a href="2433213080">(24)3321-3080</a> / <a href="24992126160">(24)99212-6160</a></p>
        <br>
        <em class="al-center">Atenciosamente<br> ITEC Instituto Tecnológico de Capacitação.</em>
    </div>
</article>  
