!function() {

  var INSTAFEED_URL = '/instafeed.php';

  // Mobile fix - force reload on history.back();

  $(window).bind('pageshow', function(event) {
    if (event.originalEvent.persisted) {
      window.location.reload()
    }
  });

  $(document).ready(function() {

    // -----------------------------------------------------------------------------------------------------------------

    var $window = $(window);
    var $html = $('html');
    var $body = $('body');
    var $wrapper = $('#wrapper');

    var $fullscreen = $('.fullscreen');
    var $halfscreen = $('.halfscreen');

    var $header = $('#header');
    var $logo = $('#logo');
    var $hamburger = $('#hamburger');
    var $toggletext = $('.toggle_text');
    var $showmore = $('.show_more');

    // -----------------------------------------------------------------------------------------------------------------

    var windowWidth, windowHeight;

    $window.resize(function() {

      windowWidth = $window.width();
      windowHeight = $window.height();

      if($body.hasClass('home')) {
        $html.css({
          'width':windowWidth,
          'height':windowHeight
        });

        $body.css({
          'width':windowWidth,
          'height':windowHeight
        });
      }

      $('.margin_from_top').css({
        'margin-top': windowHeight
      });

      if(windowWidth < 700) {
        if(!$body.hasClass('home')) {
          windowHeight = windowHeight-60;
        }
      }

      $fullscreen.css({
        'width': windowWidth,
        'height': windowHeight//*0.7
      });

      if($body.hasClass('home')) {
        $fullscreen.css({
          'width': windowWidth,
          'height': windowHeight
        });
      }

      $halfscreen.css({
        'width': windowWidth,
        'height': windowHeight
      });

      $('.fullscreen .royalSlider, .halfscreen .royalSlider').css({
        'width': windowWidth,
        'height': windowHeight
      });

      var content_video_height = (1600/2400) * windowWidth;

      $('.content_video, .content_video video').css({
        'height': content_video_height
      });

      //var video_element_height = (1600/2400) * windowWidth;

      //$('.video_element').css({
        //'height': (1600/2400) * $(this).width()
      //});

/*
      $('.project_content').find('.fullscreen').next().css({
        'margin-top': windowHeight
      });
*/

      if(windowWidth < 1000) {

        $('.fixed, .fullscreen .royalSlider, .halfscreen .royalSlider, body.project .fullscreen').css({
          'width': windowWidth,
          'height': (windowHeight/3)*2
        });

        $('.margin_from_top').css({
          'margin-top': (windowHeight/3)*2
        });

      }

      if(windowWidth < 700) {

        $('.fixed, .fullscreen .royalSlider, .halfscreen .royalSlider, body.project .fullscreen').css({
          'width': windowWidth,
          'height': (windowHeight/3)*2
        });

        $('.margin_from_top').css({
          'margin-top': (windowHeight/3)*2
        });

      }

      // $wrapper margin-top
/*

      if(!$body.hasClass('home') && !$body.hasClass('project') && $body.hasClass('reset_size')) {
        if($('.parallax-window').children().length == 0) {

          setTimeout(function(){

            $wrapper.css({
              'margin-top': windowHeight
            });

          }, 100);

        }
      }
*/
      // Project content video

      var vid_height = (1600/2400) * windowWidth;

      $('.content_video, .content_video video').css({
        'height': vid_height
      });

    });

    $window.resize();

    // -----------------------------------------------------------------------------------------------------------------

    $('.team_item a').addClass('noanimation').on('click', function() {
      return false;
    });

    $('.special_toggle .jobteaser').on('click', function() {

      $(this).toggleClass('open');

      var lng = $html.attr('lang');
      var strg = '+';
      var clos = '–';

      if(lng == 'en') {
        strg = '+';
        clos = '–';
      }

      if($(this).hasClass('open')) {
        $(this).find('.icon').text(clos);
      } else {
        $(this).find('.icon').text(strg);
      }

      $window.resize();

      $(this).parent().find('.toggle_child').slideToggle();

    });

    // -----------------------------------------------------------------------------------------------------------------

    if($('#mouse')) {

      setTimeout(function() {
        $('#mouse').addClass('fade_out');
      }, 5200);
    }

    // -----------------------------------------------------------------------------------------------------------------

    //if(!$body.hasClass('mobile') && !$body.hasClass('ios') && !$body.hasClass('android')) {

      $body.append('<div id="curtain"></div>');

      $('.socialteaserlink a').addClass('noanimation');

      var BASE = $('base').attr('href');
      var $aAnimation = $body.find('a').not('.noanimation').not('a[href^="mailto:"]');

      var absoluteUrl = function(url) {
        return BASE + url;
      };

      var animateLinks = function() {
        $aAnimation.on('click', function(ev) {

          ev && ev.preventDefault();
          var target = $(this).closest('a').attr('href');

          if($('#header').hasClass('expanded')) {
/*
            $('#header #navigation').animate({
              transform: 'translateY(110%)'
            }, 300, function() {

              $('#header').removeClass('expanded');
              $html.addClass('overflow');

              $('#curtain').fadeIn('400', function() {
                location.href = absoluteUrl(target);
              });

              return false;

            });
*/

            if(windowWidth > 1100) {

              $('#header #navigation').animate({
                //transform: 'translateY(110%)'
                transform: 'translateX(100%)'
              }, 300, function() {

                $('#header').removeClass('expanded');
                $html.addClass('overflow');

                $('#curtain').fadeIn('400', function() {
                  location.href = absoluteUrl(target);
                });

                return false;

              });

            } else {

              $html.addClass('overflow');

              $('#curtain').fadeIn('400', function() {
                $body.removeClass('show_content');
                location.href = absoluteUrl(target);
              });

              return false;

            }

          } else {
/*
            $html.addClass('overflow');

            $('#curtain').fadeIn('400', function() {
              location.href = absoluteUrl(target);
            });
 */
            if(windowWidth > 1100) {

              $html.addClass('overflow');

              $('#curtain').fadeIn('400', function() {
                location.href = absoluteUrl(target);
              });

            } else {

              $html.addClass('overflow');

              $('#curtain').fadeIn('400', function() {
                $body.removeClass('show_content');
                location.href = absoluteUrl(target);
              });

              return false;

            }

          }
        });
      };

      animateLinks();

    //}

    // -----------------------------------------------------------------------------------------------------------------

    // Video

    if($body.hasClass('project') && $('.covervid-video').length != 0) {
      $('.covervid-video').coverVid(2400, 1600); // Adjust format
    }

    if($body.hasClass('home') && $('.covervid-video').length != 0) {
      $('.covervid-video').coverVid(1920, 1080);
/*
      // Deactivate LOOP + activate REWIND in backend
      setTimeout(function() {
        $('.covervid-video').coverVid(2400, 1600);
        $('video')[0].play();
      }, 500);
*/
    }

    // -----------------------------------------------------------------------------------------------------------------

    $('.subpage').on('click', function() {

      if(!$body.hasClass('home')) {

        $('html, body').animate({
          scrollTop: $($('.mod_article:nth-child(2)')).offset().top
        }, 600);

        return false;

      }

    });

    // -----------------------------------------------------------------------------------------------------------------

    // Smoothwheel

    if(!$body.hasClass('mobile') || !$body.hasClass('ie')) {
      //$window.smoothWheel();
    }

    // -----------------------------------------------------------------------------------------------------------------

    // Parallax Images

    if(!$body.hasClass('sf9')) {
/*
      $('.parallax-window').parallax({
        naturalWidth: 2400,
        naturalHeight: 1600
      });
*/
    }

    // -----------------------------------------------------------------------------------------------------------------

    // Hamburger

    $hamburger.on('click', function() {
      $header.toggleClass('expanded');
      return false;
    });

    // -----------------------------------------------------------------------------------------------------------------

    // Logo

    $body.waypoint(function(direction) {

      if(!$body.hasClass('home')) {
        $logo.toggleClass('small');
      }

    }, { offset: '50%' });

    // -----------------------------------------------------------------------------------------------------------------

    // Animate Elements

/*
    if(!$body.hasClass('projekte') && !$body.hasClass('mobile') && !$body.hasClass('ios') && !$body.hasClass('android') && !$body.hasClass('ie') && !$body.hasClass('edge')) {

      $(
        '.mod_article .ce_text, ' +
        '.mod_article .ce_image, ' +
        '.mod_article .ce_headline '

      ).addClass('animate_me');

      $('.animate_me').waypoint(function (direction) {
        $(this.element).removeClass('animate_me');
      }, { offset: '90%' });
    }
*/
    // -----------------------------------------------------------------------------------------------------------------

    // Text Toggle

    $toggletext.on('click', function() {
      $(this).toggleClass('open');
      if($(this).hasClass('open')) {
        $(this).text('-');
      } else {
        $(this).text('+');
      }
      $(this).parent().find('p').slideToggle();
    });

    // -----------------------------------------------------------------------------------------------------------------

    $('.agency_show_more_button').on('click', function() {

      $(this).fadeOut();
      $('.agency_show_more').slideDown();

    });

    // -----------------------------------------------------------------------------------------------------------------

    function homeSlider() {
      var isMoving = false;

      var slider = $('.royalSlider').data('royalSlider');

      $('.nxt_slide').on('click', function() {

        slider.next();
        return false;

      });

/**/
      var indicator = new WheelIndicator({
        elem: document.body,
        callback: function(e) {
          if (!isMoving) {
            if (e.direction === 'up') {
              slider.prev();
            } else if (e.direction === 'down') {
              slider.next();
            }
          }
        }
      });
/**/
      slider.ev.on('rsBeforeAnimStart', function(event) {

        var isFirst = slider.currSlideId === 0
        var isLast = slider.currSlideId === (slider.numSlides - 1)

        if (!isFirst && !isLast) {
          isMoving = true
        }

        $('.rsSlide.rsActiveSlide .image_container, .rsSlide.rsActiveSlide .slide_ani').css({
          'opacity': 1,
          'transform': 'scale(1)'
        });

      });

      slider.ev.on('rsBeforeMove', function(event, type, userAction ) {
        $('.rsSlide .image_container').css({
          'opacity': 0.5,
          'transform': 'scale(1.15)'
        });

        $('.slide_ani').css({
          'opacity': 0,
          'transform': 'scale(0.9)'
          //'transform': 'scale(0.9) rotateX(50deg)'
        });

      });

      slider.ev.on('rsAfterSlideChange', function(event) {

        isMoving = false

        $('.slide_ani').css({
          'opacity': 0,
          'transform': 'scale(0.9)'
        });

        $('.rsSlide.rsActiveSlide .image_container, .rsSlide.rsActiveSlide .slide_ani').css({
          'opacity': 1,
          'transform': 'scale(1)'
        });

      });


      $('#homeslider .headline, #homeslider .text')
        .on('mouseenter', function (e) {
          $('.the_box').addClass('krisskross');
          $(this).closest('.image_container').css({
            'transform': 'scale(1.05)'
          });
        })
        .on('mouseleave', function (e) {
          $('.the_box').removeClass('krisskross');
          $(this).closest('.image_container').css({
            'transform': 'scale(1)'
          });
      });

    }

    if('#homeslider') {


      setTimeout(function() {

        $('#homeslider .headline, #homeslider .text').mouseenter(function() {

          $(this).parent().parent().parent().parent().find('.image_container').css({
            'transform': 'scale(1.05)'
          });

        });

        $('#homeslider .headline, #homeslider .text').mouseleave(function() {

          $(this).parent().parent().parent().parent().find('.image_container').css({
            'transform': 'scale(1)'
          });

        });

      }, 100);

    }

    // -----------------------------------------------------------------------------------------------------------------

    // Image loader

    var percentage = 0;
    var status = 0;
    $body.append('<div id="progress"><div id="status"></div></div>');

    var loadedImageCount = 1;

    $body.imagesLoaded({ background: true })

      .always( function( instance ) {
        /**/
        $('#progress').fadeOut(function() {

          $(this).remove();
          $body.addClass('show_content');

          if($body.hasClass('home')) {
            homeSlider();
          }

          $('#curtain').fadeOut(function() {
            $(this).fadeOut(400);
          });

        });
        /**/

        //console.log(status);
/*
        $('#progress').animate({

            width: 0

          },

          500, function() {

              $(this).remove();
              $body.addClass('show_content');

              if($body.hasClass('home')) {
                homeSlider();
              }

              $('#curtain').fadeOut(function() {
                $(this).fadeOut(400);
              });

        });
*/

      })

      .progress( function( instance, image ) {

        var result = image.isLoaded ? 'loaded' : 'broken';

        percentage = Math.floor((loadedImageCount/instance.images.length)*100);
        if(percentage > 100) { percentage = 100; }

        loadedImageCount++;
        status = percentage+'%';

        status = status.toString();

        $('#status').css({
          'width': status
        });

        //console.log(status);

      });

    // -----------------------------------------------------------------------------------------------------------------

    // Project content video

    var isPlaying = false;

    $('.content_video video, .play').on('click', function() {

      if(isPlaying === false) {
        isPlaying = true;
        $(this).parent().find('.play').hide();
        $('.content_video video').attr('controls', true);
        $('.content_video video')[0].play();
      } else {
        isPlaying = false;
        $(this).parent().find('.play').show();
        $('.content_video video').removeAttr('controls');
        $('.content_video video')[0].pause();
      }

    });

    $('.content_video video').on('ended',function(){
      isPlaying = false;
      $(this).parent().find('.play').show();
      $('.content_video video').removeAttr('controls');
      $('.content_video video').load();
    });

    // -----------------------------------------------------------------------------------------------------------------

    // Project text

    $('body.project .ce_text').wrapInner('<div class="inner_text"></div>');

    // -----------------------------------------------------------------------------------------------------------------

    // Project image zoom

    $('.imagegroup img').not('.imagegroup.ignore img').each(function(){

      var path = $(this).attr('src');
      var img = $(this);
      img.wrap('<a href="'+path+'" class="image-link"></a>');

    });

    if(!$body.hasClass('mobile')) {

      $('.image-link').magnificPopup({

        type: 'image',
        closeOnContentClick: true,
        showCloseBtn: false,
        mainClass: 'mfp-with-zoom',
        zoom: {
          enabled: true,
          duration: 300,
          easing: 'ease-in-out',
          opener: function(openerElement) {
            return openerElement.is('img') ? openerElement : openerElement.find('img');
          }
        },

        gallery: {
          enabled: true
        },

        callbacks: {

          open: function() {
            //$window.smoothWheel({remove:true});
          },

          close: function() {
            if(!$body.hasClass('mobile') || !$body.hasClass('ie')) {
              //$window.smoothWheel();
            }
          }

        }

      });

    } else {

      $('.image-link').on('click', function() {
        return false;
      });

    }

    // -----------------------------------------------------------------------------------------------------------------

    // Project filter

    function getHashFilter() {
      var matches = location.hash.match( /filter=([^&]+)/i );
      var hashFilter = matches && matches[1];
      return hashFilter && decodeURIComponent( hashFilter );
    }

    var loadPromise = $.Deferred(function(defer) {
      $window.load(function() {
        defer.resolve();
      });
    }).promise();

    $(function() {

      var $container = $('#isotope');

      var $filters = $('#filter').on( 'click', 'li', function() {
        if(!$(this).hasClass('nofilter')) {
          var filterAttr = $(this).attr('data-filter');
          location.hash = 'filter=' + encodeURIComponent(filterAttr);
        }
      });

      function onHashchange() {

        var hashFilter = getHashFilter();
        //if (!hashFilter) return;

        if (!hashFilter) {
          if($body.hasClass('projekte')) {
            window.location.hash = 'filter=*';
          } else {
            return;
          }
        }

        // $('.image_overflow').hide();

        loadPromise.then(function() {
          $container.isotope({
            itemSelector: '.item',
            filter: hashFilter
            /*,
            masonry: {
              gutter: 30
            }
            */
          });
        });

        if(hashFilter) {
          $filters.find('.active').removeClass('active');
          $filters.find('[data-filter="' + hashFilter + '"]').addClass('active');
        }

        var query = '';
        if (hashFilter !== '*') {
          query = '?category=' + hashFilter.substr(1);
        }

        $container.find('.item a').each(function() {
          var a = $(this);
          var href = a.attr('href').replace(/\?.*$/, '') + query;
          a.attr('href', href);
        });

      }

      $container.on( 'arrangeComplete',
        function( event, laidOutItems ) {
          setTimeout(function() {
            //$container.isotope('reloadItems');
            $window.resize();
          }, 1000);
        }
      );

      $window.on('hashchange', onHashchange);
      onHashchange();

    });

    // -----------------------------------------------------------------------------------------------------------------

    // Show more content

    $showmore.on('click', function() {
      $(this).fadeOut(function() {
        $(this).parent().find('.hidden').slideDown();
      });
      return false;
    });

    // -----------------------------------------------------------------------------------------------------------------

    // Pagelinks

    var pagelinks = [];
    var pageurl = window.location.href;
    var $teasernavigation = $('.sliderteaser, .staticteaser')

    $teasernavigation.each(function(index) {

      var id = $(this).attr('id');
      pagelinks.push(id);

      if(index === $teasernavigation.length-1) {
        for(var i=0; i<pagelinks.length;i++) {

          var label = pagelinks[i];

          if(pagelinks[i].indexOf('_') != -1) {
            label = pagelinks[i].replace('_',' ');
          }

          $('#pagelinks ul').append('<li><a href="'+pageurl.split('#')[0]+'#'+pagelinks[i]+'">'+label+'</a></li>');
        }
      }

    });

    $('#pagelinks a').click(function() {

      //$window.smoothWheel({remove:true});

      if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') && location.hostname == this.hostname) {
        var target = $(this.hash);
        target = target.length ? target : $('[name=' + this.hash.slice(1) +']');
        if (target.length) {
          $('html, body').animate({
            scrollTop: target.offset().top-150
          }, 1000, function() {
            if(!$body.hasClass('mobile') || !$body.hasClass('ie')) {
              //$window.smoothWheel();
            }
          });
          return false;
        }
      }
    });

    // -----------------------------------------------------------------------------------------------------------------

    // Facebook Counter

    function formatNumber(val) {
      return val.toString().substr(0,2)+'.'+val.toString().substr(2);
    }

    function fetchLikeCount(pageId){
      return $.Deferred(function(defer){
        $.ajax({
          dataType: 'jsonp',
          url: 'https://api.facebook.com/method/fql.query?callback=callback',
          data: {
            query: 'SELECT fan_count FROM page WHERE page_id="' + pageId + '"',
            format: 'JSON'
          }
        }).then(function(res){
          try{
            var count = res[0].fan_count;
            defer.resolve(count);
          }catch(e){
            reject();
          }
        }, reject);
        function reject(){
          defer.reject(18000);
        };
      }).promise();
    }

    var update_likes = function() {
      fetchLikeCount(204531078940).then(function(likes) {
        $('.fbcount').html(formatNumber(likes));
      });
    };

    update_likes();

    // -----------------------------------------------------------------------------------------------------------------

    // Instagram

    function renderPic(pic) {

      return '<a href="' + pic.link + '" target="_blank" class="">' +
               '<div class="image">' +
                 '<img src="'+ pic.images.standard_resolution.url + '" alt>' +
                 '<div class="follow"><div class="t"><div class="tc">Follow us <br>on instagram</div></div></div>' +
               '</div>' +
             '</a>';
    }

    function renderVid(vid) {

      return '<a href="' + vid.link + '" target="_blank" class="">' +
               '<div class="video">' +
                 '<video width="100%" height="100%" loop autoplay><source src="' + vid.videos.standard_resolution.url + '" type="video/mp4"><img src="'+ vid.images.standard_resolution.url + '" alt></video>' +
               '</div>' +
              '</a>';
    }

    $.getJSON(INSTAFEED_URL, function(res) {
        var content = res.data;

        $('.instagram').each(function(i) {
            var source = content[i];

            if(content[i].type === 'video') {
                $(this).html( renderVid(source) );
            } else {
                $(this).html( renderPic(source) );
            }

        });
     });

    // -----------------------------------------------------------------------------------------------------------------

    if(!$body.hasClass('mobile')) {

      $('.subpage').hover(function() {
        $('.subpage').toggleClass('hovered');
      });

    }

    // -----------------------------------------------------------------------------------------------------------------

    $window.resize();

  });

}();