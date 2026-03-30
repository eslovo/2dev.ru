<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:01 PM
 */
error_reporting(E_ALL); ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>

    <meta charset="utf-8">
	<title><?php if($ZONE =='dev'){ echo '(DEV) ';}; echo SITE_NAME; ?></title>
    <?php include_once dirname(__FILE__).'/assets/bootstrap.head.css.php'; ?>
    <?php include_once dirname(__FILE__).'/assets/skyform.head.css.php'; ?>
    <?php include_once dirname(__FILE__).'/assets/bootstrap.head.js.php'; ?>
	<?php include_once dirname(__FILE__).'/inc.a.srv.ya.metrica.php'; ?>

</head>

<body class="">
<!-- Hello Bootstrap --> <?php /*echo $script;*/ ?>

<?php require_once $script;?>

<?php include_once dirname(__FILE__).'/assets/bootstrap.bottom.js.php'; ?>
<?php include_once dirname(__FILE__).'/assets/skyform.bottom.js.php'; ?>

<script type="text/javascript">
$(document).ready(function () {

	// Masking
	$("#clientPhone").mask('+7 (999) 999-9999', {placeholder:'X'});
	
	// Validation	
	// (https://jqueryvalidation.org)

	$("#inputCallData").validate({

			rules:
			{
			    clientName:{required: true},
			    clientPhone:{required: true},
			    clientCity:{required: true}
			},
			messages:
			{   clientName:{required: 'Имя обязательно'},
			    clientPhone:{required: 'Укажите телефон'},
			    clientCity:{required: 'Укажите город'}
			},

			errorPlacement: function(error, element){error.insertAfter(element.parent());},
  
			submitHandler: function(form) {
				// do other things for a valid form
				$("#inputCallData").css('display', 'none');
				$('#dvLoading, #overlay, #overlay-back').prop("display", "block").fadeIn(500);
				form.submit();
			}			
	});
	
	$("#inputOrderData").validate({

			rules:
			{
			    clientName:{required: true},
			    clientEmail:{required: true,email: true},
			    clientPhone:{required: true}
			},
			messages:
			{   clientName:{required: 'Имя обязательно'},
			    clientEmail:{required: 'Эл.почта обязательна',email: 'Некорректный формат эл.почты'},
			    clientPhone:{required: 'Укажите телефон'}
			},

			errorPlacement: function(error, element){error.insertAfter(element.parent());},
  
			submitHandler: function(form) {
				// do other things for a valid form
				$("#inputOrderData").css('display', 'none');
				$('#dvLoading, #overlay, #overlay-back').prop("display", "block").fadeIn(500);
				form.submit();
			}			
	});

});
</script>

</body>
</html>

