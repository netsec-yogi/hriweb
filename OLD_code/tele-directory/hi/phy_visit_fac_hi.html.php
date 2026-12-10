<div class="accordion_in">
	<!-- start physics visiting fac -->
	<h3>अतिथि संकाय</h3>
	<div>
		<div class="table-container-outer">
			<div class="table-container">
				<table class="tele-directory">
					<thead>
						<tr>
							<th class="name">नाम</th>
							<th>पदनाम</th>
							<th>ईमेल</th>
							<th>कक्ष संख्या</th>
							<th>फोन: कार्यालय</th>
							<th>फोन: निवास</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($phy_visit_faculty as $phy_visit_fac): ?>
						<tr>
							<!-- Names -->
							<?php 
								echo '<td><a href="/people/Physics/';
								htmlout(trim($phy_visit_fac['email']));
								echo '">';
								htmlout(trim($phy_visit_fac['name_hi'])); 
							?>
							</a></td>
							<!-- designation -->
                                                                        <td>
                                                                        <?php
                                                                        
htmlpurifyout($phy_visit_fac['designation_hi']);
                                                                        ?>
                                                                        </td>

							<!-- email IDs -->
							<td>
								<?php 
									htmlout(trim($phy_visit_fac['email']));  
									if (trim($phy_visit_fac['email2']) != '' && trim($phy_visit_fac['email2']) != '-') 
									{
										echo ', ';
										htmlout(trim($phy_visit_fac['email2']));
									}
								?>
							</td>
							<!-- Room No -->
							<td>
								<?php htmlout(trim($phy_visit_fac['room_no'])); ?>
							</td>
							<!-- work phone nos -->
							<td>
								<?php 
									htmlout(trim($phy_visit_fac['phone_off1'])); 
									if (trim($phy_visit_fac['phone_off2']) != '' && trim($phy_visit_fac['phone_off2']) != '-' && trim($phy_visit_fac['phone_off2']) != '0') 
									{
										echo ', ';
										htmlout(trim($phy_visit_fac['phone_off2']));
									}
								?>
							</td>
							<!-- residence phone nos -->
							<td>
								<?php  
									htmlout(trim($phy_visit_fac['phone_res1']));
									if (trim($phy_visit_fac['phone_res2']) != '' && trim($phy_visit_fac['phone_res2']) != '-' && trim($phy_visit_fac['phone_res2']) != '0') 
									{
										echo ', ';
										htmlout(trim($phy_visit_fac['phone_res2']));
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
	<!-- end physics visiting fac -->
</div><!-- end .accordion_in -->
