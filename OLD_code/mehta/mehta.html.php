<h1 class="people">HRI Girdharilal Mehta Lectures</h1>
<section>
  <div class="table-container-outer">
    <!-- <div class="table-container-fade"></div> -->
    <div class="table-container">
      <table class="list">
	<thead>
	  <tr>
	    <th>S.No.</th>
	    <th>Title of Girdharilal Mehta Lecture</th>
	    <th>Speaker's Name &amp; Affiliation</th>
	    <th>Year</th>
	  </tr>
	</thead>
	<tbody>
	  <?php 
	     foreach ($hri_mehta_lectures as $hri_mehta_lecture): 
	     echo '<tr><td></td><td>'; 
	     htmlout($hri_mehta_lecture['title']);
	     echo '</td><td><strong>';
	     htmlout($hri_mehta_lecture['speaker']); 
	     echo '</strong><br />';
	     htmlout($hri_mehta_lecture['affiliation']);
	     echo '</td><td class="date">';
	     if ($hri_mehta_lecture['day'] != '') 
	     {
	       htmlout($hri_mehta_lecture['day']);
	     } 
	     else 
	     {
	       htmlout($hri_mehta_lecture['tentative_year']);
	     }
	     echo '</td></tr>';
	     endforeach; 
	     ?>
	</tbody>
      </table>
    </div><!-- end .table-container -->
</dvi><!-- end .table-container-outer-->
</section>
