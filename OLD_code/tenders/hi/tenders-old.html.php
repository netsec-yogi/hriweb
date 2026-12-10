<?php  
	$path = '/var/www/htdocs/'; 

?>
	<h1 class="people">एक्स्पायर्ड निविदाएं</h1>

	<?php include 'buttons-expired-page.inc.html.php'; ?>

	<div class="table-container-outer">
	<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th>क्र.सं.</th>
						<th>वर्णन</th>
						<!--<th>Issuing Section</th>-->
						<th>जमा करने की नियत तारीख</th>
						<th>निविदा खोलने की तिथि और समय</th>
						<th>निविदा खोलने की विस्तारित तिथि</th>
<!-- uncomment the following line if want to put the pdf file of tenders alongwith one line below in the end -->
				<!---		<th>Details</th>   --->
					</tr>
				</thead>
				
				<tbody>
				
				<?php foreach ($tenders as $tender): ?>
					
					<tr><td></td>

						<!-- description -->
						<td><?php htmlpurifyout($tender['description']); ?></td>

						<!-- issuing section -->
                                                <!--<td>
                                                        <?php //htmlout($tender['tender_category']); ?>                       

                                                </td>-->

						<!-- Due date and time for submission of tenders -->
						<td>
							<?php echo htmlout($tender['sub_date']) . ' at ' . html($tender['sub_time']); ?>
						</td>

						<!-- tender opening date and time -->
						<td>
							<?php echo html($tender['open_date']) . ' at ' . html($tender['open_time']); ?>
						</td>

						<!-- extended date and time -->
						<td>
							<?php 
								if (!empty($tender['ext_date']) AND $tender['ext_date'] != 
'00-00-0000') 
								{
									echo html($tender['ext_date']) . ' at ' . html($tender['ext_time']);
								} 
								else 
								{ 
							?>
							
							-
							<?php } ?>
						</td>

<!---                              <td><a target="_blank"title="PDF file opens in a new tab."  href="<?php htmlout($tender['file_path']); ?>">Download</a></td>   --->


					</tr>
						
					<?php  endforeach; ?>
				
				</tbody>
			</table>

		</div><!--end .table-container-->
	</div><!--end .table-container-outer-->

	<?php include 'buttons-expired-page.inc.html.php'; ?>
	


