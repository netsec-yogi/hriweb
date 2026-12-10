<?php 

  $pagetitle = $section_title;
  include $path . 'includes/header-hi-new.html.php';
  ?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    
    <div class="main">
      <h1 class="people"><?php echo $section_title; ?></h1>
      <p class="purple-box"><strong>चार अंक के नीचे लिखे इण्टरकॉम 
दूरभाष अंक के आगे '+91-532-227' लगाये, यदि संस्थान के 
बाहर से डायल कर रहे हैं।</strong></p>
      <div class="group">
        <div class="table-container-outer">
          <div class="table-container">
        <table class="nameCard"><tr>
          <?php 
            $count = 0;
            foreach ($names as $name): {
               echo '<td><div class="table-container-outer"><div class="table-container"><table class="members_profile">'; 
              // to display name
              echo '<thead><tr><th>'; 

              //display name
                echo '<p class="member_name"><a href="/people/' . ($name['dept']) . '/' . ($name['email']) . '">';
	        //<a href="/people/' . ($name['dept']) . '/' . ($name['email']) . '">';
                htmlout($name['name_hi']);
                echo '</a></p>';

                /*go to next line
                echo "<br />";*/ 
                //designation & department in the next line
                //echo '<strong class="data_head">Desig. & Dept.: </strong>';
                //display the designation
                echo '<p class="member_dept">';
                htmlout($name['desig_hi']); 
                echo ", ";
                //display department (Mathematics/Physics/Administration) 
                htmlout($name['dept_hi']);
                echo "</p></th></thead>";
                //display pic
                echo '<tbody><tr><td class="group"><figure class="profile_pic">';
                //if the member has email id, display image viz "$email.jpg"
                if (trim($name['email']) != '' && trim($name['email']) != '-' && trim($name['email']) != '--') 
                {
                    $dept = $name['dept'];
                    $email = $name['email']; 
                    //image path1
                    $pic_path = '/people/images/' . $dept . '/' . $email;
                    $pic = $pic_path .'.jpg'; 
                    //image path2
                    $pic_path2 = '/people/images/' . $dept . '/' . $name['lname'];
                    $pic2 = $pic_path2 . '.jpg';
                    //check whether there is an image path1
                    if (!empty($pic)) 
                    {
                      echo '<img src="/people/images/' . $dept . '/' . $email . '.jpg" alt="' . $email . '" />';
                    }
                    elseif (!empty($pic2)) 
                    {
                        //if the member does not have email id, check his last name, display image viz "$name['lname'].jpg"
                        //$fullname = htmlout($name['fname']).htmlout($name['mname']).htmlout($name['lname']);
                        echo '<img src="/people/images/' . $dept . '/' . $name['lname'] . '.jpg" alt="' . $name['lname'] . '" />';
                    } else 
                    {
                          //use the dummy image
                          echo '<img src="/images/DummyImages/dummyImage.png" alt="pic not available" />';
                    }
                } 
              echo '</figure><div class="profile_data"><ul><li>';
                //if an academic member, display area of interest
                /*if(trim($name['dept']) == "Mathematics" || trim($name['dept']) == "Physics") {
                  //check their designation & if they are not JRFs,
                  if(trim($name['desig']) != "JRF") 
                  {
                    //display "Area of research"
                    if (trim($name['research_area']) != '' || trim($name['research_area'] != '-'))
                    {
                      echo '<strong class="data_head">Area of Research : </strong>';
                      htmlout($name['research_area']);
                      echo "<br />";
                    }
                  }
                } else {
                  //display the "Work area" of administrative members
                  echo '<strong class="data_head">Work Area : </strong>';
                  htmlout($name['research_area']);
                  echo "<br />";
                }*/
                //display the room no of office in the next line, if exists
                if (trim($name['room_no']) != '') {
                  echo '<strong class="data_head">Office : </strong>';
                  htmlout($name['room_no']);
                  // echo "<br />";
                  echo '</li><li>';
                }
                //check whether the member has a phone no at work or residence
                if (trim($name['phone_off1']) || trim($name['phone_res1']) != '' && 
                  trim($name['phone_off1']) || trim($name['phone_res1']) != '-') {
                 //check whether there are 2 phone nos at work; if yes, display both
                  if (trim($name['phone_off2']) != '' && trim($name['phone_off2']) != '-' && trim($name['phone_off2']) != '--' && trim($name['phone_off2']) != '0') {
                    echo '<strong class="data_head">Phone (Off): </strong>';
                    htmlout($name['phone_off1'] . ', ' . $name['phone_off2']);
                    // echo "<br />";
                    echo '</li><li>';
                  } 
                  //display the single phone no at work, if exists
                  elseif (trim($name['phone_off1']) != '' && trim($name['phone_off1']) != '-' && trim($name['phone_off1']) != '--' && trim($name['phone_off1']) != '0') {
                    echo '<strong class="data_head">Phone (Off): </strong>';
                    htmlout($name['phone_off1']);
                    // echo "<br />";
                    echo '</li><li>';
                  } 
                  //check for residential phone nos and display
                  if (trim($name['phone_res1']) !='' && trim($name['phone_res2']) != '' && 
                    trim($name['phone_res1']) != '-' && trim($name['phone_res2']) != '-' && 
	            trim($name['phone_res1']) != '--' && trim($name['phone_res2']) != '--' && 
	            trim($name['phone_res1']) != '0' && trim($name['phone_res2']) != '0') { 
                      echo '<strong class="data_head">Phone (Res): </strong>';
  	              htmlout($name['phone_res1'] . ', ' . $name['phone_res2']);
                      // echo "<br />";
                      echo '</li><li>';
                  } 
                  //if there is only one, display the same 
                  elseif (trim($name['phone_res1']) != '' && trim($name['phone_res1']) != '-'&  
                      trim($name['phone_off1']) != '' && trim($name['phone_off1']) != '-' && trim($name['phone_off1']) != '--' && trim($name['phone_off1']) != '0') {
                          echo '<strong class="data_head">Phone (Res): </strong>';
  					              htmlout($name['phone_res1']);
                          // echo "<br />";
                          echo '</li><li>';
                  }
                  //if only residence no exists, display that
                  elseif (trim($name['phone_res1']) != '' && trim($name['phone_res1']) != '-' && trim($name['phone_res1']) != '--' && trim($name['phone_res1']) != '0' && 
                      trim($name['phone_res2']) == '' && trim($name['phone_res2']) == '-' && trim($name['phone_res2']) == '--' && trim($name['phone_res2']) == '0') {
                      echo '<strong class="data_head">Phone (Res): </strong>';
                      htmlout($name['phone_res1']);
                      // echo "<br />";
                      echo '</li><li>';
                  }
                } 
                //display email if exists
                if (trim($name['email']) != '' && trim($name['email']) != '-' && trim($name['email']) != '--') {
                    echo '<strong class="data_head">Email : </strong>'; 
                    //check whether more than one official email 
                    if (trim($name['email2']) != '' && trim($name['email2']) != '-') {
                      htmlout($name['email']); 
                      echo "[at]hri.res.in, "; 
                      htmlout($name['email2']); 
                      echo "[at]hri.res.in" . "<br />";
                    } else {
                      htmlout($name['email']); 
                      echo "[at]hri.res.in";
                      // echo "<br />";
                      echo '</li><li>';
                    }
                  }
                //check whether the member thas active personal home page and display if there is one such
                if (trim($name['personal_site']) == 'yes') {
                  echo '<strong class="data_head">URL: </strong><a href="http://www.hri.res.in/~' . ($name['email']) . '/">http://www.hri.res.in/~';  
                  htmlout($name['email']);
                  echo '/</a></li>';
                }
                echo "</ul></div></td></tr></table></div></div></td>";
                //display 2 results in a row
               $count++;
                if ($count % 2 == 0) {
                  echo '</tr><tr>';
                }
              } 
              endforeach;
              ?>
        </tr></table></div></div>     
       </div>
    <!--</div>--><!-- end .profile -->
     
     		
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
            //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            include $path . 'people/last_updated.inc.php';
            echo "अंतिम अद्यतन: " . $lastmod;
           ?>
        </div> <!--End of .cols3 -->  

   
        <?php include $path . 'includes/footer-hi.html.php'; ?> 
  
  <!-- <div class="container">
   <footer class="group">
      <div class="foot">
        <?php //include $path . 'includes/foot-nav.html.php'; ?>
      <div class="feature">
        <div class="feature-col"> 
         <?php 
          //include.php
          /*$file = __FILE__;
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
//          echo "Last updated: " . $lastmod;*/
//              echo "Last updated: " . date('d-m-Y');

          echo "\xe0\xa4\x85\xe0\xa4\x82\xe0\xa4\xa4\xe0\xa4\xbf\xe0\xa4\xae \xe0\xa4\x85\xe0\xa4\xa6\xe0\xa5\x8d\xe0\xa4\xaf\xe0\xa4\xa4\xe0\xa4\xa8: " . date('d-m-Y');
         ?>
        </div>
   
        <?php //include $path . 'includes/footer.html.php'; ?> 
  </div> --><!--End of .container -->  
  <script src="/js/hri.jquery.js" type="text/javascript"></script>
 </body>
</html>
