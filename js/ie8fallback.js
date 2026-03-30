jQuery(function() {
  var $body = jQuery('body');

  var ie8Fallback = function() {
    var content = '<table class="ie8_fallback"><tr><td><img src="images/skull_ie8.jpg"></td></tr></table>';
    if ($body.hasClass('ie8')) {
      $body.prepend(content);
    }
  };
  ie8Fallback();
});