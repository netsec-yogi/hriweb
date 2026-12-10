<?php

  $path = getcwd() . './../../';
  include_once '/usr/src/_includes/helpers.inc.php'; 
?>
  <?php 
    include $path . 'includes/header-hi-new.html.php'; ?>
  <div class="container">
  <?php
    //include $path . 'includes/slideshow.html.php';
  ?>
   <!--<?php //include 'includes/nav-responsive-hi.html.php'; ?>	 -->
  <!-- <div class="container"> -->
    <div id="content" class="row row-padding content group">
      <div class="main">
        <h1 class="people">नियम एवं शर्तें</h1>
      <?php 
	$msg = "terms &amp; conditions";
        include $path . 'terms-conditions/hi/terms-conditions.html.php';
      ?> 
      </div>
    </div> <!-- end #content .content .group .row .row-padding --> 
  </div> <!-- end .container -->
   <!-- <div class="foot">
    <?php //include 'includes/foot-nav-hi.html.php'; ?> -->
  <!-- <div class="container"> -->
    <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav-hi.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
    	     <?php 
    	      //include.php
            $file = __FILE__;
            date_default_timezone_set('Asia/Kolkata');
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
 //           echo "अंतिम अद्यतन: " . $lastmod;
             echo "अंतिम अद्यतन: " . date('d-m-Y');
    	     ?>
        </div> <!--End of .cols3 -->  

   
    	  <?php include $path . 'includes/footer-hi.html.php'; ?> 
 <!--  </div> --><!--End of .container -->  

  
  <script src="/js/responsive-nav.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script>
    // var navigation = responsiveNav("#nav");
  </script> 
  <script src="/js/keyboard-focus.jquery.js" type="text/javascript"></script>
  <script>

    var navigation = responsiveNav("#nav");

    $(function() {
      $(".rslides").responsiveSlides();
    }); 
    
    $(function() {
      $( document ).tooltip({
        track: true
      });
    });
  </script>
 </body>
</html>

