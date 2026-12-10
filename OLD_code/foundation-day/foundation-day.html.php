
<section>
	<div class="table-container-outer">
		<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>S.No.</th>
						<th>Title of Foundation Day Lecture</th>
						<th>Speaker's Name &amp; Affiliation</th>
						<th>Year</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						foreach ($hri_foundation_day_lectures as $hri_foundation_day_lecture): 
							echo '<tr><td></td><td>'; 
							htmlout($hri_foundation_day_lecture['title']);
							echo '</td><td><strong>';
							htmlout($hri_foundation_day_lecture['speaker']); 
							echo '</strong><br />';
							htmlout($hri_foundation_day_lecture['affiliation']);
							echo '</td><td class="date">';
							if ($hri_foundation_day_lecture['day'] != '') 
							{
								htmlout($hri_foundation_day_lecture['day']);
							} 
							else 
							{
								htmlout($hri_foundation_day_lecture['tentative_year']);
							}
							echo '</td></tr>';
						endforeach; 
					?>
				</tbody>
			</table>
		</div><!-- end .table-container -->
	</dvi><!-- end .table-container-outer-->
</section>