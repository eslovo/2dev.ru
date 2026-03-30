<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );

//echo $_POST['token']; echo ' -> '; echo $_SESSION['token']; die;

if (!empty($_POST['token'])) {
    if (hash_equals($_SESSION['token'], $_POST['token'])) {
         //die('token GOOD');
    } else {
        die('NO GOOD TOK');
    }
} else {
	die('NO Token at ALL');
}


/**
 * Get Post Data
 * @clientName [string]
 * @clientPhone [phone number]
 * @clientEmail [email]
 * @clientComent [multy string]
 * @siteDiz [string]
 * @siteType [string]
 */



/**
 *  Input Data Processing
 *  1. Sanitizing 
 *  2. Validation
 *
 *  @url http://www.regexr.com/
 *  @url https://habrahabr.ru/post/123845/
 *  @url http://php.net/manual/ru/function.filter-input.php
 *  @url http://php.net/manual/en/filter.filters.validate.php
 *  @url http://php.net/manual/en/filter.filters.sanitize.php
 *  @url https://www.phpro.org/tutorials/Filtering-Data-with-PHP.html
 * 
 */


/**
 * Trim the $_POST data before any spaces get encoded to "%20"
 * 
 */

function trim_value(&$value){
	// this removes whitespace and related characters from the beginning and end of the string
    $value = trim($value);    
}
// the data in $_POST is trimmed
array_filter($_POST, 'trim_value'); 



/**
 *  Sanitize filters (Нормализация данных)
 *  1. Assigns data from Post to variables
 *  2. If no data recieved writes message to Error Array
 *  3. If any Error written -> 
 *  	3.1 shape HTML list with error messages
 *  	3.2 encode for URL
 *  	3.3 redirect back to form with encoded html-list of errors
 */

$ErrInputMSG = array();

//$clientEmail = ($clientEmail = filter_input(INPUT_POST, 'clientEmail', FILTER_SANITIZE_EMAIL)) ? $clientEmail : 'error';
if (!($clientName = filter_input(INPUT_POST, 'clientName', FILTER_SANITIZE_STRING))) {
    $clientName = ''; $ErrInputMSG['clientName'] = 'Вы не указали ИМЯ';
}
if (!($clientPhone = filter_input(INPUT_POST, 'clientPhone', FILTER_SANITIZE_STRING))) {
    $clientPhone = ''; $ErrInputMSG['clientPhone'] = 'Вы не указали Телефон';
}

if (!($clientCity = filter_input(INPUT_POST, 'clientCity', FILTER_SANITIZE_STRING))) {
    $clientCity = ''; $ErrInputMSG['clientCity'] = 'Вы не указали Город';
}

if(!empty($ErrInputMSG)){
	$errHtml  ='<ul>';
	foreach ($ErrInputMSG as $key => $value) {
		$errHtml  .='<li>'.$value.'</li>';
	}
	$errHtml  .='</ul>';
	$errHtml =base64_encode($errHtml);
	header('Location: '.SITE_URL.'/form/call/display/'.$errHtml);
	die();
}


/**
 *  Validate filters (Валидация)
 */
if(!preg_match("/^[а-яА-ЯёЁa-zA-Z\.\'\-\040]+$/", $clientName)){ //John Сидоров В.А.
	$ErrInputMSG['clientName'] = 'Повидимому вы ошиблись в написании ФИО';
}
/*if(!preg_match("/^((8|\+7)[\- ]?)?(\(?\d{3}\)?[\- ]?)?[\d\- ]{7,10}$/", $clientPhone)){ //https://habrahabr.ru/post/110731/
	$ErrInputMSG['clientPhone'] = '2Непонятный телефон, наберите еще разок';
}*/
if($clientCity !='St.Peterburg' && $clientCity !='Moskva' && $clientCity !='Other'){
	$ErrInputMSG['clientCity'] = $clientCity.' - Такого города в опциях нет';
}

if(!empty($ErrInputMSG)){
	$errHtml  ='<ul>';
	foreach ($ErrInputMSG as $key => $value) {
		$errHtml  .='<li>'.$value.'</li>';
	}
	$errHtml  .='</ul>';
	$errHtml =base64_encode($errHtml);
	header('Location: '.SITE_URL.'/form/call/display/'.$errHtml);
	die();
}



/*echo 'clientName: '.$clientName.'<br/>';
echo 'clientPhone: '.$clientPhone.'<br/>';
echo 'clientEmail: '.$clientEmail.'<br/>';
echo 'clientComent: '.$clientComent.'<br/>';
echo 'siteDiz: '.$siteDiz.'<br/>';
echo 'siteType: '.$siteType.'<br/>';
die;*/




/**
 *  Prepare Data for PHP Mailer
 */
$tok ='2DEV-000705';
$msg ='<h3>Перезвоните на '.$clientPhone.' ('.$clientName.') от '.date("d.m.Y", time()).' #'.$tok.'</h3>';
$msg.='<h4>Данные клиента</h4>';
$msg.='
<table>
	<tr>
		<td>ИМЯ: </td>
		<td>'.$clientName.'</td>
	</tr>
	<tr>
		<td>Телефон: </td>
		<td>'.$clientPhone.'</td>
	</tr>	
	<tr>
		<td>Город: </td>
		<td>'.$clientCity.'</td>
	</tr>	
</table>';

$myEmail ='info@2dev.ru';
$myReply ='info@2dev.ru';
$myName ='Веб-Студия 2DEV.RU';
$mySubj ='Перезвоните на '.$clientPhone.' ('.$clientName.')';


$emailData['adr-from'] ='CallBackForm@2dev.ru';
$emailData['adr-fromName'] =$clientName;
$emailData['adr-to'] =$myEmail;
$emailData['adr-toName'] =$myName;
$emailData['adr-reply'] =$myReply;
$emailData['msg-subject'] =$mySubj;
$emailData['msg-bodyHTML'] =$msg;
$emailData['msg-bodyPlain'] =$msg;
//$emailData['msg-files'] =$formFiles;

/**
 *  PHP Mailer
 */

include_once dirname(__FILE__).'/cgi/php-mailer/do.send.php';

?>
<div class="modal-header">
        <button type="button" class="close btn btn-danger" onclick="parent.$.fancybox.close();">&times;</button>
         <h2 class="modal-title">Заявка на звонок</h2>
      </div>
      <div class="modal-body">
<?php

if($result =='success'){
	//echo "true";
	?>
	<div class="container">
		<div class="clearfix">&nbsp;</div>
		<div class="clearfix">&nbsp;</div>
		<div class="alert alert-success text-center" role="alert">
			<p class=""><strong>ОТПРАВЛЕНО!</strong> Мы перезвоним Вами в самое ближайшее время.</p>
		</div>

		<div class="clearfix">&nbsp;</div>

		<div class="row">
			<p class="lead text-center">Тем временем Вы можете ознакомиться с тем как именно мы работаем. <br/>Ведь создание сайта это процесс предполагающий тесное взаимодействие с Заказчиком.</p>
		</div>

		<div class="clearfix">&nbsp;</div>

		<div class="row readMore">
		
			<div class="col-md-6 col-sm-12">
				<h3>Частые Вопросы</h3>
				<p>мы собрали самые популярные вопросы наших клиентов</p>
				<a href="#" onclick="parent.$.fancybox.close();parent.location='<?php echo SITE_URL; ?>/info/chavo/'">
					<img src="<?php echo SITE_URL; ?>/images/question-marks-web.png" alt="" />
				</a>	
				<div class="clearfix">&nbsp;</div>
			</div>

			<div class="col-md-6 col-sm-12">
				<h3>Документы</h3>
				<p>все необходимое для работы с нами</p>
				<a href="#" onclick="parent.$.fancybox.close();parent.location='<?php echo SITE_URL; ?>/info/docs/'">
					<img src="<?php echo SITE_URL; ?>/images/folders-web.png" alt="" />
				</a>	
				<div class="clearfix">&nbsp;</div>
			</div>

		</div>

	</div>

	<?php
} else {
	?>
	<div class="container">

		<div class="clearfix">&nbsp;</div>
		<div class="clearfix">&nbsp;</div>

		<div class="alert alert-danger text-center" role="alert">
			<p class=""><strong>ОШИБКА: </strong> данные не были отправлены. <a href="<?php echo SITE_URL; ?>/form/order/display/">Пожалуйста попробуйте еще разок</a>.</p>
		</div>
		
		<div class="clearfix">&nbsp;</div>
		<div class="clearfix">&nbsp;</div>
		<div class="clearfix">&nbsp;</div>
		<div class="clearfix">&nbsp;</div>
		<div class="clearfix">&nbsp;</div>

	</div>
	<?php
}

?>
<div class="clearfix">&nbsp;</div>
<div class="modal-footer">
<button name="button2id" class="btn btn-danger pull-right" id="close-button" type="button" onclick="parent.$.fancybox.close();">Закрыть</button>
</div>
<div class="clearfix">&nbsp;</div>