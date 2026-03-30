jQuery(document).ready(function( $ ) {
  // показ модального окна "Заказать"
    $('#zakazModal').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget) // Button that triggered the modal
      var tovar = button.data('tovar') // Extract info from data-* attributes
      var submit = button.data('submit') // Extract info from data-* attributes
      if (submit == 'Задать вопрос') {
          $(this).find('#submit').addClass('has-primary-background-color')
          $(this).find('#modal-close').addClass('has-primary-background-color')
          $(this).find('#btn-soglasie').text(submit)
          $(this).find('#submit').text(submit)
          $(this).find('#form-name').val('Вопрос с сайта water.ru')
      }else{
        $(this).find('#submit').removeClass('has-primary-background-color')
        $(this).find('#modal-close').removeClass('has-primary-background-color')
        $(this).find('#btn-soglasie').text('Заказать')
        $(this).find('#submit').text('Заказать')
        $(this).find('#form-name').val('Заказ с сайта water.ru')
      }      
      
      // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
      // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
      var modal = $(this)
      modal.find('.modal-title').text(tovar)
      modal.find('#tovar-title').val(tovar)
      modal.find('#tovar-url').val(window.location.href)
      //modal.find('.modal-body input').val(recipient)
    })
    
  // делаем обязательным только одно поле из двух
    jQuery( function( $ ) {
      var $inputs = $( '#zakazModal input[name=phone],#zakazModal input[name=email]' );
      //console.log( $inputs );
      $inputs.on( 'input', function() {
        // Sets the required property of the other input to false if this input is not empty.
        $inputs.not( this ).prop( 'required', !$( this ).val().length );
      } );
    });


  //скрипт печатает сообщения (ошибки или успех) из php-файла отправки формы методом ajax
  function beginSubmitC() {
    $('#zakazModal .spinner').show();
    $('#zakazModal .btn-submit').addClass('inprogress');
  }

// Закрытие модального окна
  $('#zakazModal').on('hidden.bs.modal', function () {
    $('#zakazModal form').show()
    $('#zakazModal .report').addClass('ok');
    $('#zakazModal .report').html('');
    $('#zakazModal .modal-footer').hide();
});
$('#modal-close').on('click', function () {
    $('#zakazModal form').find("textarea").val("");
});


  $(function() {
    $('#zakazModal form').submit(function() {
      beginSubmitC()
      $.ajax({
        url: $('#zakazModal form').attr('action'),
        type: 'POST',
        data: $('#zakazModal form').serialize(),
        dataType: 'json',
        success: function(data) {
          if (data.status == 'ok') { $('#zakazModal form').hide() }
          $('#zakazModal .report').removeClass('ok, error').addClass(data.status).show();
          $('#zakazModal .report').html(data.statusmsg+data.errors);
          $('#zakazModal .spinner').hide();
          $('#zakazModal .modal-footer').show();
          $('#zakazModal .btn-submit').removeClass('inprogress');
        }
      })
      return false
    })
    
  });
});