<?php 
  $pagetitle = $section_title;
  include $path . 'includes/header-hi-new.html.php';
?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    
    <div class="main">
      <h1 class="people"><?php echo $section_title; ?></h1>
      <p class="purple-box"><strong>
        चार अंक के नीचे लिखे इण्टरकॉम दूरभाष अंक के आगे '+91-532-227' लगाये, यदि संस्थान के बाहर से डायल कर रहे हैं।
      </strong></p>
      <?php  
        $count = 0;
        /*$count++;
        if ($count % 2 != 0): */
      ?>
      <div class="row row-padding group">
        <?php 
          foreach ($names as $name): 

            include $path . 'people/Administration/people_admin_responsive.inc.php';
            $count++;

           //display 2 results in a row
            if ($count % 2 == 0) { ?>
              <div class="people-list feature feature-col feature-col-last group">
            <?php } else { ?>  
              <div class="people-list feature feature-col group">
           
            <?php } ?>
              <div class="name-desig">
                <!-- display name -->
                <h3 class="member-name centered-text">
                  <?php 
                    // if the member has valid email, use that 
                    if ($email != '' AND $email != '-' ANd $email != '--') 
                    {
                      echo '<a href="/people/Administration/' . html($email) . '">'; 
                    }
                      // else, use the fullname in lower case without any space
                    else 
                    { 
                      echo '<a href="/people/Administration/' . html($name_lower) . '">'; 
                    }
                    echo htmlpurify($fullname_hi) . '</a>'; 
                  ?>
                
                </h3>
              
                <!-- designation & department -->
                <!-- designation -->
                <p class="member-dept text centered-text"><?php htmlout($desig); ?>, 
                  <!-- discipline -->
                  <?php htmlout($dept); ?>
                </p> <!-- /.member_dept -->

              </div> <!-- /.name-desig -->
              <div class="group">
              <div class="col-narrow">
                <!-- profile picture -->
                <figure class="profile_pic">
                  <?php
                    // display image viz "$email.jpg", if available
                    if (file_exists('/var/www/htdocs/people/images/Administration/' . $email . '.jpg')) 
{
                  ?>
                    <img src="/people/images/Administration/<?php htmlout($email); ?>.jpg" alt="<?php htmlout($fullname_hi); ?>">
                  <?php    
                    }
                    // else check for image viz "$lname.jpg"
                    elseif (file_exists('/var/www/htdocs/people/images/Administration/' . $lname . 
'.jpg')) {
                  ?>
              
                    <img src="/people/images/Administration/<?php htmlout($lname); ?>.jpg" alt="<?php htmlout($fullname_hi); ?>" />
                  <?php
                    } else {
                  ?>
                    <!-- use the dummy image -->
                      <img src="/images/DummyImages/dummyImage.png" alt="pic not available" />
                  <?php } ?> 
                </figure> <!-- /.profile_pic -->
              </div> <!-- /.col-narrow -->

              <div class="col-wide-right">
                <ul>
                  <!-- Office -->
                  <li>
                    <?php if ($room_no != ''): ?>
                      <span class="text-italic">कार्यालय: </span>
                      <!-- <span class="icon">&#127970;</span><span>&nbsp;</span> -->
                    <?php 
                      htmlout($room_no);
                      endif; 
                    ?>
                  </li>
                  <!-- phone_off -->
                  <li>
                    <?php if ($phone_off1 != '' AND $phone_off1 != '-' ANd $phone_off1 != '--' ANd $phone_off1 != 0) { ?>
                      <!-- <span class="text-italic">दूरभास कार्यालय:: </span> -->
                      <span class="icon">&#128222;</span><span class="text-italic">कार्यालय: </span>
                    <?php  
                        htmlout($phone_off1);
                      }
                      // check for alternate phone no
                      if ($phone_off2 != '' AND $phone_off2 != '-' ANd $phone_off2 != '--' ANd $phone_off2 != 0) {
                        echo ', ' . html($phone_off2);
                      }
                    ?>
                  <!-- </li> -->

                  <!-- phone_residence -->
                  <!-- <li> -->
                    <?php if ($phone_res1 != '' AND $phone_res1 != '-' ANd $phone_res1 != '--' ANd $phone_res1 != 0) { ?>
                      <!-- <span class="text-italic">दूरभास निवास: </span> -->
                      <span>&nbsp;</span><span class="icon">&#128222;</span><span class="text-italic">निवास:</span>
                    <?php  
                        htmlout($phone_res1);
                      }
                      // check for alternate phone no
                      if ($phone_res2 != '' AND $phone_res2 != '-' ANd $phone_res2 != '--' ANd $phone_res2 != 0) {
                        echo ', ' . html($phone_res2);
                      }
                    ?>
                  </li>

                  <!-- display email -->
                  <li>                          
                  <?php if ($email != '' && $email != '-' && $email != '--'): ?>
                    <span class="text-italic">ईमेल: </span>
                    <!-- <span class="icon">&#128232;</span><span>&nbsp;</span> -->
                    <?php 
                      echo html($email) . '[at]hri.res.in'; 
                      endif;
                    ?>
                  </li>

                  <!-- display the official url, if exists -->
                  <li>
                    <?php  if ($personal_site == 'yes'): ?>
                    
                      <span class="text-italic">यू आर एल: </span> 
                      <a target="_blank" title="External Link opens in a separate tab." href="http://www.hri.res.in/~<?php htmlout($email); ?>/"> 
                          http://www.hri.res.in/~<?php htmlout($email); ?>/
                      </a>
                    <?php endif; ?>
                    
                  </li>
                </ul>
              </div> <!-- /.col-wide-right -->
              
            </div> <!-- /.group -->
          </div> <!-- /.feature feature-column -->
	  <?php if ($count % 2 == 0): ?>
          <div class="clearfix"></div><?php endif; ?>
	          
            <?php endforeach; ?>  
  
      </div> <!-- /.row row-padding activities group -->
     <!-- end .profile -->
     <?php //endif; ?>
     
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

  <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav-hi.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
           <?php 
	    date_default_timezone_set('Asia/Kolkata');
            //include.php
            $file = __FILE__;
            include $path . 'people/last_updated.inc.php';
            echo "Last updated: " . $lastmod;
           ?>
        </div> <!--End of .cols3 -->  

   
        <?php include $path . 'includes/footer-hi.html.php'; ?> 
  
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
 <script src="/js/hri.jquery.js" type="text/javascript"></script>
 </body>
</html>
