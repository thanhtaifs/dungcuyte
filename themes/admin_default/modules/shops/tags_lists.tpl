<!-- BEGIN: main -->
<div class="table-responsive">
	<table class="table table-striped table-bordered table-hover">
		<colgroup>
			<col class="w100" />
			<col span="2" />
			<col class="w100" />
			<col class="w150" />
		</colgroup>
		<thead>
			<tr>
				<th class="text-center">{LANG.number}</th>
				<th class="text-center">{LANG.alias}</th>
				<th class="text-center">{LANG.keywords}</th>
				<th class="text-center">{LANG.numlinks}</th>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<!-- BEGIN: loop -->
			<tr>
				<td class="text-center">{ROW.number}</td>
				<td><a href="{ROW.link}">{ROW.alias}</a></td>
				<td>
					{ROW.keywords}
					<!-- BEGIN: incomplete -->
				 	<em class="text-danger fa fa-lg fa-warning tags-tip" data-toggle="tooltip" data-placement="top" title="{LANG.tags_no_description}">&nbsp;</em>
					<!-- END: incomplete -->
				</td>
				<td class="text-center">{ROW.numpro}</td>
				<td class="text-center nv-col-actions">
					<div class="nv-act-group">
						<a class="nv-act-btn nv-act-btn--edit" href="{ROW.url_edit}"><em class="fa fa-pencil" aria-hidden="true"></em><span>{GLANG.edit}</span></a>
						<button type="button" class="btn-link nv-act-btn nv-act-btn--delete" onclick="nv_del_tags({ROW.tid})"><em class="fa fa-trash-o" aria-hidden="true"></em><span>{GLANG.delete}</span></button>
					</div>
				</td>
			</tr>
			<!-- END: loop -->
		</tbody>
		<!-- BEGIN: other -->
		<tfoot>
			<tr>
				<td colspan="5">{LANG.alias_search}</td>
			</tr>
		</tfoot>
		<!-- END: other -->
	</table>
</div>
<script type="text/javascript">
$(function(){
	$('.tags-tip').tooltip();
});
</script>
<!-- END: main -->