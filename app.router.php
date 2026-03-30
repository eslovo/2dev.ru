<?php

/** Site Url Map (seo-spider and notepad++)

+---2dev.ru
|	+---a --- phone numbers
|	+---sdelat-sait
|	+---design
|	+---seo
|	+---contacts
|	+---upsale
|	+---form
|	+---form
|	|	+---order
|	|	|	+---display
|	|	+---call
|	|	|	+---display
|	+---info
|	|	+---chavo
|	|	+---docs
|	+---templates
|	|	+---info
|	|	+---magazin-msg
|	|	+---landing
|	|	+---adaptive
|	+---blog
|	+---work
|	|	+---info
|	|	+---example
|	|	|	+---01XOX
|	|	|	+---01XOX
|	|	|	+---01XOX
|	+---tpl
|		+--01XOX
|		+--01XOX
|		+--01XOX

 */

$URL =$_SERVER['REQUEST_URI'].'/';
$URI = explode('/', $URL);

$route =array();
foreach($URI as $key=>$val){
	if(!empty($val)){ $route[]=$val; }
}
//print_r($route); die;
//
$layout ='page-frame.php';

if(empty($route)){
	$op ='index';
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.php';
	$routeFile =dirname(__FILE__) .'/page-frame.php';

} else {




$maxRoute = max(array_keys($route));


//echo '$URI: '.print_r($route).' '; echo '$route: '.$route[0].' '; echo '$maxRoute: '.$maxRoute.' '; die;

//if($URI[$maxURI]='') $maxURI =$maxURI-1; // trailing slash fix

/**
 *  Static Resourses
 */

$staticExt =array('.txt', '.ico', '.css', '.js', '.gif', '.jpg', '.jpeg', '.png', '.woff', '.woff2', '.ttf', '.svg', '.eot');

foreach($staticExt as $st){
    //echo $URI[$maxURI]. ' = '.$st.'<br/>';
    if (stripos($route[$maxRoute], $st) !== false) { //die('statice found: '.$st);
        if($st =='.txt'){ header("Content-type: text/plain"); }
        if($st =='.css'){ header("Content-type: text/css"); }
        if($st =='.js'){ header('Content-Type: application/javascript'); }
        if($st =='.gif'){ header('Content-type:image/gif'); }
        if($st =='.jpg'){ header('Content-type:image/jpeg'); }
        if($st =='.jpeg'){ header('Content-type:image/jpeg'); }
        if($st =='.png'){ header('Content-type:image/png'); }
        if($st =='.svg'){ header('Content-type:image/svg+xml'); }
        if($st =='.woff'){ header('Content-type:application/font-woff'); }
        if($st =='.woff2'){ header('Content-type:application/font-woff2'); }
        if($st =='.ttf'){ header('Content-type:application/x-font-ttf'); }
        if($st =='.eot'){ header('Content-type:application/vnd.ms-fontobject'); }
        //echo file_get_contents($DIRS[$SRV].$_SERVER['REQUEST_URI']); // echo '<br/>';echo '<br/>';
        echo readfile($_SERVER['REQUEST_URI']); // echo '<br/>';echo '<br/>';
        die();
    } else{
        //die('not static');
    }
}

/**
 *  Routing goes here
 */

$op =$route[0];

if($route[0] =='sitemap.xml') $routeFile =dirname(__FILE__) .'/sitemap.php';

if($route[0] =='' || $route[0] =='index' || $route[0] =='index.html' || $route[0] =='index.php') {
	$op ='index';
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.php';
	$routeFile =dirname(__FILE__) .'/page-frame.php';
}

/*if($route[0] =='a') {
    //die('HELLO');
	$op ='a';
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.a.php';
	$routeFile =dirname(__FILE__) .'/page-a.php';
	require_once 'page-a.php';
	die;
}*/

if($route[0] =='blog') {
	$op ='blog';
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.php';
	$routeFile =dirname(__FILE__) .'/page-frame.php';
}

if($route[0] =='contacts') {
	$op ='contacts';
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.php';
	$routeFile =dirname(__FILE__) .'/page-frame.php';
}

if($route[0] =='info') {
	
    if($route[1] ==''){ 
    	header("HTTP/1.1 301 Moved Permanently");
    	header('Location: '.SITE_URL.SLASH.$route[0].SLASH.'chavo'.SLASH); 
    	die;

    } else {
		if($route[1] =='chavo') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='docs') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='kak-my-delaem-saity') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='chto-takoe-tz') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}

    }
}



/**
 *  Каталог /upsale/ - LANDINGS
 */    
//print_r($route); die;
if($route[0] =='upsale') {

    if($route[1] ==''){ 
    	
		header("HTTP/1.1 301 Moved Permanently"); 	//Array ( [0] => upsale [1] => sdf [2] => default
	    header('Location: '.SITE_URL.SLASH.$route[0].SLASH.'default'.SLASH); 
	    die;

    } else {							
			
			require dirname(__FILE__).SLASH.'upsale'.SLASH.'index.php';
			die;
	    
    }
}



/**
 *  Каталог /upsale/ - LANDINGS
 */    

if($route[0] =='form') {
     if($route[1] ==''){ 
		header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); 
		$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.404.php';

    } else {
		if($route[1] =='order') {

			if($route[2] =='display' || $route[2] =='process') {
					$layout ='page-bootstrap.php';
					$script = dirname(__FILE__).SLASH.$route[0].'.'.$route[1].'.'.$route[2].'.php';

			} else {
				header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); 
				$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.404.php';
			}

		} elseif ($route[1] =='call') {

			if($route[2] =='display' || $route[2] =='process') {
					$layout ='page-bootstrap.php';
					$script = dirname(__FILE__).SLASH.$route[0].'.'.$route[1].'.'.$route[2].'.php';

			} else {
				header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); 
				$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.404.php';
			}

		} else {
			header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); 
			$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.404.php';
		}
		

    }
}
	/*echo $routeFile;
	echo $script;
	die('hi2');*/
/**
 *  Каталог /info/ завершенных работ и примеры /example/
 */
if($route[0] =='work') {
	//$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.php';

	if($route[1] ==''){ 
    	header("HTTP/1.1 301 Moved Permanently");
    	header('Location: '.SITE_URL.SLASH.$route[0].SLASH.'info'.SLASH); 
    	die; 

    } else {

		if($route[1] =='info') { 
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='example') {	
			if($route[2] ==''){ 
				header("HTTP/1.1 301 Moved Permanently");
				header('Location: '.SITE_URL.'/'.$route[0].'/info/'); 
				die; 

			} else {

				if(isset($route[3])){		
					$layout ='page-bootstrap.php';
					$unit =$route[2];
					$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.bootstrap.php';
				}else{
					$unit =$route[2];
					$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';					
				}

			}
			
		}		
    }
}


/**
 *  Примеры завершенных работ
 */


if($route[0] =='order') {
	if($route[1] ==''){ 
    	header("HTTP/1.1 301 Moved Permanently");
    	header('Location: '.SITE_URL.SLASH.$route[0].SLASH.'info'.SLASH); 
    	die; 

    } else {

		if($route[1] =='info') { 
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='form') {	
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
			$layout ='page-popup.php';
		}	
		if($route[1] =='howto') {	
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='todo') {	
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}		
    }
}



if($route[0] =='seo') {
	$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.php';
}

if($route[0] =='sdelat-sait') {
	$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.php';
}

if($route[0] =='design') {
	$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.php';
}

if($route[0] =='blog') {

}

/**
 *  Каталоги шаблонов: лендинги, адаптивные, магазин 
 */
if($route[0] =='templates') {

    if($route[1] ==''){ 
    	header("HTTP/1.1 301 Moved Permanently");
    	header('Location: '.SITE_URL.'/'.$route[0].'/info/'); 
    	die; 

    } else {

		if($route[1] =='info') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='landing') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
		if($route[1] =='adaptive') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}

		if($route[1] =='magazin-msg') {	
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
			$layout ='page-popup.php';
		}	
		if($route[1] =='magazin') {
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$route[0].'.'.$route[1].'.php';
		}
    }
}
/**
 *  Примеры шаблоны: лендинги, адаптивные, магазин
 */
if($route[0] =='tpl') {
	if($route[1] ==''){ 
    	header("HTTP/1.1 301 Moved Permanently");
    	header('Location: '.SITE_URL.'/templates/info/'); 
    	die; 

    } else {
    	// http://2dev.dev/tpl/landing/ADA01SXX0/03_omg/
    	// Array ( [0] => tpl [1] => landing [2] => ADA01SXX0 [3] => 03_omg ) 
    	// print_r($route); die('example tpl');
    	
		$type =$route[1];
		$dir =$route[2];
		$unit =$route[3];
    	
		$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.tpl.example.php';
	}
}

//echo $script; die;


if(empty($script)) {
	header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); 
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.404.php';
}

if(!file_exists($script)){
	$op ='404';
	$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.php';
	header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); //include("404.php"); //die;
}

$routeFile =dirname(__FILE__) .SLASH.$layout;

}
/*die('app.router.php');


if($URI[$maxURI] =='sitemap.xml'){

	$routeFile =dirname(__FILE__) .'/sitemap.php';

} else {


die();

	if($URI[$maxURI] =='' || $URI[$maxURI] =='index' || $URI[$maxURI] =='index.html' || $URI[$maxURI] =='index.php'){
		$op ='index';
		$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.php';
	    $routeFile =dirname(__FILE__) .'/page-frame.php';
	}else {
		$op =$URI[$maxURI];
		$op =str_replace('.html', '', $op);


		echo $op; die;

		if($op =='templates'){
			$type =$URI[$maxURI]; //echo $type; die;
			if(empty($type))$type='info';
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.'.$type.'.php';
		}

		if($op =='info'){
			$type =$URI[$maxURI]; //echo $type; die;
			if(empty($type))$type='uno';
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.'.$type.'.php'; //echo $script; die;
		}

		if($op =='tpl'){ echo $op; die;
			$type =$URI[$maxURI]; //echo $type; die;
			if(empty($type))$type='uno';
			$script = dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.'.$type.'.php'; //echo $script; die;
		}


		if(empty($script)) $script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.php';


			if(!file_exists($script)){
				$op ='404';
				$script =dirname(__FILE__).SLASH.'views'.SLASH.'data.'.$op.'.php';
				header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found", true, 404); //include("404.php"); //die;
			}

			$routeFile =dirname(__FILE__) .'/page-frame.php';

		}
	}*/