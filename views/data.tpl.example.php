<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 04-Dec-16 7:17 AM
 */
 //echo $unit.'::'.$op; die;
 
$type =$route[1];
$dir =$route[2];
$folder =$route[3];

// adaptive - ADA01SXX0 - 01_newswire
//echo '<br/><br/><br/><br/><br/><br/>';
//echo $type. ' - '.$dir. ' - '.$folder; die;

require dirname(dirname(__FILE__)).SLASH.'tpl'.SLASH.'config.templates.'.$type.'.php';
//print_r($tplData); die;

$tplItem =array();
foreach ($tplData[$dir] as $key => $value) {
  //print_r($value); die;
  if($value['folder'] ==$folder){
    $tplItem =$value;
    break;
  }
}

$tplItemExample ="
                      Array
                      (
                          [dir] => ADA01SXX0
                          [folder] => 01_newswire
                          [use] => yes
                          [page] => yes
                          [index] => index.html
                          [type] => Array
                              (
                                  [0] => build
                              )

                          [name_ru] => новостной
                          [name_en] => название
                          [photo] => Array
                              (
                                  [0] => newswire_1.jpg
                                  [1] => newswire_2.jpg
                                  [2] => newswire_3.jpg
                                  [3] => newswire_4.jpg
                              )

                          [video] => Array
                              (
                                  [0] => kONE4u7At4M
                              )
";

$videoUrl =''; // this is demo
$photoUrl =''; // this is demo
$unitPhoto =$tplItem['photo'];
$unitText =$tplItem['text_ru'];
$videoUrl =$tplItem['video'][0];
if(empty($videoUrl)){$photoUrl =SITE_URL.'/tpl/'.$dir.'/'.$val['folder'].'/00.jpg';}

$promoHTML =''; // either video or photo block
if(!empty($videoUrl)){
  $promoHTML ='<iframe width="560" height="315" src="https://www.youtube.com/embed/'.$videoUrl.'" frameborder="0" allowfullscreen></iframe>';
} elseif (!empty($photoUrl)){
  $promoHTML ='<img class="rsImg " src="'.$photoUrl.'" width="800" height="600" alt="">';
} else {
    $promoHTML ='<img class="rsImg " src="'.$photoUrl.'" width="800" height="600" alt="">';
}


//print_r($tplItem); die;

$urlPrev ='';
$urlNext ='';
/*foreach ($workData as $key=>$val){
    if(empty($urlNext)){
        $urlPrev ='/tpl/'.$dir.'/'.$unit.'/';
        if($key ==$unit){
            $urlNext='следующее';
        }
    }else{
        if($val['page'] =='yes'){
            $urlNext='/work/example/'.$key.'/';
            break;
        }else{
            $urlNext ='';
        }
    }
}*/

//print_r($unitData); die;

?>
<style>
    .ce_image {text-align: center;}
    .ce_image img {max-width: 600px;}
    .top_btn {text-align: center; width: 100%;}
    .top_btn div{margin-left: auto; margin-right: auto; margin-top: 10px;}
    .action-btn {font-size: 30px; border: 1px solid #000;line-height: 40px;width: 278px;float:left;margin-left: 20px;}
    .action-btn a{color:white;text-transform:uppercase;}
</style>

<script type="text/javascript">$( "body" ).addClass( "project" );</script>

<div class="mod_article first last block" id="article-31" style="background-color: #666;">

  <div class="mod_inside">
      <div class="project_content">
          <div class="ce_text project_intro block" style="background-color: #999;padding: 10px;color:white;">
              <div class="inner_text">
                  <div class="headlines">


                  </div>
                  <figure class="image_container float_above">
                      <?php echo $promoHTML; ?>
                       <?php 
                    if(!empty($tplItem['livelink'])){
                      ?>
                      <div class="mod_inside top_btn">
                        <div>
                          <div class="action-btn">
                            <a href="<?php echo SITE_URL; ?>/form/order/display/" class="hyperlink_txt fancyFrameOrder noanimation" title="Подать заявку" rel="">Подать заявку</a>
                          </div>   
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <div class="action-btn">
                            <a target="_blank" href="http://<?php echo $tplItem['livelink'].'.2dev.'.$ZONE; ?>" class="noanimation hyperlink_txt" title="Live Dемо" rel="">Live Dемо</a>
                          </div>                         
                        </div>                         
                      </div>
                      <?php
                    }
                  ?>
                  </figure>
                  <p><?php echo $unitText; ?></p>
                  <hr class="clear">
                  <br class="clear">
                 
                  <hr class="clear">
              </div>
          </div>



    <div class="ce_semantic_html5 imagegroup block" style="background-color: #666;margin: 10px;">

        <?php

            foreach($unitPhoto as $key=>$photo){
                    $photoUrl =SITE_URL.'/tpl/'.$dir.'/'.$folder.'/'.$photo;
                    ?>
                    <div class="ce_image block"  style="padding: 10px;">
                        <div class="headlines">


                        </div>
                        <figure class="image_container" style="background-color: #666;border-top:0;">
                                <img class="rsImg " src="<?php echo $photoUrl; ?>" width="100%" height="100%" alt="">
                        </figure>
                    </div>

                    <?php
                
            }

        ?>




    </div>
  <div class="border_wrapper">
      <div class="border bottom"></div>
  </div>
</div>
<?php

if(!empty($urlNext)){
    ?><a href="<?php echo $urlNext; ?>" class="show_next_project"><span>Следующая работа</span> <i class="fa fa-angle-right" aria-hidden="true"></i></a><?php
} else {
    ?><a href="/templates/adaptive/" class="show_next_project"><span>Назад в раздел Портфолио</span> <i class="fa fa-angle-left" aria-hidden="true"></i></a><?php
}

?>

<div class="project_footer prev next" style="background-color: #666;">
    <div class="project_footer_inner">
                  <a href="<?php echo $urlPrev; ?>" class="b_prev">Предыдущий</a>


          <a href="/templates/adaptive/" class="b_overview">×</a>

                  <a href="<?php echo $urlNext; ?>" class="b_next">Следующий</a>


        <hr class="clear"><!-- @clear -->
    </div>
    <div class="border bottom"></div>
</div>


      <hr class="clear"><!-- @clear -->

  </div>

    <div class="border top"></div>
    <div class="border bottom"></div>

</div>