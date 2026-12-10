<?php 

  include_once '/usr/src/_includes/helpers.inc.php'; 
  $pagetitle = $section_title;
  include $path . 'includes/head-people.html.php';
  ?>
<div class="container">
   <div id="content" class="row row-padding content group">
    
    <div class="main">
      <h1 class="people"><?php echo $section_title; ?></h1>
       <p class="purple-box"><strong>
        Four digit intercom numbers mentioned below should be preceded by '+91- 532-227' if dialled from outside HRI.
      </strong></p>

      <div class="group">
        <div class="table-container-outer">
          <div class="table-container">
        <table class="nameCard"><tr>
          <?php 
            $count = 0;
            foreach ($names as $name): {
               echo '<td><div class="table-container-outer"><div class="table-container"><table class="members_profile">'; 
              // to display name
              echo '<thead><tr><th><p class="member_name"><a href="/people/Administration/'; 

              //if there exists email, append string in the hyperlink
             if (trim($name['email']) != '' && trim($name['email']) != '-' && trim($name['email']) != '--') { htmlout($name['email']); } 
              //use name without spaces,all lower case
              else 
              {
                htmlout($name['name_lower']);
              }

              echo '">';
              htmlout($name['name']);
              echo '</a></p>'; 
	
                            
                //designation & department in the next line
                //echo '<strong class="data_head">Desig. & Dept.: </strong>';
                //display the designation
                echo '<p class="member_dept">';
                htmlout($name['desig']); 
                echo ", ";
                //display department (Mathematics/Physics/Administration) 
                htmlout($name['dept']);
                echo "</p></th></thead>";
                //display pic
                echo '<tbody><tr><td class="group"><figure class="profile_pic">';
                //if the member has email id, display image viz "$email.jpg"
                if (trim($name['email']) != '' && trim($name['email']) != '-' && trim($name['email']) != '--') 
                {
                  echo '<img src="/people/images/Administration/' . $name['email'] . '.jpg" alt="' . $name['email'] . '" />';
                } 
                else 
                {
                  echo '<img src="/people/images/Administration/' . $name['lname'] . '.jpg" alt="' . $name['lname'] . '" />'; 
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
                  if (trim($name['phone_off2']) != '' && trim($name['phone_off2']) != '-') {
                    echo '<strong class="data_head">Phone (Off): </strong>';
                    htmlout($name['phone_off1'] . ', ' . $name['phone_off2']);
                    // echo "<br />";
                    echo '</li><li>';
                  } 
                  //display the single phone no at work, if exists
                  elseif (trim($name['phone_off1']) != '' && trim($name['phone_off1']) != '-') {
                    echo '<strong class="data_head">Phone (Off): </strong>';
                    htmlout($name['phone_off1']);
                    // echo "<br />";
                    echo '</li><li>';
                  } 
                  //check for residential phone nos and display
                  if (trim($name['phone_res1']) !='' && trim($name['phone_res2']) != '' && 
                    trim($name['phone_res1']) != '-' && trim($name['phone_res2']) != '-') { 
                      echo '<strong class="data_head">Phone (Res): </strong>';
  					          htmlout($name['phone_res1'] . ', ' . $name['phone_res2']);
                      // echo "<br />";
                      echo '</li><li>';
                  } 
                  //if there is only one, display the same 
                  elseif (trim($name['phone_res1']) != '' && trim($name['phone_res1']) != '-' && 
                      trim($name['phone_off1']) != '' && trim($name['phone_off1']) != '-') {
                          echo '<strong class="data_head">Phone (Res): </strong>';
  					              htmlout($name['phone_res1']);
                          // echo "<br />";
                          echo '</li><li>';
                  }
                  //if only residence no exists, display that
                  elseif (trim($name['phone_res1']) != '' && trim($name['phone_res1']) != '-' && 
                      trim($name['phone_res2']) == '' || trim($name['phone_res2']) == '-') {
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
  <!--</div>--><!--End of .container -->  
  <script src="/js/hri.jquery.js" type="text/javascript"></script>
 </body>
</html>
