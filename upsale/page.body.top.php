<?php
// Closing direct access
defined( '_2DEV_CHECKER' )or die( 'Direct Access to this location is not allowed' );

?>
  <nav class="navbar navbar-default navbar-fixed-top" role="navigation">
    <div class="container">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#collapse">
          <span class="sr-only">Навигация</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="#featured"><h1>2DEV.RU <span class="subhead">Веб-Дизайн Студия</span></h1></a>
      </div><!-- navbar-header -->
      <div class="collapse navbar-collapse" id="collapse">
        <ul class="nav navbar-nav navbar-right">
          <li class="active"><a href="#featured">⅀</a></li>
          <li><a href="#mission">Дело</a></li>
          <li><a href="#prices">Цены</a></li>
          <li><a href="#workBlackLine">Работы</a></li>
          <li><a href="#contact">Контакты</a></li>
          <li>&nbsp;&nbsp;</li>
          <li>
            <!-- <a class="btn btn-lg btn-info btn-block" data-toggle="modal" data-target="#orderForm">Заказать!</a> -->
            <a style="border-radius: 1px;" class="btn btn-lg btn-order btn-block" id="orderFormFrame" data-fancybox-type="iframe" href="<?php echo SITE_URL; ?>/form/order/display/">Заказать!</a>
          </li>
        </ul>        
      </div><!-- collapse navbar-collapse -->
    </div><!-- container -->
  </nav>