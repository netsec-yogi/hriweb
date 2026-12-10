<?php 
  $pagetitle = 'Add/Edit Talk:';
  include $path . 'includes/head-admin-responsive.html.php';
?>

<div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
       
        <h1 class="people"><?php htmlout($pageTitle); ?></h1> 
	
	<div class="error-box">
            <ul class="travel_desk">
              <li>
                Before adding/editing the details of the talk, please check whether the speaker of this talk and his affiliation are 
		available in the dropdowns. If yes, continue adding the talk. Else,
              </li>
              <li>
                Click <a href="/webadmin/speakers/">here </a>to add the name of the speaker.
              </li>
              <li>
                click <a href="/webadmin/affiliation/">here </a>to add affiliation.
              </li>
            </ul>
          </div>        

        <form class="editform" action="?<?php htmlout($action); ?>" method="post">
          <fieldsset>
            <!--talk title-->
            <div class="label">
              <label for="talk_title">Talk Title*: </label>
              <input type="text" name="talk_title" id="talk_title" value="<?php htmlout($talk_title); ?>" title="This field is mandatory; don't try to leave simple white spaces here!" required />
            </div><!--end talk title-->
            <div class="label">
              <label for="talk_title_hi">Talk Title in Hindi*: </label>
              <input type="text" name="talk_title_hi" id="talk_title_hi" value="<?php htmlout($talk_title_hi); ?>" />
            </div><!--end talk title-->
          </fieldset>
          
          <fieldset>
            <!--Name of the speaker-->
            <!-- select the name if already exists -->
            <div>
              <p class="msg">Select the name of the speaker from the drop down menu. <em>You can type first few letters to find out the name quickly.</em></p>
            </div>
                     
            <div class="label">
              <label for="speaker_name">Name of the speaker*: </label>
              <select name="speaker_name" id="speaker_name">
                <option value="0">Select...</option>
                <?php foreach ($speakers as $speaker): ?>
                <option value="<?php htmlout($speaker['speaker_id']); ?>" 
                  <?php 
                    if ($speaker['speaker_id'] == $speaker_id) { echo 'selected'; }
                  ?>><?php htmlout($speaker['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </fieldset>
                    
          <fieldset>
            <!-- affiliation -->
            <script type="text/javascript">
              $(document).ready(function(){
                $(".chosen-select").data("placeholder","Select author names ...").chosen();
              });
            </script>
            
            <!-- select affiliation if already exists -->
            <div>
              <label for="affiliation_name">Speaker's Affiliation*: </label>
              <select name="affiliation_name[]" id="affiliation_name" class="form-elements chosen-select" multiple data-placeholder="Select.. (If the speaker has multiple affiliation, select all)" >
                <?php foreach ($affiliations as $affiliation): ?>
                <option value="<?php htmlout($affiliation['aff_id']); ?>" 
                  <?php  
                    //since multiple aff_ids are separated by a comma(as defined in query), spilit the string
                    $affid = preg_split("/,/", $aff_id);

                    foreach ($affid as $key => $value) 
                    {
                      if (isset($affiliation['selected']) and ($affiliation['selected'] == $value)) 
                      { 
                        echo 'selected'; 
                      } 
                    }
                  ?>><?php htmlout($affiliation['affiliation_name']); ?></option>
                <?php endforeach; ?> 
              </select>
            </div>
          </fieldset>

          <!-- department of the speaker -->
          <!--Discipline-->
          <fieldset>
            <label>Discipline (of the speaker): </label>
            <div class="label">
              <?php foreach ($depts as $discipline): ?>
              
                <input type="checkbox" name="discipline[]" 
                  id="discipline<?php htmlout($discipline['discipline_id']); ?>" 
                  value="<?php htmlout($discipline['discipline_id']); ?>" 
                  <?php 
                    if ($discipline['selected']) 
                    {
                      echo "checked";
                    }
                  ?>>
                <label for="discipline<?php htmlout($discipline['discipline_id']); ?>" class="checkbox-label">
                  <?php htmlout($discipline['discipline_name']); ?>
                </label>
              <?php endforeach; ?>
            </div><!--end Discipline-->
          </fieldset>

          <fieldset>          
            <!-- subgroup of the speaker (if needed) -->
            <div>
              <label>Subgroup(s) which holds this event: </label>
              
              <select name="subgp[]" id="subgp" class="form-elements chosen-select" multiple data-placeholder="Select the subgroup(s) of the talk (leave blank for HRI Colloquium)...">
                <?php foreach ($subgps as $subgp): ?>
                  <option value="<?php echo $subgp['subgp_id']; ?>" 
                    <?php
                    if ($subgp['subgp_id'] == $subgp_id) 
                    {
                      echo 'selected';
                     } 
                  ?>
                  ><?php htmlout($subgp['subgp_name']); ?></option>
                <?php endforeach; ?>
              </select>
            
            </div><!--end subgroups-->
          </fieldset>

          <fieldset>
            <!--date-->
            <div class="label">
              <label for="date">Date** (either date or tentative year): </label>
              <input type="date" name="day" id="date" value="<?php echo htmlout($day); ?>" />
            </div><!--end ending date-->
            
            <!-- time -->
            <div class="label">
              <label for="talk_time">Time: </label>
              <input type="time" name="talk_time" id="time" value="<?php htmlout($talk_time); ?>" />
            </div><!--end ending time-->
            
            <!--continuing start and end dates-->
            <div>
              <p class="msg">
                If the date is NOT available (while entering past events), enter the tentative year here
              </p>
            </div>
            
            <div class="label">
              <label for="tentative_year">Tentative Year**:</label>
              <input type="number" name="tentative_year" min="1993" max="<?php htmlout(date('Y'));  ?>" value="<?php htmlout($tentative_year); ?>" />
            </div>
            <!-- tentative year -->
          </fieldset>
          
          <fieldset>
            <div class="label">
              <input type="hidden" name="id" value="<?php htmlout($id); ?>" />
              <input type="hidden" name="talk_category_id" value="<?php htmlout($talk_category_id); ?>" />
              <input type="submit" name="<?php htmlout($action); ?>" class="submit-button" value="<?php htmlout($button); ?>" />
            </div>
          </fieldset>
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  
  </body>
</html>
