<?php 
  $pagetitle = 'Add member';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
      <div class="main">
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
              <label>Gender*: </label>
                <input type="checkbox" name="gender" value="m" <?php if ($gender == 'm'): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Male</label> 
                <input type="checkbox" name="gender" value="f" <?php if ($gender == 'f'): ?> 
                  checked ="checked" <?php endif; ?> /><label class="checkbox-label">Female</label>
              
              
            </div>
          <!-- </fieldset> --><!--end Gender-->
          <div class="space15"></div>
          <script type="text/javascript">
              $(document).ready(function(){
                $(".chosen-select").data("placeholder","Select ...").chosen();
              });
            </script>

          <!-- <fieldset> -->
            <!--Designation-->
            <!-- <legend>Designation: </legend> -->
            <!-- <div>
              <label for="current_designation">Designation*: </label>
              <select name="current_desigs[]" id="current_designation" class="form-elements chosen-select" multiple data-placeholder="Select (If the member has multiple designations, select all that applies)" >
                <?php //foreach ($current_desigs as $current_designation): ?>
                <option value="<?php //htmlout($current_designation['current_desig_id']); ?>"
                  <?php 
                  /*if ($current_designation['selected']) 
                  {
                    echo "selected";
                  } */
                ?>><?php //htmlout($current_designation['current_designation_name']); ?></option>

                <?php //endforeach; ?>
              </select>
            </div> --><!--end Designation-->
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
          
          <!-- Subgroups -->
          <div>
            <label for="subgp">Mathematics/Physics Subgroup:</label>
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
          </div><!-- end Subgroups -->

          <div class="space15"></div>

          <!-- current email of the adjunct faculty -->
          <div class="clearfix">
            <label for="email">Email (only ONE active offcial email)*:</label>
            <input type="email" name="email" id="email" value="<?php htmlout($email); ?>" />
          </div>
          <!--  end email -->

          <!--Area of Research-->
          <div class="label">
            <label for="research_area">Area of Work: </label>
            <input type="text" name="research_area" id="research_area" value="<?php htmlout($research_area); ?>">
          </div><!--end Area of Research-->
          
          <!--Area of Interest-->
          <div class="label">
            <label for="interest_area">Area of Interest: </label>
            <input type="text" name="interest_area" id="interest_area" value="<?php htmlout($interest_area); ?>">
          </div><!--end Area of Interest-->
          
          <!-- official url -->
          <div>
            <label for="url_adjunct_fac">Official URL (if any):</label>
            <input type="url" name="url_adjunct_fac" id="url_adjunct_fac" value="<?php htmlout($url_adjunct_fac); ?>" />
          </div>
          <!-- end url -->

          <div class="space15"></div>
          
          <fieldset>
            <div class="row row-padding">
              <p class="text-bold">Duration: </p>
              <div class="feature-col">
                <div class="label">
                  <label for="start_year" class="label-block">From: </label>
                  <input type="number" name="start_year" id="start_year" min="1970" max="<?php date_default_timezone_set('Asia/Kolkata'); echo date("Y"); ?>" class="label-block" value="<?php htmlout($start_year); ?>">
                </div>
              </div> <!-- end.feature-col -->
              <div class="feature-col feature-col-last">
                <div class="label">
                  <label for="till_year" class="label-block">To: </label>
                  <input type="number" name="till_year" id="till_year" min="1971" max="" class="label-block" value="<?php htmlout($till_year); ?>">
                </div>
              </div> <!-- end.feature-col.feature-col-last -->
            </div> <!-- end .row.row-padding -->
          </fieldset>

          <!--Present Status-->
          <div class="label">
            <label for="mem_status">Status*: </label>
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
            <!-- <div class="left"> -->
            <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            <input type="hidden" name="mem_status_id" value="<?php htmlout($mem_status_id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"><!-- </div> -->

            <!--<div class="right">
              <a href="http://localhost:8888/HRI-official/test2/people/<?php //htmlout($discipline['discipline_name']); ?>/<?php //htmlout($email); ?>"><button><?php //htmlout($button2); ?></button></a>
              <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            </div>-->
          </div><!--end div -->
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!-- <div class="foot">
    <footer>
      <div class="update"> 
      <?php //include '../../includes/inc/update.inc.php'; ?>
        </div> -->

      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
