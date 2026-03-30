<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:03 PM
 */
?>

<!doctype html>
<html class="no-js" lang="ru">
<head>
  <title><?php if($ZONE =='dev'){ echo '(DEV) ';}; echo $pagesData[$op]['title']; ?></title>

    <?php include_once 'inc.a.meta.php'; ?>
    <?php include_once 'inc.a.css.header.php'; ?>
    <?php include_once 'inc.a.js.header.php'; ?>
    <?php include_once 'inc.a.counters.php'; ?>


</head>

<body>

<div id="page">
 <div class="wrapper">

     <header>
        <?php include_once 'inc.navi.top.php'; ?>
	 </header>

     <?php include_once 'views/inc.'.$op.'.php'; ?>

 </div><!--wrapper-->

    <?php include_once 'inc.a.js.footer.php'; ?>
    <?php include_once 'inc.footer-sub.php'; ?>
    <?php include_once 'inc.footer.php'; ?>
    <?php include_once 'inc.form.php'; ?>

</div><!--#page-->


<!-- UPTOLIKE Share WidGet -->
<script type="text/javascript">(function(w,doc) {
if (!w.__utlWdgt ) {
    w.__utlWdgt = true;
    var d = doc, s = d.createElement('script'), g = 'getElementsByTagName';
    s.type = 'text/javascript'; s.charset='UTF-8'; s.async = true;
    s.src = ('https:' == w.location.protocol ? 'https' : 'http')  + '://w.uptolike.com/widgets/v1/uptolike.js';
    var h=d[g]('body')[0];
    h.appendChild(s);
}})(window,document);
</script>
<div data-background-alpha="0.0" data-buttons-color="#f79a1e" data-counter-background-color="#ffffff" data-share-counter-size="12" data-top-button="false" data-share-counter-type="disable" data-share-style="0" data-mode="share" data-like-text-enable="false" data-mobile-view="true" data-icon-color="#ffffff" data-orientation="fixed-left" data-text-color="#000000" data-share-shape="round" data-sn-ids="fb.vk.tw.ok.gp." data-share-size="40" data-background-color="#ffffff" data-preview-mobile="false" data-mobile-sn-ids="fb.vk.tw.wh.ok.vb." data-pid="1579558" data-counter-background-alpha="1.0" data-following-enable="false" data-exclude-show-more="false" data-selection-enable="true" class="uptolike-buttons" ></div>


</body></html>
