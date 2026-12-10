<!-- start Common Services -->
<h2>Common Services</h2>
<div>
  <h3>Common Services</h3>
  <div class="table-container-outer">
    <div class="table-container">
      <table class="tele-directory">
	<thead>
	  <tr>
	    <th class="name">Common Services</th>
	    <th>Phone</th>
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
