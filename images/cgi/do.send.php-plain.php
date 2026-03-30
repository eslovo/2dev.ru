<?php
/**
 *  DEBUG
 */
//error_reporting(E_ALL); ini_set('display_errors', 1); die(__FILE__);


// the message
$msg = "First line of text\nSecond line of text";
/*$msg = '(PLAIN)Заказ от '.date("d.m.Y", time()).' #'.$tok.'\n';
$msg .= 'Данные клиента\n';
$msg .= '\n';
$msg .= 'ИМЯ: '.$clientName.'\n';
$msg .= 'Телефон: '.$clientPhone.'\n';
$msg .= 'Email: '.$clientEmail.'\n';
$msg .= '\n';

$msg .= 'Заказ\n';
$msg .= '\n';
$msg .= 'Дизайн: '.$siteDiz.'\n';
$msg .= 'Уровень: '.$siteType.'\n';
$msg .= 'Коментарий: '.$clientComent.'\n';*/

// use wordwrap() if lines are longer than 70 characters
$msg = wordwrap($msg,70);

//$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/plain; charset=UTF-8' . "\n";
//$headers .= 'Content-type: text/html; charset=koi8-r' . "\r\n";
//$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
// Create email headers
$headers .= 'From: site@2dev.ru'."\n".
    'Reply-To: '.$clientEmail."\n" .
    'X-Mailer: PHP/' . phpversion();
//send the message, check for errors
if (!mail($myEmail, $mySubj, $msg, $headers)) {
    $result ='error';
} else {
    $result = 'success';
}

//echo $result; die(__FUNCTION__);