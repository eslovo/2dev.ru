<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );

?>

<?php include_once dirname(dirname(__FILE__)).'/assets/bootstrap.bottom.js.php'; ?> 

<script src="<?php echo SITE_URL; ?>/upsale/js/myscript.js"></script>

<script type="text/javascript"> 
    $(document).ready(function() { 
      $("#orderFormFrame").fancybox(); 
      $(".project_list_item").fancybox(); 
    }); 
  </script>


<style type="text/css">
	.go-top {
  bottom: 1em;
  display: none;
  position: fixed;
  left: 1em;
}
</style>
<a href="#" class="go-top"><img src="<?php echo SITE_URL; ?>/upsale/img/icons/top-60.png" /></a>
<script>$(document).ready(function(){$(window).scroll(function(){if($(this).scrollTop()>200){$(".go-top").fadeIn(200)}else{$(".go-top").fadeOut(200)}});$(".go-top").click(function(a){a.preventDefault();$("html, body").animate({scrollTop:0},300)})});</script>

<?php include_once dirname(__FILE__).'/../inc.a.srv.redconnect.php'; ?>
  
</body>
</html>
