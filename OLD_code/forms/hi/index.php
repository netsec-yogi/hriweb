<?php

  $path = getcwd() . '/../../';

  include_once '/usr/src/_includes/helpers.inc.php'; 
?>
  <?php 
    include $path . 'includes/header-hi-new.html.php'; ?>
  <div class="container">
  
   <!--<?php //include 'includes/nav-responsive.html.php'; ?>	 -->
  <!-- <div class="container"> -->
    <div id="content" class="row row-padding content group">
      <div class="main">
        <?php 
          
          //directory path
          $dir = dirname(__FILE__);
          $dir_names = preg_split("/\//", $dir);
          $file = array_slice($dir_names, -2);
          $filename = $file[0] . '-hi.inc.php';
          $filename_1 = $file[0] . '-hi.html.php';

          if (file_exists($filename)) 
          {
            include $filename;
          }
          elseif (file_exists($filename_1)) 
          {
            include $filename_1;
          } 
          else 
          {
            include $path . 'includes/coming_up_soon_hi.html.php';
          }
          /*$last_key = key( array_slice( $dir_names, -2, 1, TRUE ) );
          echo $last_key;*/
        ?> 
      </div> <!-- end .main -->
    </div> <!-- end #content .content .group .row .row-padding --> 
  </div> <!-- end .container -->
   <!-- <div class="foot">
    <?php //include 'includes/foot-nav.html.php'; ?> -->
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
  <script src="/js/responsiveTabs.js"></script>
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

