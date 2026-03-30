<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );

/**
 *  Generate token to protect from CSRF atack
 */
if (!isset($_COOKIE['PHPSESSID'])) {
    //die('cannot read session token');
    $token = md5(uniqid(rand(), TRUE));
    $_COOKIE['PHPSESSID'] = $token;
    $_COOKIE['token_time'] = time();
}else{
    $token = $_COOKIE['PHPSESSID'];
}

/**
 * errMsg - Return message from processing when Error accured
 * @var stirng
 */

$errMsg ='';
if(isset($route[3])){
    $errMsg =base64_decode($route[3]);
}

$refPage = $_SERVER['HTTP_REFERER'];

?>

<div class="container">

    <p><?php //echo date("d.m.Y G:i", $nowMoscowTime); ?></p>

    <div id="overlay-back"></div>
    <div id="overlay">
        <div id="dvLoading">
            <p>Запрос обрабатывается,<br>секундочку...</p>
            <img id="loading-image" src="<?php echo SITE_URL; ?>/images/preloaders/preloader_cog.gif" alt="ждем ответа сервера" />
        </div>
    </div>

    <form class="form-horizontal sky-form" id="inputOrderData" action="<?php echo SITE_URL; ?>/form/order/process/" method="post">
        <input type="hidden" name="token" value="<?php echo $token; ?>" />
        <input type="hidden" name="refPage" value="<?php echo $refPage; ?>" />
        <div class="modal-header">
            <button type="button" class="close" onclick="parent.$.fancybox.close();">&times;</button>
            <h2 class="modal-title">Сделать Заказ</h2>
        </div>
        <div class="modal-body">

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

                <!-- Form Name -->
                <legend>О Вас</legend>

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

                <!-- Text input-->
                <div class="form-group required">
                    <label class="col-md-3 control-label" for="email">Email</label>
                    <div class="col-md-7">
                        <input maxlength="124" name="clientEmail" class="form-control input-md" id="clientEmail" required="" type="text" placeholder="Ваша эл.почта для обратной связи">
                    </div>
                </div>

                <!-- Textarea -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="comment">Коментарий</label>
                    <div class="col-md-7">
                        <textarea name="clientComent" class="form-control" id="comment" placeholder="Возможно Вы хотите указать удобный способ и время связи, или назначить личную встречу, или у вас есть предложение сотрудничества..."></textarea>
                    </div>
                </div>

            </fieldset>


            <fieldset>

                <!-- Form Name -->
                <legend>О Заказе</legend>

                <!-- Multiple Radios -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="radios">Дизайн сайта</label>
                    <div class="col-md-7">
                        <?php

                        foreach ($orderOptions['diz'] as $k => $option){
                            ?>
                            <div class="radio">
                                <label for="radios-<?php echo $k; ?>">
                                    <input name="siteDiz" id="radios-<?php echo $k; ?>" type="radio" checked="checked" value="<?php echo $option['val']; ?>">
                                    <span><?php echo $option['ru']; ?></span>
                                </label>
                            </div>
                            <?php
                        }

                        ?>
                    </div>
                </div>

                <!-- Multiple Radios -->
                <div class="form-group">
                    <label class="col-md-3 control-label" for="site-soft">Категория Сайта</label>
                    <div class="col-md-7">
                        <?php
                        foreach ($orderOptions['dev'] as $k => $option){

                            ?>
                            <div class="radio">
                                <label for="site-soft-<?php echo $k; ?>">
                                    <input name="siteType" id="site-soft-<?php echo $k; ?>" type="radio" value="<?php echo $option['val']; ?>">
                                    <span><?php echo $option['ru']; ?></span>
                                </label>
                            </div>
                            <?php
                        }

                        ?>
                    </div>
                </div>

            </fieldset>


            <div class="modal-footer">
                <button name="button1id" class="btn btn-success" id="btnSend" type="submit">Отправить</button>
                <button name="button2id" class="btn btn-danger" id="close-button" type="button" onclick="parent.$.fancybox.close();">Отменить</button>
            </div>

    </form>

</div><!-- container -->