<?php
//require_once $_SERVER["DOCUMENT_ROOT"].'/../config/config.php';


$DEBUG =true;

if (empty($Params['adr-to']) ) $Params['adr-to']='info@2dev.ru';
if (empty($Params['adr-toName']) ) $Params['adr-toName']='Студия 2DEV.RU';
if (empty($Params['msg-subject']) ) $Params['msg-subject']='Фото-заказ';


if (empty($_GET['tok'])) { $tok = ''; } else { $tok = strip_tags(trim($_GET['tok'])); }
if (empty($_GET['opt'])) { $opt = ''; } else { $opt = strip_tags(trim($_GET['opt'])); }

/**
 *  Get and Filter FormData
 */

require_once 'filter.class.php'; $filter =new FILTER();

if (empty($_POST['name']))   { $ERR_InputData['name']='Вы не указали ИМЯ';}     else { $name = $filter->sanitizeString('name', 'POST'); }
if (empty($_POST['phone']))   { $ERR_InputData['phone']='Вы не указали Номер Телефона';} else { $phone = $filter->sanitizeString('phone', 'POST'); }
if (empty($_POST['mess']))   { } else { $mess = $filter->sanitizeString('mess', 'POST'); }
//if (empty($_POST['_xCSRF']))  { $_xCSRF='';}     else { $_xCSRF = $filter->sanitizeString('_xCSRF', 'POST'); }
if (empty($_POST['email'])) {
    $email = '';
    $ERR_InputData['email']= $filter->get('emptyEmailMsg');
} else {
    $email = $filter->sanitizeEmail('email', 'POST');
    if (!$filter->validateEmail($email)) {
        $email = '';
        $ERR_InputData['email']= 'Ошибка в написании EMAIL';
    }
    //print_r($ERR_InputData);
    //echo $email; die;
}
$email =mb_strtolower($email, 'UTF-8');

//$ERR_InputData['name']='Вы не указали ИМЯ';z`
//$ERR_InputData['phone']='Вы не указали Номер Телефона';
//$ERR_InputData['email']= 'Ошибка в написании EMAIL';

//print_r($ERR_InputData);

if(!empty($ERR_InputData)){
	$num=0;
	$returnText ='ОШИБКИ В ЗАПОЛНЕНИИ ФОРМЫ'.PHP_EOL.PHP_EOL;
	foreach($ERR_InputData as $k=>$str){
		$num++;
		$returnText .=$num.') '.$str.PHP_EOL;
	}

	echo $returnText; die;
}



/**
 *  Get Files (only images)
 */
if (!empty($_FILES['files'])) {
	foreach($_FILES['files']['error'] as $key=>$val){
		if($val ==0){
			$mimeType =$_FILES['files']['type'][$key];
			if($mimeType =='application/tif' || $mimeType =='image/jpeg' || $mimeType =='image/gif' || $mimeType =='image/png'){
				$formFiles[]=array(
					'name'=>$_FILES['files']['name'][$key],
					'tmp_name'=>$_FILES['files']['tmp_name'][$key],
					'type'=>$_FILES['files']['type'][$key],
					'size'=>$_FILES['files']['size'][$key]
					);
			}
		}
	}
}


/**
 *  Prepare Data for PHP Mailer
 */

$msg ='<h3>Заказ от '.date("d.m.Y", time()).' #'.$tok.'</h3>';
$msg.='<h4>Данные клиента</h4>';
$msg.='
<table>
	<tr>
		<td>ИМЯ: </td>
		<td>'.$name.'</td>
	</tr>
	<tr>
		<td>Телефон: </td>
		<td>'.$phone.'</td>
	</tr>
	<tr>
		<td>Email: </td>
		<td>'.$email.'</td>
	</tr>
</table>';
$msg.='
<h4>Коментарий</h4>
<p>'.$mess.'</p>';


$emailData['adr-from'] =$email;
$emailData['adr-fromName'] =$name;
$emailData['adr-to'] =$Params['adr-to'];
$emailData['adr-toName'] =$Params['adr-toName'];
$emailData['adr-reply'] =$email;
$emailData['msg-subject'] =$Params['msg-subject'];
$emailData['msg-bodyHTML'] =$msg;
$emailData['msg-bodyPlain'] =$msg;
$emailData['msg-files'] =$formFiles;

/**
 *  PHP Mailer
 */

//include_once dirname(__FILE__).'/php-mailer/do.send.php';



if($result =='success'){
	//echo "true";
	echo "ОТПРАВЛЕНО!".PHP_EOL.PHP_EOL;
	echo "Мы ознакомимся с заказом и свяжемся с Вами чтобы".PHP_EOL.PHP_EOL."1. уточнить детали".PHP_EOL."2. стоимость работы".PHP_EOL."3. вариант оплаты".PHP_EOL;
} else {
	echo "ОШИБКА: данные не были отправлены.".PHP_EOL.PHP_EOL."Пожалуйста попробуйте еще разок.";
}

	if($DEBUG){
	/**
	 *  DEBUG
	 */
		$outHtml ='= DEBUG ='.PHP_EOL.PHP_EOL;
		$outHtml .='tok: '.$tok.PHP_EOL;
		$outHtml .='opt: '.$opt.PHP_EOL;
		$outHtml .='name: '.$name.PHP_EOL;
		$outHtml .='phone: '.$phone.PHP_EOL;
		$outHtml .='email: '.$email.PHP_EOL;


	} else {
	/**
	 *  PROCESS
	 */
		$outHtml ='=PROCESS=';

	}

//echo $outHtml;
//print_r($formFiles);
//print_r($_FILES);

?>

