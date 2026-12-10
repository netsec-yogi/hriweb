<!-- start Common Services -->
<h2>सामान्य सेवा</h2>
<div>
	<h3>सामान्य सेवा</h3>
	<div class="table-container-outer">
		<div class="table-container">
			<table class="tele-directory">
				<thead>
					<tr>
						<th class="name">सामान्य सेवा</th>
						<th>फोन</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($common_services as $common_service): ?>
					<tr>
						<td>
							<?php htmlout(trim($common_service['common_service'])); ?>
						</td>
						<td>
							<?php htmlout(trim($common_service['telephone'])); ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
	</div><!-- end Common Services -->
