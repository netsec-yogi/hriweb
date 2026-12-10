 //keyboard focus
 $(document).ready (function () {
    $('#nav').accessibleDropDown();
     RESPONSIVEUI.responsiveTabs();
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

/* this part is being taken from "http://cssmenumaker.com/builder/1954094" */
$('#nav ul').addClass('mobile');

var checkElement = $(this).next();

if((checkElement.is('ul')) && (!checkElement.is(':visible'))) 
{
    $('#cssmenu ul ul:visible').slideUp('normal');
    checkElement.slideDown('normal');
}

if( $(this).parent().hasClass('mobile') ) 
{
    e.preventDefault();
    $('#cssmenu').toggleClass('expand');
}

//responsive nav
// var navigation = responsiveNav("#nav");

//responsive slides 

    $(function() {
      $(".rslides").responsiveSlides();
    }); 

//tooltip
    
$(function() {
  $( document ).tooltip({
    track: true
  });
});

//Horizontal accordion for people of math and phy
if ($('body #math-people').length > 0)
{
    $('#math-people').smk_Accordion({
	closeAble: true, //boolean
    });
}

if ($('body #phy-people').length > 0)
{
    $('#phy-people').smk_Accordion({
	closeAble: true, //boolean
    });

}   
