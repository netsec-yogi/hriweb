<h1 class="people">HRI Colloquia</h1>
<section>
	<div class="table-container-outer">
		<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>S.No.</th>
						<th>Title </th>
						<th>Speaker's Name &amp; Affiliation</th>
						<th>Year</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						foreach ($hri_colloquia as $hri_colloquium): 
							echo '<tr><td></td><td>'; 
							htmlout($hri_colloquium['title']);
							echo '</td><td><strong>';
							htmlout($hri_colloquium['speaker']); 
							echo '</strong><br />';
							htmlout($hri_colloquium['affiliation']);
							echo '</td><td class="date">';
							if ($hri_colloquium['day'] != '') 
							{
								htmlout($hri_colloquium['day']);
							} 
							else 
							{
								htmlout($hri_colloquium['tentative_year']);
							}
							echo '</td></tr>';
						endforeach; 
					?>
				</tbody>
			</table>
		</div><!-- end .table-container -->
	</dvi><!-- end .table-container-outer-->
</section>