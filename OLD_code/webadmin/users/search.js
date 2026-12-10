$(document).ready(function() {

	/*var left = $('#box').position().left;
	var top = $('#box').position().top;
	var width = $('#box').width();*/


	//$("#search_result").css('left', left).css('top', top+155).css('width', width);

	//alert (searchResult);

	$('#email').keyup(function() {

		//$('#search_result').html("");
		var value = $(this).val();

		if (value != '') 
		{
			$('#search_result').show();
			$.post('search.php', 
				{value: value}, 
				function(data)
				{ 
					$('#search_result').html(data); 
					$('#search_result ul li').click(function() 
						{
							var username = $(this).html(); 
							$('#email').val(username);
							$('#search_result ul').remove();
							$('#search_result').hide();
						});
				});
		} else {
			$('#search_result').hide();
		}
	});
});