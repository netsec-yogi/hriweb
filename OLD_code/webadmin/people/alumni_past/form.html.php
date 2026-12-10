<?php 
  $pagetitle = "Add member";
   include $path . 'includes/head-admin-responsive.html.php';
?>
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
          </fieldset>
          <!--Gender-->
          <!-- <fieldset> -->
            <div class="label check-box">
              <label for="gender">Gender*: </label>
                <input type="checkbox" name="gender" value="m" <?php if ($gender == 'm'): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Male</label> 
                <input type="checkbox" name="gender" value="f" <?php if ($gender == 'f'): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Female</label>
              
              
            </div>
          <!-- </fieldset> --><!--end Gender-->
          <div class="space15"></div>
          <script type="text/javascript">
              $(document).ready(function(){
                $(".chosen-select").data("placeholder","Select author names ...").chosen();
              });
            </script>

          <!-- <fieldset> -->
            <!--Designation-->
            <!-- <legend>Designation: </legend> -->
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
          <!-- </fieldset> -->
          <div class="space15"></div>
          <!-- <fieldset> -->
            <!--Discipline-->
            <!-- <legend>Discipline: </legend> -->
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
          <!-- </fieldset> -->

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
            <p>Duration: </p>
            <div class="feature-col">
              <div class="label">
                <label for="start_year" class="label-block">From: </label>
                <input type="number" name="start_year" size="4" min="1970" max="
			<?php 
				date_default_timezone_set('Asia/Kolkata'); 
				echo date("Y"); 
			?>" class="label-block" value="<?php htmlout($start_year); ?>" />
              </div>
            </div> <!-- end.feature-col -->
            <div class="feature-col feature-col-last">
              <div class="label">
                <label for="till_year" class="label-block">To: </label>
                <input type="number" name="till_year" size="4" min="1998" max="
			<?php 
				date_default_timezone_set('Asia/Kolkata'); 
				echo date("Y"); 
			?>" class="label-block" value="<?php htmlout($till_year); ?>" />
              </div>
            </div> <!-- end.feature-col.feature-col-last -->
          </div> <!-- end .row.row-padding -->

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
         
          <div class="label">
            <input type="hidden" name="id" value="<?php
                htmlout($id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"><!-- </div> -->
          </div><!--end div -->

        </form>
	<p><a href="/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
