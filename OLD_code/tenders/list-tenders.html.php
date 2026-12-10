	<div class="table-container-outer">
	<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>S.No</th>
						<th>Ref. No.</th>
						<th>Description</th>
						<th>Issuing Section</th>
						<th>Due Date for Submission</th>
						<th>Date &amp; Time of Opening</th>
						<th>Extended Date &amp; Time for Submission</th>
						<th>Extended Date of Opening</th>
						<th>Details</th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php foreach ($tenders as $tender): ?>
					
						<tr><td></td>

						<!-- Reference no -->
						<td><?php htmlout($tender['id']); ?></td>

						<!-- description -->
						<td class="description">
							<?php htmlpurifyout($tender['description']); ?>
						</td>
						
						<!-- Tender issuing section -->
                                                <td><?php htmlout($tender['tender_category']); ?></td>
						
						<!-- Due date and time for submission of tenders -->
						<td>
							<?php echo html($tender['sub_date']) . ' at ' . html($tender['sub_time']) . ' hrs'; ?>
						</td>
	
						<!-- tender opening date and time -->
						<td>
							<?php echo html($tender['open_date']) . ' at ' . html($tender['open_time']) . ' hrs'; ?>
						</td>
						
						<!-- Extended submission & opening date and time -->
						<td>
							<?php  
								if (!empty($tender['ext_date']) AND $tender['ext_date'] != '00-00-0000') 
								{
									echo html($tender['ext_sub_date']) . ' at ' . html($tender['ext_sub_time']) . ' hrs';
							?>
						</td><td>
							<?php  
									echo html($tender['ext_date']) . ' at ' . html($tender['ext_time']) . ' hrs';
								} else {
							?>
								-</td><td>-
							<?php	} ?>
						
						</td>

						<!-- tender document to download -->
						<td><a target="_blank"title="PDF file opens in a new tab."  href="<?php 
htmlout($tender['file_path']); ?>">Download</a></td>
					<tr>
						
					<?php endforeach; ?>
				
				</tbody>
			</table>

		</div><!--end .table-container-->
	</div><!--end .table-container-outer-->
	


