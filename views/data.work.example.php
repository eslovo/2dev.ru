<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 04-Dec-16 7:17 AM
 */

 //echo $unit.'::'.$op; die;
 
$unit =$route[2];

$unitData =$workData[$unit];
$unitPhoto =$workPhotos[$unit];
$unitText =$workText[$unit];
$unitDomain =$workDomain[$unit];


$urlPrev ='';
$urlNext ='';
foreach ($workData as $key=>$val){
    if(empty($urlNext)){
        $urlPrev ='/work/example/'.$key.'/';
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
}

//print_r($unitData); die;

$photoUrl =SITE_URL.'/images/work/'.$unit.'/1200/'.$unitPhoto[1];
//$photoUrl =SITE_URL.'/images/work/'.$unit.'/noiz-orig-1.jpg';



?>

<script type="text/javascript">$( "body" ).addClass( "project" );</script>


<div class="mod_article first last block" id="article-31">
  <div class="mod_inside">
      <div class="project_content">



<style type="text/css">

     .ce_image {text-align: center;}
     .ce_image img {max-width: 600px;}
     .middle {
         /*background-color:yellow;*/
         margin: 0 auto;
         padding: 20px 0 50px 0;
         width: 100%;
         max-width: 600px;
     }
    /* On screens that are 540px wide or less */
    @media screen and (max-width: 768px) {
        .middle { font-size: 12px; padding: 20px 0 50px 0; width: 90%;}
    }
 </style>

          <div class="mod_article skull first block" id="image-29">
              <div class="mod_inside">
                  <div class="ce_image first last block">
                      <div class="headlines">

                      </div>

                      <?php include_once dirname(dirname(__FILE__)).'/inc.a.page-img-no-menu.php'; ?>

                  </div>
                  <hr class="clear">
                  <!-- @clear -->
              </div>
              <div class="border top"></div>
              <div class="border bottom"></div>
          </div>


         <div class="middle">
             <p><?php echo $unitText; ?><br/>сайт: <a target="_blank" href="<?php echo $unitDomain; ?>"><?php echo $unitDomain; ?></a> </p>
         </div>

    <div class="ce_semantic_html5 imagegroup block">

        <?php

            foreach($unitPhoto as $key=>$photo){
                if($key!=0){
                    $photoUrl =SITE_URL.'/images/work/'.$unit.'/1200/'.$photo;
                    ?>
                    <div class="ce_image block">
                        <div class="headlines">


                        </div>
                        <figure class="image_container">
                                <img class="rsImg " src="<?php echo $photoUrl; ?>" width="100%" height="100%" alt="">
                        </figure>
                    </div>

                    <?php
                }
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
    ?><a href="/work/info/" class="show_next_project"><span>Назад в раздел Портфолио</span> <i class="fa fa-angle-left" aria-hidden="true"></i></a><?php
}

?>

<div class="project_footer prev next">
    <div class="project_footer_inner">
                  <a href="<?php echo $urlPrev; ?>" class="b_prev">Предыдущий</a>


          <a href="/work/info/" class="b_overview">×</a>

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