<?php 

/**
 *  Since /upsale/ directory and index.php exists and Nnginx setup to serve index.php
 *  Let's do redirect so that url: site.dev/upsale/ does not get resolved to site.dev/upsale/index.php but redirects to site.dev/upsale/default/
 *
 *  site.dev/uslale/default/ does not physically exist, so Nginx will serve site.dev/index.php - and that is what we need
 */
if(!isset($route)) {

	require_once dirname(__FILE__).'/../app.config.php';
	//echo 'Location: '.SITE_URL.SLASH.'upsale'.SLASH.'default'.SLASH; die;
	header("HTTP/1.1 301 Moved Permanently"); 	
	header('Location: '.SITE_URL.SLASH.'upsale'.SLASH.'default'.SLASH);

}



$upsaleData = array(
	'default' => array(
		'pageTitle' => 'Default Title',
		'pageH1' => 'Default H1', 
		),
	'example-url-tale' => array(
		'pageTitle' => 'Example Title',
		'pageH1' => 'Example H1', 
		),
	);

$pageUrlTale =$route[1];

if(!isset($upsaleData[$pageUrlTale])) $pageUrlTale ='default';

$pageUpsale =$upsaleData[$pageUrlTale];

//print_r($pageUpsale);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
<?php include_once 'page.header.php'; ?>
<?php include_once dirname(__FILE__).'/../inc.a.srv.ya.metrica.php'; ?>
</head>
<body>
<header>
<?php include_once 'page.body.top.php'; ?>
</header>
<div class="main">
<?php include_once 'page.body.banner.php'; ?>
<?php include_once 'page.body.mission.php'; ?>
<?php include_once 'page.body.prices.php'; ?>
<?php include_once 'page.body.work.php'; ?>
<?php include_once 'page.body.contact.php'; ?>
</div><!-- main -->
<footer>
<?php include_once 'page.body.footer.php'; ?>
</footer>
<?php include_once 'page.footer.php'; ?>