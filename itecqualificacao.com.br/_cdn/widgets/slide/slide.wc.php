<?php

echo '<div class="workcontroltime" id="' . (!empty($SlideSeconts) ? $SlideSeconts : 3) . '"></div>';
echo '<link rel="stylesheet" href="' . BASE . '/_cdn/widgets/slide/slide.wc.css"/>';
echo '<script src="' . BASE . '/_cdn/widgets/slide/slide.wc.js"></script>';

$Read = new Read;
$Read->ExeRead(DB_SLIDES, "WHERE slide_status = 1 AND slide_start <= NOW() AND (slide_end >= NOW() OR slide_end IS NULL) ORDER BY slide_date DESC");
if ($Read->getResult()):
    $i_slide = 1;
    echo "<section class=' wc_slides'>";
//    echo "<h1 class='wc_slide_title'>Conteúdo em destaque:</h1>";
    foreach ($Read->getResult() as $Slide):
        extract($Slide);
        $SlideLink = (strstr($slide_link, 'http') ? $slide_link : BASE . "/{$slide_link}");
        $SlideTarget = (strstr($slide_link, 'http') ? ("target='_blank'") : null);
        echo "<article class='wc_slide_item" . ($i_slide == 1 ? ' first' : null) . "'>
            

        <a>
        <picture alt='Para Fortaleza'>      
        <source media='(min-width: 1600px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=2000&h=1080'/>
        <source media='(min-width: 1366px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=1600&h=1280'/>
        <source media='(min-width: 1280px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=1366&h=800'/>
        <source media='(min-width: 960px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=1280&h=800'/>
        <source media='(min-width: 768px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=960&h=1280'/>
        <source media='(min-width: 480px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=800&h=1080'/>
        <source media='(min-width: 1px)' srcset='" . BASE . "/tim.php?src=uploads/{$slide_image}&w=480&h=800'/>
        <img src='" . BASE . "/uploads/{$slide_image}' alt='Para Fortaleza' title='Para Fortaleza'/>
        </picture>
        </a>
            
            
            
            <div class='filter'></div>
            <div class='wc_slide_item_desc'>
                <h1><a {$SlideTarget} title='{$slide_title}' href='{$SlideLink}'>{$slide_title}</a></h1>
                <p><a class='btn_line line_white'{$SlideTarget} title='{$slide_title}' href='{$SlideLink}'>{$slide_desc}</a></p>
            </div>

        </article>";
        $i_slide ++;
    endforeach;

    if ($Read->getRowCount() > 1):
        echo "<div class='wc_slide_pager'>";
        echo "<span class='active'></span>";
        echo str_repeat("<span></span>", $Read->getRowCount() - 1);
        echo "</div>";
    endif;

    echo "<div class='clear'></div>";
    echo "</section>";
endif;