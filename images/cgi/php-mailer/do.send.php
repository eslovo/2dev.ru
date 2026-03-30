<?php
/**
 *  DEBUG
 */
//error_reporting(E_ALL); ini_set('display_errors', 1); die(__FILE__);

//echo dirname(__FILE__).'/phpmailer.jpg'; die;


$DebugData['adr-from'] ='info@2dev.ru';
$DebugData['adr-fromName'] ='2DEV Test';
$DebugData['adr-to'] ='netexe@ya.ru';
$DebugData['adr-toName'] ='Net Test';
$DebugData['adr-reply'] ='';
$DebugData['msg-subject'] ='Тестовое сообщение';
$DebugData['msg-bodyHTML'] ='<h1>Заголовок Тестового HTML Сообщения</h1><p>Это тестовое html сообщение и <a href="http://2dev.ru">ссылка на 2DEV.RU</a></p>';
$DebugData['msg-bodyPlain'] ='Простой текст сообщения (plain-text)';

//@T-O-D-O $emailData =$DebugData;

/**
 *  Data From Form-Sender
 */



/**
 *  EMAIL DATA
 */

if (isset($emailData['adr-from'])) { $email_from =$emailData['adr-from'];} else { $email_from=''; }
if (isset($emailData['adr-fromName'])) { $email_fromName =$emailData['adr-fromName'];} else { $email_fromName=''; }
if (isset($emailData['adr-to'])) { $email_to = $emailData['adr-to']; } else { die('Not sent. Recepient Email is Missing.'); }
if (isset($emailData['adr-toName'])) { $email_toName = $emailData['adr-toName']; } else { $email_toName=''; }
if (isset($emailData['adr-reply'])) { $reply_to = $emailData['adr-reply']; } else { $reply_to=''; };


if (isset($emailData['msg-subject'])) { $subject = $emailData['msg-subject']; } else { $subject=''; }

if      ( ! empty( $emailData['msg-bodyHTML'] ) ) { $emailBodyType = 'htmlBody'; }
elseif  ( ! empty( $emailData['msg-bodyPlain'] ) ) { $emailBodyType = 'plainBody'; }
else    { $emailBodyType = 'noBody'; }


/**
 *  SMTP GMAIL TRANSPORT
 */
//require_once $_SERVER["DOCUMENT_ROOT"].'/../config/config.php';
//$transport = parse_ini_file(CORE_Gmail); //print_r($transport); die;
//
$transport = parse_ini_file('config.gmail.ini'); //print_r($transport); die;
require_once dirname(__FILE__).'/PHPMailerAutoload.php';
/*require_once 'class.phpmailer.php';
require_once 'class.smtp.php';
require_once 'class.pop3.php';*/

//Create a new PHPMailer instance
$sender = new PHPMailer;
//Tell PHPMailer to use SMTP
$sender->isSMTP();
//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
$sender->SMTPDebug = $transport['mailTransportSMTPDebug'];
//Ask for HTML-friendly debug output
$sender->Debugoutput = 'html';
//Set the hostname of the mail server
$sender->Host = 'smtp.gmail.com';
// use
// $sender->Host = gethostbyname('smtp.gmail.com');
// if your network does not support SMTP over IPv6
//Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
$sender->Port = 587;
//Set the encryption system to use - ssl (deprecated) or tls
$sender->SMTPSecure = 'tls';
//Whether to use SMTP authentication
$sender->SMTPAuth = true;
//Username to use for SMTP authentication - use full email address for gmail
$sender->Username = $transport['mailTransportUsr'];
//Password to use for SMTP authentication
$sender->Password = $transport['mailTransportPwd'];




//Set who the message is to be sent from
$sender->setFrom($email_from, $transport['mailTransportName']);
//Set an alternative reply-to address
$sender->addReplyTo($reply_to, '');
//Set who the message is to be sent to
$sender->addAddress($email_to, $email_toName);



//Set the subject line
$sender->Subject = $subject;


if ($emailBodyType == 'htmlBody') {
//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body
	$sender->msgHTML( $emailData['msg-bodyHTML'] );
//Replace the plain text body with one created manually
	$sender->AltBody = strip_tags( $emailData['msg-bodyHTML'] );
} elseif ($emailBodyType == 'plainBody') {
//Replace the plain text body with one created manually
	$sender->Body    = $emailData['msg-bodyPlain'];
	$sender->AltBody = $emailData['msg-bodyPlain'];
} else {
	//$emailBodyMode = 'noBody';
	die( 'ОШИБКА! Сообщение без текста. Отправка остановлена.' );
}

if(!empty($emailData['msg-files'])){
	foreach($emailData['msg-files'] as $file){
		$sender->addAttachment($file['tmp_name'], $file['name']);
	}
}


//send the message, check for errors
if (!$sender->send()) {
    //$result = "Mailer Error: " . $sender->ErrorInfo;
    $result ='error';
} else {
    //$result = "Message sent!";
    $result = 'success';
}

//echo $result; die(__FUNCTION__);