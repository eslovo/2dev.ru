<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:01 PM
 */

?>
<!DOCTYPE html>
<html lang="ru">
<head>

    <meta charset="utf-8">
	<title><?php if($ZONE =='dev'){ echo '(DEV) ';}; echo $pagesData[$op]['title']; ?></title>

	    <?php include_once 'inc.a.meta.php'; ?>
	    <?php include_once 'inc.a.css.header.php'; ?>
	    <?php include_once 'inc.a.js.header.php'; ?>
        <?php include_once 'inc.a.srv.chatra.php'; ?>
        <?php include_once 'inc.a.srv.ya.metrica.php'; ?>

</head>

<!-- win chrome webkit ch54 projekte -->
<!-- win chrome webkit ch54 project -->
<!-- win chrome webkit ch54 agentur -->
<!-- win chrome webkit ch54 jobs -->

<body id="top" class="">

<div id="wrapper">


    <div id="container">
        <div id="main">
            <div class="inside">

				<?php include_once $script; ?>

            </div><!-- INSIDE -->
        </div>
    </div>


</div>


</body>
</html>

