<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );
?>

  <meta charset="UTF-8">
  <title><?php if($ZONE =='dev'){ echo '(DEV) ';}; ?>Веб-Дизайн Студия 2DEV.RU</title>

  <?php include_once dirname(dirname(__FILE__)).'/assets/bootstrap.head.css.php'; ?>

  <link rel="stylesheet" href="<?php echo SITE_URL; ?>/upsale/css/fonts.css">
  <link rel="stylesheet" href="<?php echo SITE_URL; ?>/upsale/css/style.css">

  <?php include_once dirname(dirname(__FILE__)).'/assets/bootstrap.head.js.php'; ?> 

  <meta name="viewport" content="width=device-width, initial-scale=1">