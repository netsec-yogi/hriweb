<?php
  $path = getcwd() . '/../../';
  $pagetitle = 'एच. आर. आई. दूरभाष निर्देशिका';
  include_once '/usr/src/_includes/helpers.inc.php'; 
?>
  <?php 
    include $path . 'includes/header-hi-new.html.php'; ?>
  <div class="container">
    <div id="content" class="row row-padding content group">
      <div class="main">
        <h1 class="people">एच. आर. आई. दूरभाष निर्देशिका</h1>
	<p class="purple-box"><strong>
	ईमेल आईडी के बाद "@ hri DOT res DOT in" लगाये और चार 
अंक के नीचे लिखे इण्टरकॉम 
दूरभाष अंक के आगे '+91-532-227' लगाये, यदि 
संस्थान के 
बाहर से डायल कर रहे हैं।
      </strong></p>

        <?php 
          
          //directory path
          $dir = dirname(__FILE__);    
          //spilit the directory path with '/'      
          $dir_names = preg_split("/\//", $dir);
          //array of last 2 slices of the directory path
          $file = array_slice($dir_names, -2);

          $filename = $file[0] . '-hi.inc.php';
          if (file_exists($filename)) { include $filename; } 
          else { include $path . 'includes/coming_up_soon_hi.html.php'; }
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
 //            echo "अंतिम अद्यतन: " . $lastmod;

          echo "\xe0\xa4\x85\xe0\xa4\x82\xe0\xa4\xa4\xe0\xa4\xbf\xe0\xa4\xae \xe0\xa4\x85\xe0\xa4\xa6\xe0\xa5\x8d\xe0\xa4\xaf\xe0\xa4\xa4\xe0\xa4\xa8: " . date('d-m-Y');
    	     ?>
        </div> <!--End of .cols3 -->  

   
    	  <?php include $path . 'includes/footer-hi.html.php'; ?> 
 <!--  </div> --><!--End of .container -->  

  
  <script src="/js/responsive-nav.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/smk-accordion.js"></script>
  <script src="/js/hri.jquery.js"></script> 
 </body>
</html>

