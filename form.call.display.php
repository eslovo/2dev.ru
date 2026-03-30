<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );

/**
 *  Generate token to protect from CSRF atack
 */
if (!isset($_SESSION['token'])) {
    $token = md5(uniqid(rand(), TRUE));
    $_SESSION['token'] = $token;
    $_SESSION['token_time'] = time();
}else{
	    $token = $_SESSION['token'];
	}

/**
 * errMsg - Return message from processing when Error accured
 * @var stirng
 */

$errMsg ='';
if(isset($route[3])){
	$errMsg =base64_decode($route[3]);
}	
?>

<div class="container">		

	<div id="overlay-back"></div>
	<div id="overlay">
	    <div id="dvLoading">
	        <p>Запрос обрабатывается,<br>секундочку...</p>
	        <img id="loading-image" src="<?php echo SITE_URL; ?>/images/preloaders/preloader_cog.gif" alt="ждем ответа сервера" />
	    </div>
	</div>

      <div class="modal-header">
        <button type="button" class="close" onclick="parent.$.fancybox.close();">&times;</button>
         <h2 class="modal-title">Обратный звонок</h2>
      </div>

		<form class="form-horizontal sky-form" id="inputCallData" action="<?php echo SITE_URL; ?>/form/call/process/" method="post">
		<input type="hidden" name="token" value="<?php echo $token; ?>" />

      <div class="modal-body">


	   <div class="raw">
			<div class="col-lg-6">     

			<p class="lead">Мы перезвоним по указанному телефону</p>

			<?php 
				if(!empty($errMsg)){
					?>
						<div class="alert alert-danger" role="alert">
							<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							<span class="">ОШИБКА:</span>
							<?php echo $errMsg; ?>
						</div>
					<?php
				}
			?>

			<fieldset>

				<!-- Text input-->
				<div class="form-group required">
				  <label class="col-md-3 control-label" for="fio">ФИО</label>  
				  <div class="col-md-7">
				  <input maxlength="124" name="clientName" class="form-control input-md" id="clientName" required="" type="text" placeholder="Представьтесь пожалуйста">
				  </div>
				</div>

				<!-- Text input-->
				<div class="form-group required">
				  <label class="col-md-3 control-label" for="phone">Тел.</label>  
				  <div class="col-md-7">
				  <input maxlength="124" name="clientPhone" class="form-control input-md" id="clientPhone" required="" type="text" placeholder="Ваш номер телефона">
				  </div>
				</div>

			<!-- Multiple Radios -->
			<div class="form-group required">
			  <label class="col-md-3 control-label" for="radios">Ваш город</label>
			  <div class="col-md-7">
			  <div class="radio">
			    <label for="radios-0">
			      <input name="clientCity" id="radios-0" type="radio" value="St.Peterburg">
			      <span>C-Петербург и ЛО</span>
			    </label>
			  </div>
			  <div class="radio">
			    <label for="radios-1">
			      <input name="clientCity" id="radios-1" type="radio" value="Moskva">
			      <span>Москва и МО</span>
			    </label>
			  </div>
			  <div class="radio">
			    <label for="radios-1">
			      <input name="clientCity" id="radios-1" type="radio" value="Other">
			      <span>Другое</span>
			    </label>
			  </div>
			  </div>
			</div>
			
			<div class="form-group">
			<button name="button1id" class="btn btn-success pull-right" id="btnSend" type="submit">Отправить</button>
			</div>

			</fieldset>
			<div class="clearfix">&nbsp;</div>
			<div class="clearfix">&nbsp;</div>

			</div><!-- col-lg-6 -->

			<div class="col-lg-6"> 
				
			<p class="lead">Возможно, вы найдете ответы на все вопросы на следующих страницах:</p>

			<ul class="frame-sitemap">
				<li><a target="_blank" href="<?php echo SITE_URL; ?>/upsale/call-back-form/">Лендинг (цены, услуги, порфолио)</a></li>
				<li><a target="_blank" href="<?php echo SITE_URL; ?>/info/chavo/">Частые вопросы</a></li>
				<li><a target="_blank" href="<?php echo SITE_URL; ?>/info/docs/">Порядок работ</a></li>
			</ul>

			</div><!-- col-lg-6 -->

		</div><!-- raw -->
			
		
	</div>
	<div class="clearfix">&nbsp;</div>
		
	</form>	

</div><!-- container -->
	<div class="clearfix">&nbsp;</div>
	<div class="clearfix">&nbsp;</div>
