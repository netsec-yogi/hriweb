		<div class="accordion_in">	
			<!-- start phy graduate student -->
			<h3><a href="#phy-grad-stu">शैक्षिक आगंतुक</a></h3>
			<div id="phy-grad-stu">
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
								<?php foreach ($phy_gradstudents as $phy_gradstu): ?>
								<tr>
									<!-- Names -->
									<?php 
										echo '<td><a href="/people/Physics/';
										htmlout(trim($phy_gradstu['email']));
										echo '">';
										htmlout(trim($phy_gradstu['name_hi'])); 
									?>
									</a></td>
									<!-- designation -->
                                                                        <td>
                                                                        <?php
                                                                        
htmlpurifyout($phy_gradstu['designation_hi']);
                                                                        ?>
                                                                        </td>

									<!-- email IDs -->
									<td>
										<?php 
											htmlout(trim($phy_gradstu['email']));  
											if (trim($phy_gradstu['email2']) != '' && trim($phy_gradstu['email2']) != '-') 
											{
												echo ', ';
												htmlout(trim($phy_gradstu['email2']));
											}
										?>
									</td>
									<!-- Room No -->
									<td>
										<?php htmlout(trim($phy_gradstu['room_no'])); ?>
									</td>
									<!-- work phone nos -->
									<td>
										<?php 
											if (trim($phy_gradstu['phone_off1']) != '' && (trim($phy_gradstu['phone_off1'])) != 0) 
											{ htmlout(trim($phy_gradstu['phone_off1'])); }

											if (trim($phy_gradstu['phone_off2']) != '' && trim($phy_gradstu['phone_off2']) != '-' && trim($phy_gradstu['phone_off2']) != '0') 
											{
												echo ', ';
												htmlout(trim($phy_gradstu['phone_off2']));
											}
										?>
									</td>
									<!-- residence phone nos -->
									<td>
										<?php  
											htmlout(trim($phy_gradstu['phone_res1']));
											if (trim($phy_gradstu['phone_res2']) != '' && trim($phy_gradstu['phone_res2']) != '-' && trim($phy_gradstu['phone_res2']) != '0') 
											{
												echo ', ';
												htmlout(trim($phy_gradstu['phone_res2']));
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
			<!-- end phy graduate students -->
		</div><!-- end .accordion_in -->
	<!-- </div> --><!-- end .responsive-tabs -->
	</div><!-- end #phy-people -->
</div><!-- end Physics -->
