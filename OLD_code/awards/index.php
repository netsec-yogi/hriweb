<?php 
  $path = getcwd() . '/../'; 
  $pagetitle = 'Awards and Fellowships achieved by HRI members';
  
  include_once '/usr/src/_includes/helpers.inc.php';
  include '/usr/src/_includes/magicquotes.inc.php';
  include $path . 'includes/head-profile.html.php'; 
?>
<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
      <h1 class="people">Awards &amp; Fellowships</h1>
        
      <?php include 'awards.inc.php'; ?>	   
    
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!--<div class="container">-->
  <footer class="group">	
      <div class="foot">
        <?php include $path. 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
            <div class="cols3">
             <?php
              //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            include $path . 'news/last_updated.inc.php';
            echo "Last updated: " . $lastmod;
             ?>
        </div> <!--End of .cols3 -->


          <?php include $path . 'includes/footer.html.php'; ?>
  <!--</div>--><!--End of .container -->  
  <script src="/js/hri.jquery.js"></script> 
   
 </body>
</html>

