<?php 

$promoSet['faq'] = array(
	'url' => SITE_URL.'/info/chavo/', 
	'img' => SITE_URL.'/images/question-marks-web.png', 
	'title'=>'"Частые Вопросы"', 
	'subtitle' => 'мы собрали самые популярные вопросы наших клиентов'
	);

$promoSet['doc'] = array(
	'url' => SITE_URL.'/info/docs/', 
	'img' => SITE_URL.'/images/folders-web.png', 
	'title'=>'"Документы"', 
	'subtitle' => 'все необходимое для работы с нами'
	);

?>
<br/>

<!-- Block Start -->
<div class="mod_article no_padding_top last block" id="article-348">
    <div class="mod_inside">

	<?php
	$cnt =0;
	$blockClass ='ce_text template_half_left first block';
	foreach ($promoOption as $key => $value) {
		$cnt++;
		if($cnt ==3) break;
		?>
        <br/>
        <br/>
			<div class="<?php echo $blockClass; ?>"> <!-- kontakt_left -->
            <div class="headlinesInfo"><h2><?php echo $promoSet[$value]['title']; ?><br/><span>(<?php echo $promoSet[$value]['subtitle']; ?>)</span></h2></div>
            <p>
                <a class="noanimation" href="<?php echo $promoSet[$value]['url']; ?>">
                    <img src="<?php echo $promoSet[$value]['img']; ?>" alt="" />
                </a>
            </p>
            <hr class="clear">
                <br/>
                <br/>
        </div>
		<?php
		$blockClass ='ce_text template_half_right second block';
	}
	?>

        <hr class="clear">
        <!-- @clear -->
        <hr class="clear">
        <!-- @clear -->
    </div>
    <div class="border top"></div>
    <div class="border bottom"></div>
</div><!-- Block End -->
<br/>