<?php 
  $pagetitle = 'Add Publication';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>
    <div class="container">
     <div class="content">
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>

        <p><?php //echo $msg; ?></p>
        <div class="row row-padding group">

          <form class="editform"action="?<?php htmlout($action); ?>" method="post">
            <!--<fieldset>-->
                <!-- Title of Publication -->
                <div>
                  <label for="pub_title">Title of the publication: </label>
                  <input type="text" name="pub_title" value="<?php htmlout($pub_title); ?>" required />
                </div>
    
                <!-- Collaborative authors from HRI -->
                <!-- Multiselect -->
                <div>
                  <p class="error-box">
			Select the names of collabortors whose affiliation is HRI for this publication INCLUDING YOUR NAME. 
			You can select multiple names.
		  </p>
                  <label for="author_hri">Collaborators from HRI: </label>
    
                  <script type="text/javascript">
                    $(document).ready(function(){
                      $(".chosen-select").data("placeholder","Select author names ...").chosen();
                    });
                  </script>
                  
                  <select name="author_hri[]" id="author_hri" class="form-elements chosen-select" multiple data-placeholder="Select author names ...">
                    <!-- <option value="[0] => 0">Select</option> -->
                    <!-- List of all academic members -->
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
    
                <!-- Year of Publication -->
                <div class="label">
                  <label for="pub_year">Year of Publication (YYYY): </label>
                  
                  <input type="text" id="pub_year" name="pub_year" size="4" value="<?php htmlout($pub_year); ?>" /> 
                  <!-- <input type="number" id="pub_year" name="pub_year" size="4" min="1970" max="
                          <?php 
                            //date_default_timezone_set('Asia/Kolkata');
                            //echo date("Y"); ?>" value="<?php htmlout($pub_year); ?>" /> -->
                </div>
    
                <!-- Preprint/To appear/Published -->
                <div class="label">
                  <label for="preprint_pub">Preprint or Published?</label>
                  <select name="preprint_pub" id="preprint_pub" class="label class="label"">
                    <!-- <option value="">Select</option> -->
                    <option value="preprint" 
                      <?php if ($preprint_pub == 'preprint') { echo 'selected'; } ?>
                    >Preprint</option>
                    <option value="to appear"
                      <?php if ($preprint_pub == 'to appear') { echo 'selected'; } ?>
                    >To appear</option>
                    <option value="published"
                      <?php if ($preprint_pub == 'published') { echo 'selected'; } ?>
                    >Published</option>
                  </select>
                </div>
    
                <!-- Journonal/Conf. Proceedings/Books -->
                <div class="label">
                  <label>Category</label>
                  <select name="journal_book_conf_proc" id="journal_book_conf_proc" class="label class="label"">
                    <option value="journal"
                      <?php if ($journal_book_conf_proc == 'journnal') { echo 'selected'; } ?>
                    >Journnal</option>
                    <option value="conference proceedings"
                      <?php if ($journal_book_conf_proc == 'conference proceedings') { echo 'selected'; } ?>
                    >Conference Proceedings</option>
                    <option value="books"
                      <?php if ($journal_book_conf_proc == 'books') { echo 'selected'; } ?>
                    >Books</option>
                  </select>
                </div>
    
                <!-- arXiv id --> 
                <div class="label class="label"">
                  <label for="arxiv_id">arXiv id: </label>
                  <input type="text" id="arxiv_id" name="arxiv_id" value="<?php htmlout($arxiv_id); ?>" />
                </div>
                
                <!-- arXiv Link -->
                <div class="label class="label"">
                  <label for="arxiv_url">arXiv URL (if any): </label>
                  <input type="text" name="arxiv_url" id="arxiv_url" 
                    value="<?php htmlout($arxiv_url); ?>" />
                </div>
                
                <!-- Name of Journal -->
                <div class="label class="label"">
                  <label for="journal_name">Name of the Journal: </label>
                  <input type="text" name="journal_name" id="journal_name" 
                    value="<?php htmlout($journal_name); ?>" />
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
                
                <!-- Link -->
                <div class="label">
                  <label for="link_url">Link URL: </label>
                  <input type="text" name="link_url" id="link_url" 
                    value="<?php htmlout($link_url); ?>" />
                </div>
    
                <!-- Top5 -->
                <div class="label">
                  <label for="top5">Rate your publication in the list of your 'top 5'; else leave '0'</label>
                  <select name="Top5" id="Top5">
                    <option value=0
                      <?php if ($Top5 == 0) { echo 'selected';} ?>
                    >0</option>
                    <option value=1
                      <?php if ($Top5 == 1) { echo 'selected';} ?>
                    >1</option>
                    <option value=2
                      <?php if ($Top5 == 2) { echo 'selected';} ?>
                    >2</option>
                    <option value=3
                      <?php if ($Top5 == 3) { echo 'selected';} ?>
                    >3</option>
                    <option value=4
                      <?php if ($Top5 == 4) { echo 'selected';} ?>
                    >4</option>
                    <option value=5
                      <?php if ($Top5 == 5) { echo 'selected';} ?>
                    >5</option>
                  </select>
                </div>
    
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
              <!--</fieldset>-->
            </form>
          </div> <!-- end .row.row-padding.group -->
	 <p><a href="/webadmin/">Return to CMS home</a></p>
        </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
      <?php include $path . 'includes/footer-cms2.html.php'; ?>

  </body>
</html>
