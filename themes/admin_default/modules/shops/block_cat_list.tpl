<!-- BEGIN: main -->
<div class="table-responsive">
	<table class="table table-striped table-bordered table-hover">
		<thead>
			<tr>
				<th class="w100">{LANG.weight}</th>
				<th class="text-center w50">ID</th>
				<th>{LANG.name}</th>
				<th class="w250">{LANG.adddefaultblock}</th>
				<th class="w150">&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			<!-- BEGIN: loop -->
			<tr>
				<td class="text-center">
					<select class="form-control" id="id_weight_{ROW.bid}" onchange="nv_chang_block_cat('{ROW.bid}','weight');">
						<!-- BEGIN: weight -->
						<option value="{WEIGHT.key}"{WEIGHT.selected}>{WEIGHT.title}</option>
						<!-- END: weight -->
					</select>
				</td>
				<td class="text-center"><b>{ROW.bid}</b></td>
				<td><a href="{NV_BASE_ADMINURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&amp;{NV_OP_VARIABLE}=block&amp;bid={ROW.bid}">{ROW.title}{ROW.numnews}</a></td>
				<td class="text-center">
					<select class="form-control" id="id_adddefault_{ROW.bid}" onchange="nv_chang_block_cat('{ROW.bid}','adddefault');">
						<!-- BEGIN: adddefault -->
						<option value="{ADDDEFAULT.key}"{ADDDEFAULT.selected}>{ADDDEFAULT.title}</option>
						<!-- END: adddefault -->
					</select>
				</td>
				<td class="text-center nv-col-actions">
					<div class="nv-act-group">
						<a class="nv-act-btn nv-act-btn--edit" href="{NV_BASE_ADMINURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&amp;{NV_OP_VARIABLE}={OP}&amp;bid={ROW.bid}#edit"><em class="fa fa-pencil" aria-hidden="true"></em><span>{GLANG.edit}</span></a>
						<button type="button" class="btn-link nv-act-btn nv-act-btn--delete" onclick="nv_del_block_cat({ROW.bid})"><em class="fa fa-trash-o" aria-hidden="true"></em><span>{GLANG.delete}</span></button>
					</div>
				</td>
			</tr>
			<!-- END: loop -->
		</tbody>
	</table>
</div>
<!-- END: main -->