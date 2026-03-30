<?php
//if ( $_POST['tybot'] or stripos($_POST['text'], 'http') or !$_POST['tovar-url'] or !$_POST['tovar-title'] ) die('stop');
//=====================================================
//! обработка и отправка формы
//=====================================================
if (isset($_POST)) {

//=======================================
//! установка значений
//=======================================

    //$to = 'eslovo@gmail.com';// вставить адрес заказчика
    $to = 'woopsy@yandex.ru';// вставить адрес заказчика
    // $to = 'lebedev@pozitiv-art.ru';
	$subject = $_POST['form-name'];
	
	// To send HTML mail, the Content-type header must be set
	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	$headers .= 'From: Заказ <order@2dev.ru>' . "\r\n";
	//$headers .= 'Bcc: info@pozitiv-art.ru' . "\r\n";
	
	//перевод полей для вывода ошибок
	$post_langs = array(
		'name'		=>	'Ваше имя',
		'phone'		=>	'Ваш телефон',
		'email'		=>	'Ваша почта',
		'text'	=>	'Сообщение'
	);
	
	//обязательные поля
	$post_required = array(
// 		'name', 'phone'
	);
	
	$errors = array();
	
//======================================
//! обработка формы	
//======================================
	//если $_POST не пустая - true, если пустая - false
	$post = (!empty($_POST)) ? true : false;
	unset($_POST['submit']);
	
	$result = array();
	$errorsStr = '';
	
	//если $_POST пустая или заполнено скрытое поле для ботов - остановка скрипта
	if ($post === false OR $_POST['sindent'] != '')
		die();
	
	//сборка массива ошибок для обязательных незаполненных полей	
	foreach ($_POST as $post_name=>$post_value) {
		if (in_array($post_name, $post_required) AND $post_value == '') {
			$errorsStr .= 'Не заполнено поле: '.$post_langs[$post_name].'<br />';
		}
		$errors = array('errors'=>$errorsStr);
	}
	
	//составление сообщения
	$text = $_POST['text'] == '' ? '' : "<br />Сообщение: ".$_POST['text'];
	$message = "Товар: " . $_POST['tovar-title']."<br />Ссылка: " . $_POST['tovar-url']."<br />ФИО: " . $_POST['name']."<br /> Телефон: ".$_POST['phone']."<br /> Почта: ".$_POST['email']." ".$text;
	
	//если нет ошибок - отправка сообщения, статус - ок
	if (empty($errors['errors'])) {
		// Отправка почты (использание переменных вместо адреса НЕ ДОПУСТИМО, ввиду возможности использованиядля рассылки спама)
	  	mail($to, $subject, $message, $headers);
		$status = array('status'=>'ok', 'statusmsg'=>'<h2>Спасибо!</h2><h4>Мы свяжемся с вами в ближайшее время<br>(режим работы: пн-чт 10:00-18:00, пт 10:00-16:00)</h4>');
	}
	//если есть ошибки - статус - error
	else {
		$status = array('status'=>'error', 'statusmsg'=>'Произошла ошибка!<br /><br />');
	}
	
	//вывод статуса и ошибок незаполненных полей
	$json_data = array_merge($result, $status, $errors);
	echo json_encode($json_data);
}

?>