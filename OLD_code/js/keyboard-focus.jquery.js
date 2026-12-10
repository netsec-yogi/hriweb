 $(document).ready (function () {
    $('#nav').accessibleDropDown();
  });

  $.fn.accessibleDropDown = function () 
  {
    var el = $(this);

    /* Setup Dropdown Menus for IE6 */

    $('li', el).mouseover (function () {
        $(this).addClass('hover');
      }).mouseout (function () {
      $(this).removeClass('hover');
    });

  /* Make dropdown menus keyboard accessible */

  $('a', el).focus (function (e) {
      $(this).parents('li').addClass('hover');
      $(this).parents('li').children('ul:first-of-type').addClass('show-menu');
      e.preventDefault();
      e.stopPropagation();
    }).blur (function () { 
      $(this).parents('li').removeClass('hover'); 
      $(this).parents('li').children('ul:first-of-type').removeClass('show-menu'); 
      // $('li ul').removeClass('show-menu');
  });
}

