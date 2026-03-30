<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );


//echo $_POST['token']; echo ' -> '; echo $_SESSION['token']; die;

if (!empty($_POST['token'])) {
    if (hash_equals($_COOKIE['PHPSESSID'], $_POST['token'])) {
        //echo $_COOKIE['PHPSESSID'] . ' ----- '.$_POST['token'].PHP_EOL.PHP_EOL;
        //die('token GOOD');
    } else {
        //echo $_COOKIE['PHPSESSID'] . ' ----- '.$_POST['token'].PHP_EOL.PHP_EOL;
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
$refPage = ($refPage = filter_input(INPUT_POST, 'refPage', FILTER_SANITIZE_URL)) ? $refPage : 'error';

if (!($clientName = filter_input(INPUT_POST, 'clientName', FILTER_SANITIZE_STRING))) {
    $clientName = ''; $ErrInputMSG['clientName'] = 'Вы не указали ИМЯ';
}
if (!($clientPhone = filter_input(INPUT_POST, 'clientPhone', FILTER_SANITIZE_STRING))) {
    $clientPhone = ''; $ErrInputMSG['clientPhone'] = 'Вы не указали Телефон';
}
if (!($clientEmail = filter_input(INPUT_POST, 'clientEmail', FILTER_SANITIZE_EMAIL))) {
    $clientEmail = ''; $ErrInputMSG['clientEmail'] = 'Вы не указали Email';
}
if (!($clientComent = filter_input(INPUT_POST, 'clientComent', FILTER_UNSAFE_RAW))) {
    $clientComent = ''; //$ErrInputMSG['clientComent'] = 'Нет комментария';
}
//$clientComent value so that the newlines are formatted, since this is our HTML <textarea> field and we want to maintain newlines
$clientComent =nl2br($clientComent);

if (!($siteDiz = filter_input(INPUT_POST, 'siteDiz', FILTER_SANITIZE_STRING))) {
    $siteDiz = ''; //$ErrInputMSG['siteDiz'] = 'Вы не указали вариант Дизайна';
}
if (!($siteType = filter_input(INPUT_POST, 'siteType', FILTER_SANITIZE_STRING))) {
    $siteType = ''; //$ErrInputMSG['siteType'] = 'Вы не указали вариант Тип Сайта';
}

if(!empty($ErrInputMSG)){
    $errHtml  ='<ul>';
    foreach ($ErrInputMSG as $key => $value) {
        $errHtml  .='<li>'.$value.'</li>';
    }
    $errHtml  .='</ul>';
    $errHtml =base64_encode($errHtml);

    /*
     *  DEBUG
     */

    //print_r($errHtml).PHP_EOL.PHP_EOL;
    //die('CHECK DATA');
    ?>
    <meta http-equiv="refresh" content="0;url=<?php echo SITE_URL.'/form/order/display/'.$errHtml; ?>" />
    <?php
    //header('Location: '.SITE_URL.'/form/order/display/'.$errHtml);
    die();
}


/**
 *  Validate filters (Валидация)
 */
if(!preg_match("/^[а-яА-ЯёЁa-zA-Z\.\'\-\040]+$/", $clientName)){ //John Сидоров В.А.
    //$ErrInputMSG['clientName'] = 'Повидимому вы ошиблись в написании ФИО';
}
/*if(!preg_match("/^((8|\+7)[\- ]?)?(\(?\d{3}\)?[\- ]?)?[\d\- ]{7,10}$/", $clientPhone)){ //https://habrahabr.ru/post/110731/
	$ErrInputMSG['clientPhone'] = 'Непонятный телефон, наберите еще разок';
}*/
if(filter_var($clientEmail, FILTER_VALIDATE_EMAIL) === FALSE){
    $ErrInputMSG['clientEmail'] = 'Не корректный формат Email';
}


if(!empty($ErrInputMSG)){
    $errHtml  ='<ul>';
    foreach ($ErrInputMSG as $key => $value) {
        $errHtml  .='<li>'.$value.'</li>';
    }
    $errHtml  .='</ul>';
    $errHtml =base64_encode($errHtml);
    ?>
    <meta http-equiv="refresh" content="0;url=<?php echo SITE_URL.'/form/order/display/'.$errHtml; ?>" />
    <?php
    //header('Location: '.SITE_URL.'/form/order/display/'.$errHtml);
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


// Encoding
$encoding ='UTF-8';
//$encoding ='koi8-r';
//$encoding ='iso-8859-1';

foreach ($orderOptions['diz'] as $k => $option){
    if($option['val'] ==$siteDiz){ $siteDiz =$option['ru']; break; }
}
foreach ($orderOptions['dev'] as $k => $option){
    if($option['val'] ==$siteType){ $siteType =$option['ru']; break; }
}



$msg = '<html><body>';
$msg.='<h3>Заказ от '.date("d.m.Y G:i", $nowMoscowTime).'</h3>';
$msg.='<a href="'.$refPage.'">'.$refPage.'</a>';
$msg.='<br/>';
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
		<td>Email: </td>
		<td>'.$clientEmail.'</td>
	</tr>
</table>';
$msg.='<h4>О Заказе</h4>';
$msg.='
<table>
	<tr>
		<td>Дизайн: </td>
		<td>'.$siteDiz.'</td>
	</tr>
	<tr>
		<td>Категория Сайта: </td>
		<td>'.$siteType.'</td>
	</tr>
</table>';
$msg.='
<h4>Коментарий</h4>
<p>'.$clientComent.'</p>';
$msg .= '</body></html>';


$myEmail ='netexe@yandex.ru';
//$myEmail ='info@2dev.ru';
//$myEmail ='eslovo@gmail.com';
//$myEmail ='woopsy@yandex.ru';
$myReply =$clientEmail;
$myName ='Веб-Студия 2DEV.RU ('.$encoding.')';
$mySubj ='Заявка на Разработку Сайта';


$emailData['adr-from'] =$clientEmail;
$emailData['adr-fromName'] =$clientName;
$emailData['adr-to'] =$myEmail;
$emailData['adr-toName'] =$myName;
$emailData['adr-reply'] =$myReply;
$emailData['msg-subject'] =$mySubj;
$emailData['msg-bodyHTML'] =$msg;
$emailData['msg-bodyPlain'] =$msg;
//$emailData['msg-files'] =$formFiles;



/**
 *  PHP HTML Mail
 */

/**
 *  PHP-FUNCTION: HTML eMail
 */
include_once dirname(__FILE__).'/cgi/do.send.php-html.php';

/**
 *  PHP-FUNCTION: Plain-Text Meail
 */
//include_once dirname(__FILE__).'/cgi/do.send.php-plain.php';



/**
 *  PHP SMTP Mailer
 */
//include_once dirname(__FILE__).'/cgi/php-mailer/do.send.php';

/**
 *  PHP SMTP Mailer 2020
 */
//include_once dirname(__FILE__).'/cgi/php-mailer-2020/do.send.gmail.php';
/**
 *  PHP HTML Mail
 */
//include_once dirname(__FILE__).'/cgi/form.sender.php';








?>
<div class="modal-header">
    <button type="button" class="close" onclick="parent.$.fancybox.close();">&times;</button>
    <h2 class="modal-title">Заказ отправлен</h2>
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
                <p class=""><strong>ОТПРАВЛЕНО!</strong> Мы ознакомимся с заказом и свяжемся с Вами в самое ближайшее время.</p>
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


    $DEBUG =false;

    if($DEBUG){
        /**
         *  DEBUG
         */
        print_r($emailData);


    } else {
        /**
         *  PROCESS
         */
        $outHtml ='=PROCESS=';

    }
    ?>
    <div class="clearfix">&nbsp;</div>
    <div class="modal-footer">
        <button name="button2id" class="btn btn-danger pull-right" id="close-button" type="button" onclick="parent.$.fancybox.close();">Закрыть</button>
    </div>
    <div class="clearfix">&nbsp;</div>