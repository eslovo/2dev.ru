<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:56 PM
 */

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



<div class="mod_article grid no_padding_top last block" id="grid-30">
  <div class="mod_inside">

      <div id="filter_wrapper">
          <ul id="filter">
              <li data-filter="*" class="active"><span>Все</span></li>
              <li data-filter=".sites"><span>Сайты</span></li>
              <li data-filter=".landings"><span>Лэндинги</span></li>
              <li data-filter=".email"><span>Email</span></li>
              <li data-filter=".banners"><span>Баннеры</span></li>
              <li data-filter=".other"><span>Другое</span></li>
              <hr class="clear">
          </ul>
      </div>
      

<div id="isotope">

    <?php


    foreach($workData as $key=>$val){

        $typeStr ='';
        $type =$val['type'];
        $projectUrl ='/work/example/'.$key.'/';

        $photoNum =0;
        $photoUrl =SITE_URL.'/images/work/'.$val['dir'].'/'.$workPhotos[$key][$photoNum];

        if($LANG =='ru'){$photoCaption =$val['name_ru'];}
        if($LANG =='en'){$photoCaption =$val['name_en'];}



        foreach($type as $t){ $typeStr .=' '.$t; }

        echo '
        <div class="item width_33 teaser team__ '.$typeStr.'">
            <div class="ce_image block">';
                if($val['page'] =='yes'){
                    echo '<a href="'.$projectUrl.'">';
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

    ?>


</div>
      <hr class="clear">
      <!-- @clear -->
  </div>
    <div class="border top"></div>
    <div class="border bottom"></div>
</div>