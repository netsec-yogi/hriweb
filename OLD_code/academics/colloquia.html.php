<section>
	<h2><?php echo $discipline; ?> Colloquia: </h2>
	<div class="table-container-outer">
			<!-- <div class="table-container-fade"></div> -->
			<div class="table-container">
				<table class="list">
					<thead>
						<tr>
							<th>S.No.</th>
							<th>Title</th>
							<th>Speaker's Name &amp; Affiliation</th>
							<th>Seminar Date or Tentative Time</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							foreach ($colloquia as $col): 
								echo '<tr><td></td>'; 
								//seminar title
								echo '<td>' . html($col['title']) . '</td>';
								//speaker's name & affiliation
								echo '<td><em>' . html($col['speaker']) . '</em>, ' . html($col['affiliation']) . '</td><td>';
								//seminar date or tentative span
								if ($col['day'] != '') 
								{
									htmlout($col['day']);
								} 
								else 
								{
									htmlout($col['span']);
								}
								echo '</td></tr>';
							endforeach; 
						?>
					</tbody>
				</table>
			</div><!-- end .table-container -->
		</div><!-- end .table-container-outer-->
</section>
