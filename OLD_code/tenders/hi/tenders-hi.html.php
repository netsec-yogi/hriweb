
	<h1 class="people">Tenders</h1>
	<div class="table-container-outer">
		<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>क्र.सं.</th>
						<th>संदर्भ संख्या</th>
						<th>वर्णन</th>
						<th>जमा करने की नियत तारीख</th>
						<th>निविदा खोलने की तिथि और समय</th>
						<th>निविदा खोलने की विस्तारित तिथि</th>
						<th>विवरण</th>
					</tr>
				</thead>
				
				<tbody>
				
				<?php 

					foreach ($tenders as $tender): 
					
						echo '<tr><td></td>';

						//Reference no
						echo '<td>';
						htmlout($tender['ref_no']);
						echo '</td>';

						//description
						echo '<td class="description">'; 
						/*htmlout($tender['file_path']); 
						echo '"  title="PDF file - opens in a separate tab."><strong>';*/
						htmlout($tender['description']); 
						echo '</td><td>';
						
						//Due date and time for submission of tenders
						htmlout($tender['sub_date']); 
						echo ' at ';
						htmlout($tender['sub_time']);
						echo ' hrs</td><td>';

						//tender opening date and time
						htmlout($tender['open_date']); 
						echo ' at ';
						htmlout($tender['open_time']);
						echo ' hrs</td><td>';

						if (!empty($tender['ext_date']) AND $tender['ext_date'] != '00-00-0000') 
						{
							htmlout($tender['ext_date']); 
							echo ' at ';
							htmlout($tender['ext_time']);
							echo ' hrs';
						} 
						else 
						{
							echo '-';
						}
						echo '</td><td>';

						//tender document to download
						echo '<a target="_blank" href="'; 
						htmlout($tender['file_path']);
						echo '">Download</a></td><tr>';
						
					endforeach; ?>
				
				</tbody>
			</table>

		</div><!--end .table-container-->
	</div><!--end .table-container-outer-->
	


