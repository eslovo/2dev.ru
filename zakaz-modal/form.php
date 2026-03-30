<link rel="stylesheet" type="text/css" href="style.css">
<script src="script.js"></script>
<style>
    #zakazModal p { padding: 0 0 20px 0; }
    #zakazModal .b-form-button.inprogress { background: #efefef; border-color: #999; }
    #zakazModal .spinner { width: 20px; height: 20px; display: none; float: right; margin: 3px 5px 0 0; background: url(images/20.gif); }
    #zakazModal .b-form-button.inprogress input[type=submit] { color: #999; }
    #zakazModal .report { display: none;}
    #zakazModal .report p { padding: 0px; }
    #zakazModal .report h2, #zakazModal .report h4 { color:#444 !important }
    #zakazModal .report p { padding: 0px; }
    #zakazModal .report.ok { background: none; }
    #zakazModal .report.error { background: none; }
    #zakazModal .report.error p { color: #BF0000; }
    #zakazModal .modal-header { border: none; text-align: center; }
    #zakazModal .modal-footer { display: none; text-align: center; border: none; }
    #zakazModal .form-submit { text-align: center; }
    #zakazModal .btn-submit { width: 150px }
</style>
<div class="modal fade" id="zakazModal" tabindex="-1" role="dialog" aria-labelledby="zakazModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h2 class="modal-title" id="zakazModalLabel">Фильтр для воды</h2>
      </div>
      <div class="modal-body">
        <div class="report ok"><p>Принято! Ожидайте!</p></div>
        <form action="send.php" method="post">
          <input type="hidden" name="tovar-title" id="tovar-title">
          <input type="hidden" name="tovar-url" id="tovar-url">
          <div class="form-group">
            <input type="text" name="tybot" id="tybot" >
            <input type="text" class="form-control" name="name" placeholder="ФИО" required >
          </div>
          <div class="form-group">
            <input type="tel" class="form-control" name="phone" placeholder="Телефон" required >
          </div>
          <div class="form-group">
            <input type="email" class="form-control" name="email" placeholder="Эл. почта" required >
          </div>
          <div class="form-group">
            <textarea class="form-control" name="text" placeholder="Комментарий"></textarea>
          </div>
          <div class="form-submit">
            <button type="submit" class="btn btn-primary btn-submit">Заказать</button>
            <span class="spinner"></span>
          </div>
          <div class="soglasie">Нажимая на кнопку "Заказать", вы даете <a href="soglasie.php" target="_blank">согласие на обработку своих персональных данных</a>.</div>


        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Закрыть окно</button>
      </div>
    </div>
  </div>
</div>