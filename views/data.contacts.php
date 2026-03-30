<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:56 PM
 */
 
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
         <h1 class="ce_headline first">Контакты</h1>

         <hr class="clear">
         <!-- @clear -->
     </div>

     <div class="border top"></div>
     <div class="border bottom"></div>

 </div>


<?php
    if(is_array($address) && $address!=''){
        foreach ($address as $key => $city) {
            foreach ($city as $ind => $value) {
                ?>
            <div class="mod_article no_padding_top last block" id="article-348">
                <div class="mod_inside">
                    <div class="ce_text template_left first block">
                        <div class="headlines">
                         <h3><a href="tel:<?php echo $value['phoneLink']; ?>"><span class="phone"><?php echo $value['phone']; ?></span></a></h3>
                        </div>
                        <p>
                        <?php echo $value['bz-center']; ?>
                        <br /><?php echo $value['street']; ?>
                        <br /><?php echo $value['city']; ?>, <?php echo $value['index']; ?>
                        <br />Email:&nbsp;<a class="noanimation" href="<?php echo $value['emailLinkCoded']; ?>" class="hyperlink_txt" title="Подать заявку" rel=""><?php echo $value['emailCoded']; ?></a>
                        </p>
                        <br/>
                        <hr class="clear" style="width:75%">
                    </div>
                    <div class="ce_text block template_right last block">

                        <div class="headlines">

                        </div>
                        <p>
                            <script type="text/javascript" charset="utf-8" async src="<?php echo $value['yaMap']; ?>"></script>
                        </p>
                        <hr class="clear">
                    </div>
                    <hr class="clear">
                    <!-- @clear -->
                    <hr class="clear">
                    <!-- @clear -->
                </div>
                <div class="border top"></div>
                <div class="border bottom"></div>
            </div>
                <?php
            }
        }
     }