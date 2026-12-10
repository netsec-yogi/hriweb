<h1 class="people">Harish-Chandra Lectures</h1>
<section>
  <div class="table-container-outer">
    <!-- <div class="table-container-fade"></div> -->
    <div class="table-container">
      <table class="list">
	<thead>
	  <tr>
	    <th>S.No.</th>
	    <th>Title of Harish-Chandra Lecture</th>
	    <th>Speaker's Name &amp; Affiliation</th>
	    <th>Year</th>
	  </tr>
	</thead>
	<tbody>
	  <?php 
	     foreach ($hri_harish_chandra_lectures as 
$hri_harish_chandra_lecture): 
	     echo '<tr><td></td><td>'; 
	     htmlpurifyout($hri_harish_chandra_lecture['title']);
	     echo '</td><td><strong>';
	     htmlout($hri_harish_chandra_lecture['speaker']); 
	     echo '</strong><br />';
	     htmlout($hri_harish_chandra_lecture['affiliation']);
	     echo '</td><td class="date">';
	     if ($hri_harish_chandra_lecture['day'] != '') 
	     {
  	       htmlout($hri_harish_chandra_lecture['day']);
	     } 
	     else 
	     {
	       htmlout($hri_harish_chandra_lecture['tentative_year']);
	     }
	     echo '</td></tr>';
	     endforeach; 
	     ?>
	</tbody>
      </table>
    </div><!-- end .table-container -->
</dvi><!-- end .table-container-outer-->
</section>
