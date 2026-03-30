<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 8:15 PM
 */


$pageImgs = array(
    'cat',
    'ape',
    'emu',
    'horse',
    'lioness',
    'lion2',
    'lion',
    'hyena',
    'owl',
    'owl-fly',
    'tiger',
    'tiger2',
    'bear',
    'eagle',
    'wolf',
    'tiger-white',
    'lioness2',
    'wolf-white',
    'zebra',
    'dog-dalmatians',
    'elephant'
     );

$maxIndex = max(array_keys($pageImgs));
$imgRnd =rand ( 0, $maxIndex );
$imgRndUse =$pageImgs[$imgRnd];

if(!isset($imgRndUse) || empty($imgRndUse)){
    $imgRndUse ='ape';
}

?>
<figure class="image_container">
     <!-- <img src="files/uploads/common/keyvisuals/skull/skull_test.png" width="1500" height="1350" alt=""> -->
     <!-- <img class="rsImg" style="max-width: 200px;" src="<?php echo SITE_URL; ?>/images/skull_test_200x150.png" width="200" height="150" alt=""> -->
     <a class="noanimation" href="<?php echo SITE_URL; ?>/images/page-img/originals/compressed/<?php echo $imgRndUse; ?>.jpg">
        <img id="single_image" class="rsImg" src="<?php echo SITE_URL; ?>/images/page-img/200x150/<?php echo $imgRndUse; ?>.png" width="200" height="150" alt="">
     </a>
 </figure>
<br/>
 <script type="text/javascript">
    $(document).ready(function() {  
        $("a#single_image").fancybox({
            'transitionIn'  :   'elastic',
            'transitionOut' :   'elastic',
            'speedIn'       :   600, 
            'speedOut'      :   200, 
            'overlayShow'   :   false
        });
        
    });
 </script>