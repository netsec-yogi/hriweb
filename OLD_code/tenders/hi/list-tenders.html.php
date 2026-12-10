	<div class="table-container-outer">
	<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>क्र.सं.</th>
						<th>संदर्भ संख्या.</th>
						<th>वर्णन</th>
						<th>अनुभाग से जारी किया गया</th>
						<th>जमा करने की नियत तारीख</th>
						<th>निविदा खोलने की तिथि और समय</th>
						<th>जमा करने की विस्तारित तिथि और समय </th>
						<th>निविदा खोलने की विस्तारित तिथि</th>
						<th>विवरण</th>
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
htmlout($tender['file_path']); ?>">डाउनलोड</a></td>
					<tr>
						
					<?php endforeach; ?>
				
				</tbody>
			</table>

		</div><!--end .table-container-->
	</div><!--end .table-container-outer-->
	


