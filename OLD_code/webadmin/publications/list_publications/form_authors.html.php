<?php 
  $pagetitle = 'Add/Edit Authors';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>
    <div class="container">
     <div class="content">
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>
        <p><?php //echo $msg; ?></p>
        <div class="row row-padding group">
          
           <p>Publication Title: <em><?php htmlout($pub_title); ?></em></p>

           <div class="warning-box">
             <ul class="travel_desk">
               <li>Any changes made here will affect the top5 rating of <strong>all authors of HRI</strong> to this publication.</li>
               <li>Please make sure that the collaborators have been informed about this change.</li>
               <li>They also need to edit their 'top 5' rating to this publication.</li>
             </ul>
           </div>

          <form class="editform" action="<?php //htmlout($action); ?>" method="post">
            <fieldset>
              <!-- <legend><?php htmlout($pageTitle); ?></legend> -->
                
    
                <!-- Collaborative authors from HRI -->
                <!-- Multiselect -->
                <div>
                  <p>(Select the names of collabortors whose affiliation is HRI for this publication. You can select multiple names.)</p>
                  <label for="author_hri">Collaborators from HRI: </label>
    
                  <script type="text/javascript">
                    $(document).ready(function(){
                      $(".chosen-select").data("placeholder","Select author names ...").chosen();
                    });
                  </script>
                  
                  <select name="author_hri[]" id="author_hri" class="form-elements chosen-select" multiple data-placeholder="Select author names ...">
                    <?php foreach ($names as $name): ?>
                      
                      <option value="<?php htmlout($name['id']); ?>" 
                      <?php 
                        //split the author_id(s) into separate ones using preg_spilit() and save 
                        $authorid = preg_split("/[\s,]+/", $author_id);
                        foreach ($authorid as $key => $value) 
                        {
                          if ($name['id'] == $value) { echo 'selected'; }
                        }                 
                      ?>
                      ><?php echo $name['author_hri']; ?></option>
                      <?php endforeach; ?>
                  </select><br />
                  Authors of HRI: 
                  <?php  
                    foreach ($authorid as $key => $value) { echo $value . ' '; }
                  ?>
                </div>
    
    
                <!-- Other authors -->
                <div class="label">
                  <label for="author_others">Other Collaborators</label>
                  <input type="text" id="author_others" name="author_others" value="<?php htmlout($other_authors); ?>" />
                </div>
                
                <!-- Discipline/Department of this publication -->
                <div class="label">
                  <label for="discipline[]"> Discipline: </label>
                  <div class="label check-box">
                    <?php foreach ($depts as $discipline): ?>
                      <input type="checkbox" name="discipline[]" 
                          id="discipline<?php htmlout($discipline['discipline_id']) ?>" 
                          value="<?php htmlout($discipline['discipline_id']) ?>" 
                          <?php 
                            if ($discipline['selected']) 
                            {
                              echo "checked";
                            }
                          ?>><label for="discipline<?php htmlout($discipline['discipline_id']) ?>" class="checkbox-label"><?php htmlout($discipline['discipline_name']); ?></label>
                      
                      <?php endforeach; ?>
                    </div>
                  </div><!--end Discipline-->
    
                <!-- Author affiliation in this publication -->
                <div class="label">
                  <label for="author_belong_hri">Is your affiliation stands as HRI for this publication?</label>
                  <div class="label check-box">
                    <input type="radio" name="author_belong_hri" id="yes" value="yes" 
                      <?php if ($author_belong_hri == 'yes'): ?> checked ="checked" <?php endif; ?> /><label for="yes" class="checkbox-label">Yes</label>
                    <input type="radio" name="author_belong_hri" id="no" value="no" 
                      <?php if (!$author_belong_hri == 'no'): ?> checked ="checked" <?php endif; ?> /><label for="no" class="checkbox-label">No</label>
                    </div>
                </div>
              
                <div class="label">
                  <!-- <div class="left"> -->
                  <input type="hidden" name="publication_id" value="<?php htmlout($publication_id); ?>">
                  <input type="hidden" name="id" value="<?php 
                        if ($id != '') { htmlout($id); } 
                        else 
                        {
                          $id = $_POST['id'];
                          htmlout($id);
                        }
                      ?>" />
                  <input type="submit" name="action" value="<?php htmlout($button); ?>" class="submit-button" /></div>
                </div><!--end div -->
              </fieldset>
            </form>
          </div> <!-- end .row.row-padding.group -->
	 <p><a href="/webadmin/">Return to CMS home</a></p>
        </div><!-- end .main -->
    
      </div><!-- end .content -->
    </div><!--End of .container -->
  
    <?php include $path . 'includes/footer-cms2.html.php'; ?>

  </body>
</html>
