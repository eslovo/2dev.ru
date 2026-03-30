<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 18-Mar-17 10:01 PM
 */

$chavoText[]=array(
	'flag' => 'textLong',
	'blockId' => 'bizOffer',
	'title' => 'Презентация',
	'textShort' => '',
	'textLong' => '<p>Ознакомьтесь с нашим Коммерческим Предложением.</p>
	<p>В нем мы сфокусировались на наиболее важных аспектах создания и продвижения сайтов, которые являются нашими ключевыми конкурентными преимуществами. </p>
	<p>
	Скачать <a class="ce_link noanimation fancyFrameOrder" href="'.SITE_URL.'/files/20170731/2DEV.pdf">Коммерческое предложение</a><br/>
	</p>'
);

$chavoText[]=array(
	'flag' => 'textLong',
	'blockId' => 'yourVision',
	'title' => 'Ваше видение', 
	'textShort' => '',
	'textLong' => '<p>Бриф с вопросами для четкого определения целей, стоящих перед будущим сайтом.</p>
	<p>Мы создаем сайт для Вас и только Вы знаете каким он должен быть.</p>
	<p>Скачать <a class="ce_link noanimation" href="'.SITE_URL.'/files/20170411/2DEV.RU-DOCX/20170411/00 Бриф.docx">Бриф.Создание Сайта.</a></p>'
);
 
$chavoText[]=array(
	'flag' => 'textLong',
	'blockId' => 'bizWork',
	'title' => 'Бизнес-Процесс: Работа', 
	'textShort' => '',
	'textLong' => '<p>Содержит общее описание работ с момента заключения сделки и до ее закрытия.</p>
	<p>Не содержит детальной информации о процессе создания Дизайна и Сборки Сайта.</p>
	<p>Скачать <a class="ce_link noanimation fancyFrameOrder" href="'.SITE_URL.'/files/20170411/2DEV.RU-DOCX/20170411/01 Бизнес-Процесс-Работа.pdf">Бизнес-Процесс: Работа.</a></p>'
);
 
$chavoText[]=array(
	'flag' => 'textLong',
	'blockId' => 'bizDiz',
	'title' => 'Бизнес-Процесс: Дизайн', 
	'textShort' => '',
	'textLong' => '<p>Содержит пошаговое описание процесса создания Дизайна Сайта.</p>
	<p>Процесс интерактивный и требует обязательного тесного взаимодействия с Клиентом.</p>
	<p>Скачать <a class="ce_link noanimation fancyFrameOrder" href="'.SITE_URL.'/files/20170411/2DEV.RU-DOCX/20170411/02 Бизнес-Процесс-Дизайн.pdf">Бизнес-Процесс: Дизайн.</a></p>'
);
 
$chavoText[]=array(
	'flag' => 'textLong',	
	'blockId' => 'bizSite', 
	'title' => 'Бизнес-Процесс: Сайт', 
	'textShort' => '',
	'textLong' => '<p>Пошаговое описание процесса Сборки Сайта.</p>
	<p>Обязательное согласование функционала Сайта с Клиентом т.к. от его объема напрямую зависит объем и стоимость работ.</p>
	<p>Обязательная фиксация согласованного объема в Техническом Задании, а стоимости в Договоре.</p>
	<p>Скачать <a class="ce_link noanimation fancyFrameOrder" href="'.SITE_URL.'/files/20170411/2DEV.RU-DOCX/20170411/03 Бизнес-Процесс-Сайт.pdf">Бизнес-Процесс: Сайт.</a></p>'
);
 
$chavoText[]=array(
	'flag' => 'textLong',	
	'blockId' => 'wordpressMan', 
	'title' => 'WordPress Инструкции', 
	'textShort' => '',
	'textLong' => '<p>Мы подготовили учебный материал для начинающих пользователей системой управления сайтом WordPress.</p>
	<p>В архиве вы найде фотографии с коментариями как и что происходит. Это наглядная и простая для понимания подача материала в отличии от длинных и скучных текстов.</p>
	<p>
	Скачать <a class="ce_link noanimation" href="'.SITE_URL.'/files/20170617/01-WordPress-rabota-v-Redaktore.zip">Работа в Редакторе WordPress</a><br/>
	Скачать <a class="ce_link noanimation" href="'.SITE_URL.'/files/20170617/02-WordPress-rabota-s-Failami.zip">Работа c Файлами WordPress.</a><br/>
	</p>'
);
 
 

?>



<div class="mod_article skull first block" id="article-314">
     <div class="mod_inside">
         <div class="ce_image first last block">
             <div class="headlines">
             </div>

             <?php include_once dirname(dirname(__FILE__)).'/inc.a.page-img.php'; ?>

         </div>
         <hr class="clear">
         <!-- @clear -->
     </div>
     <div class="border top"></div>
     <div class="border bottom"></div>
 </div>

<div class="mod_article gallery no_padding_top block" id="article-315">

    <div class="mod_inside">
        <h1 class="ce_headline first" style="line-height:1.2em;">Документы</h1>

        <hr class="clear">
        <!-- @clear -->
    </div>

    <div class="border top"></div>
    <div class="border bottom"></div>

</div>




<div class="mod_article mobile_margin_top gallery no_padding_top new_max_width block" id="leistungen">

  <div class="mod_inside modInfo">


		<div class="pageInnerNav">
		  	<ul>
			  	<?php
				foreach ($chavoText as $key => $text) { 
					?><li class="">
					<a href="<?php echo SITE_URL; ?>/info/docs/#<?php echo $text['blockId']; ?>" class="ce_link noanimation">- <?php echo $text['title']; ?></a>
					</li>
				<?php 
				} 
				?>
		  	</ul>
		</div>


<?php
	foreach ($chavoText as $key => $text) {
		
		?>
			<div class="ce_semantic_html5"><!-- Start of Q -->	
				<div class="ce_text">	
					<div class="headlines fullWidth">	
					<h2 id="<?php echo $text['blockId']; ?>">№<?php echo $key+1; ?>: <?php echo $text['title']; ?></h2>	
					<h3>.</h3>
				</div>
		<?php

		if($text['flag'] =='textLong'){ 

			?>
			<div itemprop="description">
				<div id="showMore_<?php echo $key; ?>">
					<?php echo $text['textLong']; ?>
				</div>
			</div>
			<?php

		}else{
			?>
			<style>
				.pressReleaseMoreLess { float: right; border: 1px solid silver; margin: 10px 0; 
				padding: 5px; background-color: white; text-align: left; cursor: pointer; }
				.pressReleaseMoreLess span:hover{cursor:pointer; color:#9F0102}
			</style>	
			<div itemprop="description">
				<div id="show_<?php echo $key; ?>" style="max-height: 260px;">
					<?php echo $text['textShort']; ?>
				</div>
				<div id="showMore_<?php echo $key; ?>" style="display: none;">
					<?php echo $text['textLong']; ?>
				</div>
				<div class="pressReleaseMoreLess"><span id="btn_<?php echo $key; ?>">Развернуть >></span></div>
			</div>
			
				<script>
				var animation = false, textReleaseLess = $("#show_<?php echo $key; ?>").html(), textRelease = $("#showMore_<?php echo $key; ?>").html(), rlMaxHeight = $("#show_<?php echo $key; ?>").get(0).scrollHeight;
				$("#show_<?php echo $key; ?>").css("max-height", rlMaxHeight);
				$(".pressReleaseMoreLess").click(function() {
				    if(!animation)
				     {
				        animation = true;
				        var spanText = "Развернуть >>", mx_height = rlMaxHeight, text = textReleaseLess;
				        if($("#show_<?php echo $key; ?>").css("max-height") == rlMaxHeight + "px"){
				            $("#show_<?php echo $key; ?>").html(textRelease);
				            mx_height = $("#show_<?php echo $key; ?>").get(0).scrollHeight;
				            spanText = "<< Свернуть"
				        }
				        $("#show_<?php echo $key; ?>").animate({"max-height": mx_height}, {duration: 1, complete: function(){
				            if($("#show_<?php echo $key; ?>").css("max-height") == rlMaxHeight + "px"){
				                $("#show_<?php echo $key; ?>").html(textReleaseLess);
				            };
				            $("span#btn_<?php echo $key; ?>").text(spanText);

				            animation = false;
				        }});
				     }
				});
				</script>
				<?php
				
		}
			?>

			<hr class="clear">	
			</div>	
			</div>	
			<br/><br/><!-- End of Q -->	

			<?php
	}
?>






</div>
</div>


<div class="devideBlock">&nbsp;</div>


