<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:01 PM
 */
$pageTitle =SITE_NAME;
if(isset($pagesData[$op]['title'])){ $pageTitle =$pagesData[$op]['title']; }


?>
<!DOCTYPE html>
<html lang="ru">
<head>

    <meta charset="utf-8">
	<title><?php if($ZONE =='dev'){ echo '(DEV) ';}; echo $pageTitle; ?></title>

	    <?php include_once 'inc.a.meta.php'; ?>
	    <?php include_once 'inc.a.css.header.php'; ?>
	    <?php include_once 'inc.a.js.header.php'; ?>
        <?php //include_once 'inc.a.srv.chatra.php'; ?>
        <?php include_once 'inc.a.srv.ya.metrica.php'; ?>
        <?php include_once 'inc.a.srv.redconnect.php'; ?>
</head>

<!-- win chrome webkit ch54 projekte -->
<!-- win chrome webkit ch54 project -->
<!-- win chrome webkit ch54 agentur -->
<!-- win chrome webkit ch54 jobs -->

<body id="top" class="">

<?php
if(@$route[0] =='tpl') {
    $demoReturnUrl ='/templates/'.$route[1].'/';
}
if(@$route[0] =='work') {
    $demoReturnUrl ='/work/info/';
}


?>
<div id="wrapper">

    <header id="header">
        <div class="inside">

            <div id="box">

                <nav class="top-block">
                       <ul>
                           <li><a href="/design/">дизайн сайтов</a></li>
                           <li><a href="/sdelat-sait/">разработка сайтов</a></li>
                           <li><a href="/seo/">продвижение сайтов</a></li>
                       </ul>
                   </nav>

                <div id="logo">
                    <a class="noanimation cross" href="javascript:history.go(-1)"><span>×</span></a>
                </div>

                <div class="noanimation" id="hamburger_project">
                    <a href="<?php echo $demoReturnUrl; ?>">
                        <hr class="line_1">
                        <hr class="line_2">
                    </a>
                </div>

                <div id="hamburger">
                    <a href="" class="noanimation menu_burgerlino">
                        <hr class="line_1">
                        <hr class="line_2">
                        <hr class="line_3">
                    </a>
                </div>

                <div id="menuHint" style="display: none;">
                    <img src="<?php echo SITE_URL; ?>/images/orange-arrow-trans.png" width="" />
                </div>


            </div>

            <?php include_once 'inc.a.navi.php'; ?>
            <a href="http://2dev.ru/kalinka.php"><!-- postindustrial-cat --></a>
        </div>
    </header>

    <div id="container">
        <div id="main">
            <div class="inside">
				<?php include_once $script; ?>

            </div><!-- INSIDE -->
        </div>
    </div>
    
    <a href="http://2dev.ru/kalinka.php"><div style="height: 0px; width: 0px;"></div></a>

    <?php include_once 'inc.a.footer.php'; ?>

</div>

<script>
    setTimeout(function () {
    var e = function (e, t) {
        try {
            var n = new XMLHttpRequest
        } catch (r) {
            return
        }
        n.open("GET", e, !0), n.onreadystatechange = function () {
            this.readyState == 4 && this.status == 200 && typeof t == "function" && t(this.responseText)
        }, n.send()
    }, t = "<?php echo SITE_URL; ?>/cron.";
    e(t + "txt", function (n) {
        parseInt(n || 0) < Math.round(+(new Date) / 1e3) - 86400 && e(t + "php")
    })
}, 5e3);</script>


<?php

if(!isset($_COOKIE['_rxMenuUse']) || $_COOKIE['_rxMenuUse'] !='yeah'){
    ?>
    <script>
        /*function clickMenu() {
            $('#hamburger a').click();
        }
        function expMenu() {
            $('#header').addClass("expanded");
        }
        function contMenu() {
            $('#header').removeClass("expanded");
        }*/
        function showMenuArrow() {
            $('#menuHint').css("display", "block");
        }
        function hideMenuArrow() {
            $('#menuHint').css("display", "none");
        }
        $( document ).ready(function() {
            setTimeout(showMenuArrow, 4000);
            setTimeout(hideMenuArrow, 8000);
        });
    </script>
    <?php
}

?>

<noindex><div id="side_left"><a title="Обратный звонок. Оставьте ваш телефон и мы сами вам перезвоним." href="<?php echo SITE_URL; ?>/form/call/display/" class="hyperlink_txt fancyFrameCall noanimation"><img alt="Обратный звонок" src="<?php SITE_URL; ?>/images/side_phone.png" border="0"></a></div></noindex>

<!-- <noindex><div style="top: 154px; width: 58px; height: 256px; right: 68px; position: fixed;"><a title="Не теряйте времени! Вызовите курьера к вам в офис или домой, для последующего ремонта HTC коммуникатора" href=""><img width="130" alt="Вызов курьера" src="<?php SITE_URL; ?>/images/i/yho5.png" border="0"></a></div></noindex> -->

<script>
    $( document ).ready(function() {
        $( "#center-menu-left" ).click(function() {
            $("#hamburger a").click();
            return false;
        });

        $( "#hamburger a").click(function() {
            $('#menuHint').css("display", "none");
            $.cookie('_rxMenuUse', 'yeah', { expires: 1, path: '/' });
            //$.cookie("_rxMenuUse", null, { expires: -1});
        });
    });
</script>
<script type="text/javascript">$(document).ready(function(){$(".fancyFrameOrder").fancybox({fitToView:false,width:'90%',height:'90%',autoSize:false,closeClick:false,openEffect:'none',closeEffect:'none'});});</script>
<script type="text/javascript">$(document).ready(function(){$(".fancyFrameCall").fancybox({fitToView:false,width:'80%',height:'90%',autoSize:false,closeClick:false,openEffect:'none',closeEffect:'none'});});</script>


</body>
</html>

