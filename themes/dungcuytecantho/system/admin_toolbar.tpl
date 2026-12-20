<!-- BEGIN: main -->
<div id="toolbar" class="nv-toolbar">
	<ul class="pull-right clearfix nv-toolbar__actions">
		<li><a class="nv-toolbar__btn nv-toolbar__btn--primary" href="{NV_BASE_SITEURL}{NV_ADMINDIR}/index.php?{NV_LANG_VARIABLE}={NV_LANG_DATA}" title="{GLANG.admin_page}"><em class="fa fa-cog" aria-hidden="true"></em><span>{GLANG.admin_page}</span></a></li>
		<!-- BEGIN: is_spadadmin -->
		<li><a class="nv-toolbar__btn" href="{URL_DBLOCK}" title="{LANG_DBLOCK}"><em class="fa fa-arrows" aria-hidden="true"></em><span>{LANG_DBLOCK}</span></a></li>
		<!-- END: is_spadadmin -->
		<!-- BEGIN: is_modadmin -->
		<li><a class="nv-toolbar__btn" href="{URL_MODULE}" title="{GLANG.admin_module_sector}"><em class="fa fa-key" aria-hidden="true"></em><span>{GLANG.admin_module_sector}</span></a></li>
		<!-- END: is_modadmin -->
		<li><a class="nv-toolbar__btn" href="{URL_AUTHOR}" title="{GLANG.your_account}"><em class="fa fa-user" aria-hidden="true"></em><span>{GLANG.your_account}</span></a></li>
		<li><button type="button" class="btn-link nv-toolbar__btn nv-toolbar__btn--danger nv-toolbar-logout" onclick="nv_admin_logout();" title="{GLANG.logout}"><em class="fa fa-sign-out" aria-hidden="true"></em><span>{GLANG.logout}</span></button></li>
	</ul>
	<ul class="pull-left clearfix nv-toolbar__meta">
		<li class="nv-toolbar__user">
			<span class="nv-toolbar__levels" aria-hidden="true">
			<!-- BEGIN: lev1 -->
			<em class="fa fa-user"></em>
			<em class="fa fa-user"></em>
			<em class="fa fa-user"></em>
			<!-- END: lev1 -->
			<!-- BEGIN: lev2 -->
			<em class="fa fa-user"></em>
			<em class="fa fa-user"></em>
			<em class="fa fa-user no-level"></em>
			<!-- END: lev2 -->
			<!-- BEGIN: lev3 -->
			<em class="fa fa-user"></em>
			<em class="fa fa-user no-level"></em>
			<em class="fa fa-user no-level"></em>
			<!-- END: lev3 -->
			</span>
			<span>{GLANG.your_account}: <strong>{ADMIN_INFO.username}</strong></span>
		</li>
		<!-- BEGIN: memory_time_usage -->
		<li id="id_queries_count" class="nv-toolbar__stats">
			<em class="fa fa-tachometer" aria-hidden="true"></em>
			<span>[MEMORY_TIME_USAGE]</span>
		</li>
		<!-- END: memory_time_usage -->
	</ul>
</div>
<!-- END: main -->