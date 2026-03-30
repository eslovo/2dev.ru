<?php
/**
 *  1. Defines Dev of Product environment
 *  2. Dtores constants and vars
 */
//$transport = parse_ini_file(CORE_Gmail); print_r($transport); die;

$DOMAIN =$_SERVER['SERVER_NAME']; 
$ZONE= explode('.', $DOMAIN);
$max = max(array_keys($ZONE));
$ZONE =$ZONE[$max];

$nowMoscowTime =time()+(60*60*3);

if($ZONE =='dev'){
	error_reporting(E_ALL); ini_set('display_errors', 1);
	
}else{
	error_reporting(NULL); ini_set('display_errors', 0);
}

//echo 'domain: '.$DOMAIN; echo '<br/><br/>'; echo 'zone: '.$ZONE; die;

// General settings
if(!defined('SLASH')){ define('SLASH', '/'); }
if(!defined('SITE_URL')){ define('SITE_URL', 'http://'.$DOMAIN); }
if(!defined('SITE_NAME')){ define('SITE_NAME', '2DEV.RU');}

// Email
// @URL: https://mothereff.in/html-entities
if(!defined('PHONE')){ define('PHONE', '+78129817135');}
if(!defined('PHONE2')){ define('PHONE2', '8 (812) 981-71-35');}
if(!defined('PHONE_ENCODED')){ define('PHONE_ENCODED', '&#x2B;&#x37;&#x38;&#x31;&#x32;&#x39;&#x38;&#x31;&#x37;&#x31;&#x33;&#x35;');}
if(!defined('PHONE2_ENCODED')){ define('PHONE2_ENCODED', '&#x38;&#x20;&#x28;&#x38;&#x31;&#x32;&#x29;&#x20;&#x39;&#x38;&#x31;&#x2D;&#x37;&#x31;&#x2D;&#x33;&#x35;');}
if(!defined('EMAIL')){ define('EMAIL', 'info@2dev.ru');}
if(!defined('EMAIL_ENCODED')){ define('EMAIL_ENCODED', '&#x69;&#x6E;&#x66;&#x6F;&#x40;&#x32;&#x64;&#x65;&#x76;&#x2E;&#x72;&#x75;');}
if(!defined('MAILTO')){ define('MAILTO', '&#x6D;&#x61;&#x69;&#x6C;&#x74;&#x6F;&#x3A;');}


//ORDER OPTIONS

$orderOptions =[];
$orderOptions['diz'][] =['val'=>'diz-unknown', 'ru'=>'Пока не определились'];
$orderOptions['diz'][] =['val'=>'diz-tpl-free', 'ru'=>'Бесплатный шаблон'];
$orderOptions['diz'][] =['val'=>'diz-tpl-premium', 'ru'=>'Премиальный шаблон (от 2000 до 5000 ₽)'];
$orderOptions['diz'][] =['val'=>'diz-custom-art', 'ru'=>'Индивидуальный дизайн (от 20000 ₽)'];

$orderOptions['dev'][] =['val'=>'site-unknown', 'ru'=>'Еще не знаем'];
$orderOptions['dev'][] =['val'=>'site-2900', 'ru'=>'Одностраничный Лендинг (от 2900 ₽)'];
$orderOptions['dev'][] =['val'=>'site-9900', 'ru'=>'Адаптивный многостраничный Сайт/Лендинг (от 9900 ₽)'];
$orderOptions['dev'][] =['val'=>'site-14900', 'ru'=>'Интернет-Магазин (от 14900 ₽)'];



//echo $mode; die;
$dateNow =date("d.m.Y", time());
$dateNowISO =date("Y-m-d", time());
$dateSeven =date("d.m.Y",mktime (0,0,0,date("m"), date("d")+7, date("Y")));
$dateYear =date("d.m.Y",mktime (0,0,0,date("m"), date("d"), date("Y")+1));



$LANG ='en';
$LANG ='ru';
