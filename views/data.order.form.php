<?php

?>
<script type="text/javascript">$( "body" ).addClass( "jobs" );</script>


<br/>

<div class="mod_article gallery no_padding_top block" id="article-315">

     <div class="mod_inside">
         <h2 class="ce_headline first">2DEV.RU</h2>
         
         <div class="ce_text last block" style="max-width: 400px; margin-left:auto; margin-right: auto;">             
             <p>Выберите как вам удобнее начать общение:</p>
             <br/>
             <br/>
             	<?php echo $htmlContacts; ?>
             <hr class="clear">
         </div>

         <hr class="clear">
         <!-- @clear -->
     </div>

     <div class="border top"></div>
     <div class="border bottom"></div>

 </div>
<?php
    
die;



    if(!empty($_POST)){
        print_r($_POST);
    }else{

?>


<form id="data" method="post" enctype="multipart/form-data">
    <input type="text" name="first" value="Bob" />
    <input type="text" name="middle" value="James" />
    <input type="text" name="last" value="Smith" />
    <button>Submit</button>
</form>

<!--  jQuery + Ajax -->
<script type="text/javascript">
$("form#data").submit(function(){
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: window.location.pathname,
        type: 'POST',
        data: formData,
        async: false,
        success: function (data) {
            alert('Спасибо, запрос отправлен. В ближайшее время мы с вами свяжемся.')
        },
        cache: false,
        contentType: false,
        processData: false
    });
    return false;
});
</script>

<?php 
}