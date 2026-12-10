<?php 
  $pagetitle = 'Add new member';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <?php //include '../../includes/nav.html.php'; ?>  
    <div class="container">
      <div id="content" class="row row-padding content group">
    
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>
        <form class="editform" action="?<?php htmlout($action); ?>" method="post">
          <fieldset>
            <div class="row row-padding">
              <!--First Name-->
              <div class="label cols3">
                <label for="first_name" class="label-block">First Name*:</label> 
                <input type="text" name="first_name" id="first_name" class="label-block" value="<?php htmlout($first_name); ?>" />
              </div><!--end First Name-->
              <!--Middle Name-->
              <div class="label cols3">
                <label for="middle_name" class="label-block">Middle Name: </label>
                <input type="text" name="middle_name" id="middle_name" class="label-block" value="<?php htmlout($middle_name); ?>" />
              </div><!--end Middle Name-->
              <!--Last Name-->
              <div class="label cols3 cols3-last">
                <label for="last_name" class="label-block">Last Name*: </label>
                <input type="text" name="last_name" id="last_name" class="label-block" value="<?php htmlout($last_name); ?>" />
              </div><!--end Last Name-->
            </div>

          <!--Gender-->
          <!-- <fieldset> -->
            <div class="label check-box">
              <label for="gender">Gender*: </label>
                <input type="checkbox" name="gender" value="m" <?php if ($gender == 'm'): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Male</label> 
                <input type="checkbox" name="gender" value="f" <?php if ($gender == 'f'): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Female</label>
            </div><!--end Gender-->

          <div class="space15"></div>

          <script type="text/javascript">
              $(document).ready(function(){
                $(".chosen-select").data("placeholder","Select author names ...").chosen();
              });
            </script>

            <!--Designation-->
            <div>
              <label for="designation">Designation*: </label>
              <select name="designation[]" id="designation" class="form-elements chosen-select" multiple data-placeholder="Select (If the member has multiple designations, select all that applies)" >
                <?php foreach ($desigs as $designation): ?>
                <option value="<?php htmlout($designation['designation_id']); ?>"
                  <?php 
                  if ($designation['selected']) 
                  {
                    echo "selected";
                  } 
                ?>><?php htmlout($designation['designation_name']); ?></option>

                <?php endforeach; ?>
              </select>

            </div><!--end Designation-->

          <div class="space15"></div>
            <!--Discipline-->
            <div>
              <label for="discipline">Discipline*: </label>
              <select name="discipline[]" id="discipline" class="form-elements chosen-select" multiple data-placeholder="Select ...">
                <?php foreach ($depts as $discipline): ?>
                <option value="<?php htmlout($discipline['discipline_id']); ?>"
                  <?php  
                    if ($discipline['selected']) 
                    {
                      echo 'selected';
                    }
                  ?>><?php htmlout($discipline['discipline_name']); ?></option>
                <?php endforeach; ?>
              </select>

            </div><!--end Discipline-->

          <div class="space15"></div>

          <div>
            <label for="subgp">Mathematics/Physics Subgroup</label>
            <select name="subgp[]" id="subgp" class="form-elements chosen-select" multiple data-placeholder="Select the sugroup...">
              <?php foreach ($subgps as $subgp): ?>
              <option value="<?php htmlout($subgp['subgp_id']) ?>"
                <?php 
                  if ($subgp['selected']) 
                  {
                    echo 'selected';
                  }
                ?>><?php htmlout($subgp['subgp_name']) ?></option>

              <?php endforeach; ?>
            </select>
          </div>

          <div class="space15"></div>

          <div class="row row-padding">
            <!--email-->
            <div class="label feature-col">
              <label for="email" class="label-block">Email*: </label>
              <input type="text" name="email" id="email" class="label-block" value="<?php htmlout($email); ?>">
            </div><!--end email-->
            <!--email2-->
            <div class="label feature-col feature-col-last">
              <label for="email2" class="label-block">Other work Email (in case, having more than one official email): </label>
              <input type="text" name="email2" id="email2" class="label-block" value="<?php htmlout($email2); ?>">
            </div><!--end email2-->
          </div>
  
          <div class="space15"></div>

          <div class="row row-padding">
            <!--Room No.-->
            <div class="label feature feature-col">
              <label for="room_no" class="label-block">Room No.*: </label>
              <input type="text" name="room_no" id="room_no" class="label-block" value="<?php htmlout($room_no); ?>">
            </div><!--end Room No.-->
            <!--fax -->
            <div class="label feature feature-col feature-col-last">
              <label for="fax" class="label-block">Fax No.: </label>
              <input type="text" name="fax" id="fax" class="label-block" value="<?php htmlout($fax); ?>" />
            </div><!--end fax -->
          </div>

          <div class="space15"></div>

          <div class="row row-padding">
            <!--Phone Office-->
            <!--phone_off1-->
            <div class="label feature feature-col">
              <label for="phone_off1" class="label-block">Phone No. (Office)*: </label>
              <input type="text" name="phone_off1" id="phone_off1" class="label-block" value="<?php htmlout($phone_off1); ?>">
            </div><!--end phone_off1-->
            <!--phone_off2-->
            <div class="label feature feature-col feature-col-last">
              <label for="phone_off2" class="label-block">Alternate Phone No. (Office), if any: </label>
                <input type="text" name="phone_off2" id="phone_off2" class="label-block" value="<?php htmlout($phone_off2); ?>">
            </div><!--end phone_off2-->
	  <!--end Phone Office-->
          </div>

          <div class="space15"></div>

          <div class="row row-padding">
            <!--Phone Residence-->
            <!--phone_res1-->
            <div class="label feature feature-col">
              <label for="phone_res1" class="label-block">Phone No. (Res)*: </label>
              <input type="text" name="phone_res1" id="phone_res1" class="label-block" value="<?php htmlout($phone_res1); ?>">
            </div><!--end phone_res1-->
            <!--phone_res2-->
            <div class="label feature feature-col feature-col-last">
              <label for="phone_res2" class="label-block">Alternate Phone No. (Res), if any: </label>
                <input type="text" name="phone_res2" id="phone_res2" class="label-block" value="<?php htmlout($phone_res2); ?>">
            </div><!--end phone_res2-->
	    <!--end Phone Residence-->
          </div>
          
          <div class="space15"></div>

          <!--Present Status-->
          <div class="label">
            <label for="present_status">Status*: </label>
              <select name="mem_status" id="mem_status">
                <option value="">select</option>

                <?php foreach ($state as $status): ?>

                <option value="<?php htmlout($status['mem_status_id']); ?>"
                <?php
                  if ($status['mem_status_id'] == $mem_status_id) 
                  {
                    echo 'selected';
                   } 
                ?>><?php htmlout($status['present_status']); ?></option>
 
                <?php endforeach; ?>
              </select>
            
          </div><!--end Present Status-->
          <!--Personal Webpage-->
          <fieldset>
            <div class="label check-box">
             <label for="personal_site">Do you have your personal webpage?*: </label>
                <input type="checkbox" name="personal_site" value="yes" <?php if ($personal_site): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Yes</label>
                <input type="checkbox" name="personal_site" value="no" <?php if (!$personal_site): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">No</label>
              
            </div>
          </fieldset><!--end Personal Webpage-->
          <!--Area of Research-->
          <div class="label">
            <label for="research_area">Area of Work: </label>
            <input type="text" name="research_area" id="research_area" value="<?php htmlout($research_area); ?>">
          </div><!--end Area of Interest-->
          <!--Area of Interest-->
          <div class="label">
            <label for="interest_area">Area of Interest: </label>
            <input type="text" name="interest_area" id="interest_area" value="<?php htmlout($interest_area); ?>">
          </div><!--end Area of Interest-->
          
          <div class="label">
            <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">

          </div><!--end div -->
        </form>
	<p><a href="/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
