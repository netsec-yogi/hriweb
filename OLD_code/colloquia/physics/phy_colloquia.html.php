<h1 class="people">List of Physics Colloquia</h1>
<section>
	<div class="table-container-outer">
		<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>S.No.</th>
						<th>Title of the talk</th>
						<th>Speaker's Name &amp; Affiliation</th>
						<th>Date</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						foreach ($phy_colloquia as $phy_colloquium): 
							echo '<tr><td></td><td>'; 
							htmlout($phy_colloquium['title']);
							echo '</td><td><strong>';
							htmlout($phy_colloquium['speaker']); 
							echo '</strong><br />';
							htmlout($phy_colloquium['affiliation']);
							echo '</td><td>';
							if ($phy_colloquium['day'] != '') 
							{
								htmlout($phy_colloquium['day']);
							} 
							else 
							{
								htmlout($phy_colloquium['span']);
							}
							echo '</td></tr>';
						endforeach; 
					?>
				</tbody>
			</table>
		</div><!-- end .table-container -->
	</dvi><!-- end .table-container-outer-->
</section>