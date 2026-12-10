<section>
	<h2>Seminars: </h2>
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
							foreach ($seminars as $seminar): 
								echo '<tr><td></td>'; 
								//seminar title
								echo '<td>' . htmlpurify($seminar['title']) . '</td>';
								//speaker's name & affiliation
								echo '<td><em>' . htmlpurify($seminar['speaker']) . '</em>, ' . html($seminar['affiliation']) . '</td><td>';
								//seminar date or tentative span
								if ($seminar['day'] != '') 
								{
									htmlout($seminar['day']);
								} 
								else 
								{
									htmlout($seminar['span']);
								}
								echo '</td></tr>';
							endforeach; 
						?>
					</tbody>
				</table>
			</div><!-- end .table-container -->
		</div><!-- end .table-container-outer-->
</section>
