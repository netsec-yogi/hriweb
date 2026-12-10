<?php 
  $pagetitle = 'Add/Edit Events';
  include $path . 'includes/head-admin-responsive.html.php';
?>
<div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
	 <p><a href="../">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1> 
        <form class="editform" action="?<?php htmlout($action); ?>" method="post">
          <!--Name of the Event-->
          <div class="label">
            <label for="meeting_name">Name of the Event*: </label>
            <input type="text" name="meeting_name" id="meeting_name" value="<?php htmlout($meeting_name); ?>">
          </div><!--end Name  of the Event-->
          <div class="label">
            <label for="meeting_name_hi">Name of the Event in Hindi*: </label>
            <input type="text" name="meeting_name_hi" id="meeting_name_hi" value="<?php htmlout($meeting_name_hi); ?>">
          </div><!--end Name  of the Event in Hindi-->
          <!--starting date-->
          <div class="label">
            <label for="start_date">Starting date of the event*: </label>
            <input type="date" name="start_date" id="start_date" value="<?php htmlout($start_date); ?>">
          </div><!--end starting date-->
          <!--ending date-->
          <div class="label">
            <label for="end_date">Conclusion date*: </label>
            <input type="date" name="end_date" id="end_date" value="<?php htmlout($end_date); ?>">
          </div><!--end ending date-->

          <!--continuing start and end dates-->
          <div class="warning-box">
            <p>
              If 2 events combined and have a short break in between, please fill up the fields
              below with the dates the later event commences and concludes. For example, in a 'School 
              and conference' school may conclude on saturday &amp; conference will start on monday
              leaving a day's gap in between.
            </p>
          </div>

          <!-- continuing starting date of continuing event -->

          <div class="label">
            <label for="start_date">Starting date of continuing event: </label>
            <input type="date" name="cont_start_date" id="cont_start_date" value="<?php htmlout($cont_start_date); ?>">
          </div><!--end continuing starting date of continuing event-->

          <!--ending date-->
          <div class="label">
            <label for="end_date">Conclusion date*: </label>
            <input type="date" name="cont_end_date" id="cont_end_date" value="<?php htmlout($cont_end_date); ?>">
          </div><!--end ending date-->

          <!--approximate duration-->
          <div class="label">
            <p class="blue-box">
              If the exact dates are not known/not yet fixed, fill up the duration.
            </p>
            
            <label for="approx_time">Duration of the Event: </label>
            <input type="text" name="approx_time" id="approx_time" value="<?php htmlout($approx_time); ?>">

          </div><!--end approximate duration-->
          
          <!-- <fieldset> -->
            <!--Discipline-->
            <label>Discipline: </label>
            <div class="label">
              <?php foreach ($depts as $discipline): ?>
              
                <input type="checkbox" name="discipline[]" 
                  id="discipline<?php htmlout($discipline['discipline_id']) ?>" 
                  value="<?php htmlout($discipline['discipline_id']) ?>" 
                  <?php 
                    if ($discipline['selected']) 
                    {
                      echo "checked";
                    }
                  ?>>
                <label for="discipline<?php htmlout($discipline['discipline_id']) ?>" class="checkbox-label">
                  <?php htmlout($discipline['discipline_name']); ?>
                </label>
              <?php endforeach; ?>
            </div><!--end Discipline-->
          <!-- </fieldset> -->

          <fieldset>
            <!--Physics subgroups-->
	    <div class="warning-box">
                <p>
                  If you don't know the subgroup for Mathematics, select 'Mathematics'.
                </p>
           </div>

            <div>
              <label>Subgroup(s) which holds this event: </label>
            <!-- <div class="label">
              <?php //foreach ($phy_subgps as $phy_subgp): ?>
              
                <input type="checkbox" name="phy_subgp[]" 
                  id="phy_subgp<?php //htmlout($phy_subgp['phy_subgp_id']) ?>" 
                  value="<?php //htmlout($phy_subgp['phy_subgp_id']) ?>" 
                  <?php 
                    /*if ($phy_subgp['selected']) 
                    {
                      echo "checked";
                    }*/
                  ?>>
              <label for="phy_subgp<?php //htmlout($phy_subgp['phy_subgp_id']) ?>">
                <?php //htmlout($phy_subgp['phy_subgp_name']); ?>
              </label>
              <input type="checkbox" name="phy_subgp[]" 
                  id="math_subgp" value="0" 
                  <?php 
                    /*if ($phy_subgp['selected']) 
                    {
                      echo "checked";
                    }*/
                  ?>>
              <?php //endforeach; ?>
              <label for="phy_subgp0" class="checkbox-label">None</label> -->
              <script type="text/javascript">
                $(document).ready(function(){
                  $(".chosen-select").data("placeholder","Select author names ...").chosen();
                });
              </script>
              <select name="subgp[]" id="subgp" class="form-elements chosen-select" multiple data-placeholder="Select the subgroup(s) which hold(s) this event...">
                <?php foreach ($subgps as $subgp): ?>
                <option value="<?php htmlout($subgp['subgp_id']); ?>" 
                  <?php
                  if ($subgp['subgp_id'] == $subgp_id) 
                  {
                    echo 'selected';
                   } 
                ?>
                  ><?php htmlout($subgp['subgp_name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div><!--end Physics subgroups-->
          </fieldset>
          
          <!--event url-->
          <div>
            <label for="meeting_url">URL of the Event: </label>
            <input type="text" name="meeting_url" id="meeting_url" value="<?php htmlout($meeting_url); ?>">
          </div><!--end event url-->

          <!-- <fieldset> -->
            <!--Category-->
            <!-- <label>Category: </label> -->
            <div>
              <label for="school_workshop_conf_meeting">Category: </label>
              
                <!-- <input type="checkbox" name="school_workshop_conf_meeting" value="school" 
                  <?php //if ($school_workshop_conf_meeting): ?> 
                  checked ="checked" <?php //endif; ?> />School

                  <input type="checkbox" name="school_workshop_conf_meeting" value="workshop" 
                  <?php //if ($school_workshop_conf_meeting): ?> 
                  checked ="checked" <?php //endif; ?> />Workshop

                  <input type="checkbox" name="school_workshop_conf_meeting" value="conference" 
                  <?php //if ($school_workshop_conf_meeting): ?> 
                  checked ="checked" <?php //endif; ?> />Conference

                  <input type="checkbox" name="school_workshop_conf_meeting" value="meeting" 
                  <?php //if ($school_workshop_conf_meeting): ?> 
                  checked ="checked" <?php //endif; ?> />Meeting -->

              <select name="school_workshop_conf_meeting" id="school_workshop_conf_meeting">
                <?php foreach ($setlist as $key => $value): ?>
                <option value="<?php htmlout($value); ?>"
                  <?php
                  if ($school_workshop_conf_meeting == $value) 
                  {
                    echo 'selected';
                   } 
                  ?>><?php htmlout($value); ?></option>
              <?php endforeach; ?>
              </select>
            </div><!--end Category-->
          <!-- </fieldset> -->

          <!-- national/international -->
          <fieldset>
            <div class="label">
              <label for="national_international">National/International</label>
              <!-- <input type="checkbox" name="national_international" value="int" 
                  <?php //if ($national_international): ?> 
                  checked ="checked" <?php //endif; ?> /> Yes  -->
              <select name="national_international" id="nat_int">
                <?php foreach ($enumlists as $enumvalue): ?>
                <option value="<?php htmlout($enumvalue); ?>"
		  <?php 
                    if ($national_international == $enumvalue) 
                    {
                      echo 'selected';
                    }
		?>><?php htmlout($enumvalue); ?></option>
                <?php endforeach; ?>
              </select>
              
            </div>
          </fieldset>
          
          <!--description -->
          <fieldset>
            <div>
              <label for="description">Any other brief information about the event, if you wish to add: </label>
              <input type="text" name="description" id="description" value="<?php htmlout($description); ?>" />
              
            </div><!--end description -->
          </fieldset>
          <fieldset>
            <div class="label">
              <input type="hidden" name="id" value="<?php htmlout($id); ?>" />
              <input type="submit" name="<?php htmlout($action); ?>" class="submit-button" value="<?php htmlout($button); ?>" />
            </div>
          </fieldset>
        </form>
	 <p><a href="../">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  
  </body>
</html>
