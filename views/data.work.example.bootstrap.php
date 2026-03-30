<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 04-Dec-16 7:17 AM
 */

 //echo $unit.':: bootstrap :: '.$op; die;
 
$unit =$route[2];

$unitData =$workData[$unit];
$unitPhoto =$workPhotos[$unit];
$unitText =$workText[$unit];
$unitDomain =$workDomain[$unit];

/**
 *  Get HumanReadable Domain Name
 */

$unitDomainHuman =str_replace('https://', '', $unitDomain);
$unitDomainHuman =str_replace('http://', '', $unitDomain);
$unitDomainHuman =mb_strtoupper($unitDomainHuman);
//print_r($unitData); die;

$photoUrl =SITE_URL.'/images/work/'.$unit.'/1200/'.$unitPhoto[1];
//$photoUrl =SITE_URL.'/images/work/'.$unit.'/noiz-orig-1.jpg';
?>
<style type="text/css">
  .work-frame img.media-object{max-width:100%;}
</style>
<div class="modal-header">
  <button type="button" class="close" onclick="parent.$.fancybox.close();">&times;</button>
   <h2 class="modal-title"><a target="_blank" href="<?php echo $unitDomain; ?>"><?php echo $unitDomainHuman; ?></a></h2>
</div>
<div class="modal-body">

<div class="container work-frame">
  
  <div class="clearfix">&nbsp;</div>

  <div class="col-lg-12">
    <p class="lead text-center"><?php echo $unitText; ?></p>
  </div>
  <?php
    foreach($unitPhoto as $key=>$photo){
      if($key!=0){
      $photoUrl =SITE_URL.'/images/work/'.$unit.'/1200/'.$photo;
      ?>
      <div class="col-lg-12">
      <div class="media">
        <figure class="image_container">
                <img class="media-object" src="<?php echo $photoUrl; ?>" alt="">
        </figure>
      </div>
      </div>
      <div class="clearfix">&nbsp;</div>
      <div class="clearfix">&nbsp;</div>
      <?php
      }
    }
  ?>  
</div>
</div>
<div class="clearfix">&nbsp;</div>
<div class="modal-footer">
<button name="button2id" class="btn btn-danger pull-right" id="close-button" type="button" onclick="parent.$.fancybox.close();">Закрыть</button>
</div>
<div class="clearfix">&nbsp;</div>