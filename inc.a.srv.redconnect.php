<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 8:15 PM
 */

if($ZONE !='dev'){
?>
<style type="text/css">
    .rh-snippet {display: none !important;}
    .rh-inner {display: none !important;}
    .rh-inner img{display: none !important;}
    .rh-badge {display: none !important;}
    #rh-badgeImage {display: none !important;}
    img.rh-reset {display: none !important;}
    #rc-copyright {display: none !important;}

    #side_left {display: none !important;}
</style>
<!-- RedConnect -->
<script id="rhlpscrtg" type="text/javascript" charset="utf-8" async="async"
src="https://web.redhelper.ru/service/main.js?c=eslovo"></script>
<div style="display: none"><a class="rc-copyright" 
href="http://redconnect.ru">Сервис звонка с сайта RedConnect</a></div>
<!--/RedConnect -->

<?php }