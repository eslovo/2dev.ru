<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:56 PM
 */

/* HELPERS ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ */

/*
   This is a helper function
   1. scans given dir.
   2. displays an array based on scanned dir.
   3. copy array into new config file used to work with scanned dir.
*/
//helperMakeConfig4newDir('03KDXZU');
//helperMakeConfig4newDir('02YISMY');
//helperMakeConfig4newDir('01XJHSL');
   
function helperMakeConfig4newDir($dir){

    echo '$tplData[\''.$dir.'\'] =array('.PHP_EOL;

    $path =dirname(dirname(__FILE__)).'\tpl\\'.$dir;
    //echo $path; die;

    if(is_dir($path)){
        $files = scandir($path);

        foreach($files as $file){
            if($file !='..' && $file !='.'){
                echo 'array(\'dir\'=>\''.$dir.'\', \'folder\'=>\''.$file.'\', \'use\'=>\'yes\', \'page\'=>\'yes\', \'index\'=>\'index.html\', \'type\'=>array(\'TODO\', \'TODO\'), \'name_ru\'=>\'TODO\', \'name_en\'=>\'TODO\', \'photo\'=>array(\'standard\'), \'video\'=>array(\'url\')),'.PHP_EOL;
            }
        }
    }
    echo ');'.PHP_EOL;
};

require dirname(dirname(__FILE__)).SLASH.'tpl'.SLASH.'config.templates.landing.php';

/*editDirConfig($tplData['03KDXZU']);
die;*/
function editDirConfig($array){
    $row ='';
    foreach($array as $key=>$value){
        //print_r($value); die;
        $row.='<tr>'.PHP_EOL;
        $row.='<td>'.$key.'<td>';
            foreach($value as $i=>$data){
                $row.='<td>';
                if(is_array($data)){
                    foreach($data as $str){
                        $row.= $str.', ';
                    }
                }else{
                    if($i =='name_ru'){
                        $row.='<a class="noanimation" target="_blank" href="'.SITE_URL.'/tpl/'.$value['dir'].'/'.$value['folder'].'/'.$value['index'].'">'.$data.'</a>';
                    }else{
                        $row.=$data;
                    }
                }
                $row.='</td>'.PHP_EOL;
            }
        $row.='</tr>'.PHP_EOL;
    }
    $table ='<table border="1" width="100%">'.PHP_EOL;
    $table .=$row;
    $table .='</table>'.PHP_EOL;
    echo '<br/><br/><br/><br/><br/>';
    echo '<h1>DATA</h1>';
    echo '<br/><br/>';
    echo $table;
}


/* ACTUAL PAGE ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ ++ */



?>
<script type="text/javascript">$( "body" ).addClass( "projekte" );</script>

<div class="mod_article skull first block" id="image-29">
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

<?php


$filters =array(
    'misc'=>array('name_ru'=>'разное', 'name_en'=>'misc'),
    'home'=>array('name_ru'=>'дом', 'name_en'=>'home'),
    'build'=>array('name_ru'=>'строительство', 'name_en'=>'build'),
    'remont'=>array('name_ru'=>'ремонт', 'name_en'=>'remont'),
    'beauty'=>array('name_ru'=>'красота', 'name_en'=>'beauty'),
    'edu'=>array('name_ru'=>'образование и курсы', 'name_en'=>'edu'),
    'pub'=>array('name_ru'=>'реклама', 'name_en'=>'pub'),
    'car'=>array('name_ru'=>'авто', 'name_en'=>'car'),
    'trip'=>array('name_ru'=>'туризм', 'name_en'=>'trip'),
    'artist'=>array('name_ru'=>'артисты', 'name_en'=>'artist'),
    'event'=>array('name_ru'=>'праздники', 'name_en'=>'event'),
    'sale'=>array('name_ru'=>'продажи', 'name_en'=>'sale'),
    'food'=>array('name_ru'=>'продукты', 'name_en'=>'food'),
    'security'=>array('name_ru'=>'безопасность', 'name_en'=>'security'),
    'service'=>array('name_ru'=>'услуги', 'name_en'=>'service'),
    'company'=>array('name_ru'=>'бизнес', 'name_en'=>'company'),
    'law'=>array('name_ru'=>'юристы', 'name_en'=>'law'),
    'toys'=>array('name_ru'=>'игрушки', 'name_en'=>'toys'),
    'health'=>array('name_ru'=>'здоровье', 'name_en'=>'health'),
    'hh'=>array('name_ru'=>'персонал', 'name_en'=>'hh'),
    'blank'=>array('name_ru'=>'болванка', 'name_en'=>'blank'),
    'flowers'=>array('name_ru'=>'цветы', 'name_en'=>'flowers'),
    'fitness'=>array('name_ru'=>'фитнес', 'name_en'=>'fitness'),
    'almaz'=>array('name_ru'=>'ювелирка', 'name_en'=>'almaz'),
    'biju'=>array('name_ru'=>'бижутерия', 'name_en'=>'biju'),
    'cargo'=>array('name_ru'=>'грузоперевозки', 'name_en'=>'cargo'),
    'design2'=>array('name_ru'=>'дизайн', 'name_en'=>'design2'),
    'wear'=>array('name_ru'=>'одежда', 'name_en'=>'wear'),
    'fat'=>array('name_ru'=>'похудение', 'name_en'=>'fat'),
    'hit'=>array('name_ru'=>'хиты', 'name_en'=>'hit'),
    'sale'=>array('name_ru'=>'продажи', 'name_en'=>'sale'),
    //'xxx'=>array('name_ru'=>'xxx', 'name_en'=>'xxx'),
);
?>

<div class="mod_article grid no_padding_top last block" id="grid-30">
  <div class="mod_inside">

      <div id="filter_wrapper">
          <ul id="filter">
              <li data-filter="*" class="active"><span>Все</span></li>
                <?php
                foreach($filters as $index=>$filter){
                    ?><li data-filter=".<?php echo $index; ?>"><span><?php echo $filter['name_ru']; ?></span></li><?php
                }
                ?>
              <hr class="clear">
          </ul>
      </div>
      

<div id="isotope">

    <?php

    $tplText =[];
    $tplText[1]='<strong>Рассылка Афиши (вер. 1)</strong><br/>Дизайн и программирование универсального модуля рассылки. Интеграция в сушествующую систему. Подписчик может настраивать интересующие жанры и частоту рассылки. Настраиваемый транспорт: локальный почтовик, SENDGRID API, Gmail и прочее. Баннеры сверху и снизу (750х140).';
    //print_r($tplData);


    // 03KDXZU

    //$tplData =$tplData['03KDXZU'];

    foreach($tplData as $index=>$tplFolder){

    foreach($tplFolder as $key=>$val){

        //if($index !='01XJHSL') break;
        //if($index !='02YISMY') break;
        //if($index !='03KDXZU') break;

        $typeStr ='';
        $type =$val['type'];
        $projectUrl =SITE_URL.'/tpl/'.$index.'/'.$val['folder'].'/'.$val['index'];

        $photoNum =0;

        if($val['photo'][0] =='standard'){
            $photoUrl =SITE_URL.'/tpl/screens/'.$val['folder'].'.png';
        }else{
            $photoUrl =SITE_URL.'/tpl/'.$val['folder'].'/'.$val['photo'][0];
        }


        if($LANG =='ru'){$photoCaption =$val['name_ru'];}
        if($LANG =='en'){$photoCaption =$val['name_en'];}



        foreach($type as $t){ $typeStr .=' '.$t; }

        echo '
        <div class="item width_33 teaser team__ '.$typeStr.'">
            <div class="ce_image block">';
                if($val['page'] =='yes'){
                    echo '<a class="noanimation" target="_blank" href="'.$projectUrl.'">';
                }
                echo '
                    <div class="image_container">
                        <div class="image_overflow">
                        <img src="'.$photoUrl.'">
                        </div>
                        <div class="image_container_wrapper project_teaser_wrapper">
                            <div class="table">
                                <div class="table-cell">
                                    <div class="caption"><strong>'.$photoCaption.'</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>';
                if($val['page'] =='yes'){
                    echo '</a>';
                }
                echo '
            </div>
        </div>
        ';

    }
    }

    ?>


</div>
      <hr class="clear">
      <!-- @clear -->
  </div>
    <div class="border top"></div>
    <div class="border bottom"></div>
</div>