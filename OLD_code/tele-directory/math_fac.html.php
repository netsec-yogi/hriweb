<div class="responsive-tabs">	
	<h2>Mathematics</h2>
	<div>
		<div id="math-people">
			<div class="accordion_in">
		<!-- <div class="responsive-tabs">	 -->
			<!-- start mathfac -->
			<h3><a href="#math-fac">Faculty</a></h3>
			<div id="math-fac">
				<div class="table-container-outer">
					<div class="table-container">
						<table class="tele-directory">
							<thead>
								<tr>
									<th class="name">Name</th>
									<th>Designation</th>
									<th>Email</th>
									<th>Room No.</th>
									<th>Phone Office</th>
									<th>Phone Residence</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($math_faculty as $math_fac): ?>
								<tr>
									<!-- Names -->
									<?php 
										echo '<td><a href="/people/Mathematics/';
										htmlout(trim($math_fac['email']));
										echo '">';
										htmlout(trim($math_fac['name'])); 
									?>
									</a></td>
									<!-- designation -->
									<td>
										<?php htmlout($math_fac['designation']); ?>
									</td>
									<!-- email IDs -->
									<td>
									<?php 
										htmlout(trim($math_fac['email']));  
										if (trim($math_fac['email2']) != '' && trim($math_fac['email2']) != '-') 
										{
											echo ', ';
											htmlout(trim($math_fac['email2']));
										}
									?>
								</td>
								<!-- Room No -->
								<td>
									<?php htmlout(trim($math_fac['room_no'])); ?>
								</td>
								<!-- work phone nos -->
								<td>
									<?php 
										htmlout(trim($math_fac['phone_off1'])); 
										if (trim($math_fac['phone_off2']) != '' && trim($math_fac['phone_off2']) != '-' && trim($math_fac['phone_off2']) != '--' && trim($math_fac['phone_off2']) != '0') 
										{
											echo ', ';
											htmlout(trim($math_fac['phone_off2']));
										}
									?>
								</td>
								<!-- residence phone nos -->
								<td>
									<?php  
										htmlout(trim($math_fac['phone_res1']));
										if (trim($math_fac['phone_res2']) != '' && trim($math_fac['phone_res2']) != '-' && trim($math_fac['phone_res2']) != '0') 
										{
											echo ', ';
											htmlout(trim($math_fac['phone_res2']));
										}
									?>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<!-- end mathfac -->
	</div><!-- end .accordion_in -->
