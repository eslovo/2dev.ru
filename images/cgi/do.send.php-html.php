<?php
/**
 *  DEBUG
 */
//error_reporting(E_ALL); ini_set('display_errors', 1); die(__FILE__);

//$headers .= 'Bcc: info@pozitiv-art.ru' . "\r\n";

// Create email headers
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
//$headers .= 'Content-type: text/html; charset=koi8-r' . "\r\n";
//$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: Форма 2DEV.RU<order@2dev.ru>'."\r\n".
    'Reply-To: '.$clientEmail."\r\n" .
    'X-Mailer: PHP/' . phpversion();

// Sending email
if(mail($myEmail, $mySubj, $msg, $headers)){
    $result = 'success';
} else{
    $result ='error';
}

//echo $result; die(__FUNCTION__);