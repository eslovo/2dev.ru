<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 10-Dec-16 8:50 AM
 */
 
?>
<footer id="footer"> 
<br/> 
    <div class="inside">
        <div class="mod_inside">          
        <?php

        foreach ($address as $key => $city) {
            foreach ($city as $ind => $value) {
                ?>   
                <div class="gorod-container">
                    <div class="gorod">
                        <div class="city"><?php echo $value['city']; ?>: </div>
                        <ul>
                            <li><a href="<?php echo $value['emailLinkCoded']; ?>" class="noanimation"><?php echo $value['emailCoded']; ?></a></li>
                            <li><a href="tel:<?php echo $value['phoneLink']; ?>" class="noanimation"><?php echo $value['phone']; ?></a></li>
                            <li><a target="_blank" href="<?php echo $value['yaMapLink']; ?>" class="noanimation"><?php echo $value['index']; ?> <?php echo $value['street']; ?></a></li>         
                        </ul>
                    </div>
                </div>
            <?php 
            }    
        }    
        ?>  

        </div>
    </div>
    <br/>
    <div class="inside mod_dark">
        <div class="mod_inside">        
        
            <ul class="navLinks">
                <li><a href="<?php echo SITE_URL; ?>/upsale/main-footer/" class="noanimation"><span class="red">[ Лендинг ]</span></a></li>
                <li><a href="<?php echo SITE_URL; ?>" class="noanimation"><span class="red">[ Главная ]</span></a></li>
                <li><a href="<?php echo SITE_URL; ?>/work/" class="noanimation"><span class="red">[ Работы ]</span></a></li>
                <li><a href="<?php echo SITE_URL; ?>/templates/info/" class="noanimation"><span class="red">[ Шаблоны ]</span></a></li>
                <li><a href="<?php echo SITE_URL; ?>/contacts/" class="noanimation"><span class="red">[ Контакты ]</span></a></li>
                <li><a href="<?php echo SITE_URL; ?>/info/chavo/" class="noanimation"><span class="red">[ ЧаВо ]</span></a></li>
                <li><a href="<?php echo SITE_URL; ?>/info/docs/" class="noanimation"><span class="red">[ Доки ]</span></a></li>
            </ul>

        </div>
    </div>
</footer>