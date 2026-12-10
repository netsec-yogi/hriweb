<?php 
  header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found"); 

  include_once '/usr/src/_includes/helpers.inc.php'; 
  $pagetitle = $section_title;
  include $path . 'includes/head-people.html.php';
  ?>
<div class="container">
   <div id="content" class="row row-padding content group">
    
    <div class="main">
      <div class="warning-msg">
        <h1 class="warning-box"><?php echo $section_title; ?></h1>
        
        <p class="button button-block small warning">
          The person you are looking for is not a current permanent member of this institute.
        </p>
      </div><!-- end .warning-msg --> 
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!--<div class="container">-->
  <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
	   <?php 
	    //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            include $path . 'people/last_updated.inc.php';
            echo "Last updated: " . $lastmod;
		         ?>
        </div> <!--End of .cols3 -->  

   
	    <?php include $path . 'includes/footer.html.php'; ?> 
  <1--</div>--><!--End of .container -->  
  <script src="/js/hri.jquery.js" type="text/javascript"></script>
 </body>
</html>
