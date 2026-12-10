		<div class="accordion_in">
		<!-- start math graduate students -->
			<h3><a href="#math-grad-stu">शैक्षिक आगंतुक</a></h3>
			<div id="math-grad-stu">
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
								<?php foreach ($math_gradstudents as $math_gradstu): ?>
								<tr>
									<!-- Names -->
									<?php 
										echo '<td><a href="/people/Mathematics/';
										htmlout(trim($math_gradstu['email']));
										echo '">';
										htmlout(trim($math_gradstu['name_hi'])); 
									?>
									</a></td>
									 <!-- designation -->
                                                                        <td>
                                                                        <?php 
                                                                        
htmlpurifyout($math_gradstu['designation_hi']);
                                                                        ?>
                                                                        </td>
									<!-- email IDs -->
									<td>
										<?php 
											htmlout(trim($math_gradstu['email']));  
											if (trim($math_gradstu['email2']) != '' && trim($math_gradstu['email2']) != '-') 
											{
												echo ', ';
												htmlout(trim($math_gradstu['email2']));
											}
										?>
									</td>
									<!-- Room No -->
									<td>
										<?php htmlout(trim($math_gradstu['room_no'])); ?>
									</td>
									<!-- work phone nos -->
									<td>
										<?php 
											if ((trim($math_gradstu['phone_off1'])) != '' && (trim($math_gradstu['phone_off1'])) != '0') 
											{ htmlout(trim($math_gradstu['phone_off1'])); }
											
											if (trim($math_gradstu['phone_off2']) != '' && trim($math_gradstu['phone_off2']) != '-' && trim($math_gradstu['phone_off2']) != '0') 
											{
												echo ', ';
												htmlout(trim($math_gradstu['phone_off2']));
											}
										?>
									</td>
									<!-- residence phone nos -->
									<td>
										<?php  
											htmlout(trim($math_gradstu['phone_res1']));
											if (trim($math_gradstu['phone_res2']) != '' && trim($math_gradstu['phone_res2']) != '-' && trim($math_gradstu['phone_res2']) != '0') 
											{
												echo ', ';
												htmlout(trim($math_gradstu['phone_res2']));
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
		<!-- end math graduate students -->
	<!-- </div> --><!-- end .responsive-tabs -->
	</div><!-- end .accordion_in -->
	</div><!-- end #math-people -->
</div><!-- end Mathematics -->
