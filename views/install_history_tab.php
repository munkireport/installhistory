<div id="installhistory-tab"></div>
<?php if($apple):?>
<h2><i class="fa fa-circle-check"></i> <span data-i18n="installhistory.installed_apple_software"></span></h2>
<?php else:?>
<h2><i class="fa fa-align-justify"></i> <span data-i18n="installhistory.installed_third_party_software"></span></h2>
<?php endif?>
<table class="install-history-<?=$apple?> table table-striped table-bordered">
  <thead>
		<tr>
			<th data-i18n="name"></th>
			<th data-i18n="version"></th>
			<th data-i18n="installhistory.package_identifier"></th>
			<th data-i18n="installhistory.install_date"></th>
			<th data-i18n="installhistory.process_name"></th>
		</tr>
  </thead>
  <tbody></tbody>
</table>

<script>
$(document).on('appReady', function(){
	<?php if($apple):?>
	var url = appUrl + '/module/installhistory/get_apple_data/' + serialNumber;
	<?php else:?>
	var url = appUrl + '/module/installhistory/get_third_party_data/' + serialNumber;
	<?php endif?>

	$.getJSON(url, function(data){
		var tbody = $('table.install-history-<?=$apple?> tbody');
		var rows = [];
		$.each(data, function(i,item){
			var row = $('<tr>')
				.append($('<td>').text(item.displayName || ''))
				.append($('<td>').text(item.displayVersion || ''))
				.append($('<td>').text(item.packageIdentifiers || ''))
				.append($('<td>').text(item.date || ''))
				.append($('<td>').text(item.processName || ''));

			rows.push(row);
		});
		tbody.append(rows);

		// Initialize datatables
		$('.install-history-<?=$apple; ?>').dataTable({
			"bServerSide": false,
			"aaSorting": [[3,'desc']],
			"fnDrawCallback": function( oSettings ) {
				$('#history-cnt-<?=$apple?>').html(oSettings.fnRecordsTotal());
			},
			"fnCreatedRow": function( nRow, aData, iDataIndex ){
				mr.listingFormatter.timestampToMoment(3, nRow)
			}
		});
	});
});
</script>
