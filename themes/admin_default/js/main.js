var myTimerPage = '';
var myTimersecField = '';

function timeoutsesscancel() {
	clearInterval(myTimersecField);
	$.ajax({
		url : nv_siteroot + 'index.php?second=statimg',
		cache : false
	}).done(function() {
		$("#timeoutsess").hide();
		myTimerPage = setTimeout(function() {
			timeoutsessrun();
		}, nv_check_pass_mstime);
	});
}

function timeoutsessrun() {
	clearInterval(myTimerPage);
	var Timeout = 60;
	document.getElementById('secField').innerHTML = Timeout;
	jQuery("#timeoutsess").show();
	var msBegin = new Date().getTime();
	myTimersecField = setInterval(function() {
		var msCurrent = new Date().getTime();
		var ms = Timeout - Math.round((msCurrent - msBegin) / 1000);
		if (ms >= 0) {
			document.getElementById('secField').innerHTML = ms;
		} else if (ms < -3) {
			clearInterval(myTimersecField);
			$(window).unbind();
			window.location.reload();
		}
	}, 1000);
}

var NV = {
	menuBusy: false,
	menuTimer: null,
	menu: null,
	openMenu: function(menu){
		this.menuBusy = true;
		this.menu = $(menu);
		this.menuTimer = setTimeout( function(){ NV.menu.addClass('open'); }, 300 );
	},
	closeMenu: function(menu){
		clearTimeout( this.menuTimer );
		this.menuBusy = false;
		this.menu = $(menu).removeClass('open');
	},
	fixContentHeight: function(){
		var wrap = $('.nvwrap');
		var vmenu = $('#left-menu');

		if( wrap.length > 0 ){
			if( wrap.height() < vmenu.height() + vmenu.offset().top && vmenu.is(':visible') ){
				wrap.css('min-height', ( vmenu.height() + vmenu.offset().top ) + 'px' )
			}else{
				wrap.css('min-height', '100%');
			}
		}
	},
	actionIconType: function(el){
		if( !el || !el.classList || !el.classList.contains('fa') ){
			return '';
		}
		var map = [
			['fa-trash-o', 'delete'],
			['fa-trash', 'delete'],
			['fa-times', 'delete'],
			['fa-remove', 'delete'],
			['fa-edit', 'edit'],
			['fa-pencil-square-o', 'edit'],
			['fa-pencil', 'edit'],
			['fa-plus-circle', 'add'],
			['fa-plus-square', 'add'],
			['fa-plus', 'add'],
			['fa-files-o', 'copy'],
			['fa-clone', 'copy'],
			['fa-copy', 'copy'],
			['fa-cubes', 'warehouse'],
			['fa-archive', 'warehouse'],
			['fa-eye', 'view'],
			['fa-info-circle', 'view'],
			['fa-cog', 'settings'],
			['fa-cogs', 'settings'],
			['fa-wrench', 'settings'],
			['fa-check-square-o', 'neutral'],
			['fa-square-o', 'neutral'],
			['fa-refresh', 'neutral'],
			['fa-undo', 'neutral'],
			['fa-download', 'neutral'],
			['fa-print', 'neutral']
		];
		for( var i = 0; i < map.length; i++ ){
			if( el.classList.contains(map[i][0]) ){
				return map[i][1];
			}
		}
		return '';
	},
	enhanceActionButtons: function(root){
		var scope = root || document.getElementById('contentmod');
		if( !scope ){
			return;
		}
		var cells = scope.querySelectorAll('table td');
		for( var c = 0; c < cells.length; c++ ){
			var td = cells[c];
			if( td.getAttribute('data-nv-act') === '1' || td.querySelector('.nv-act-group') ){
				continue;
			}
			var buttons = [];
			// 1. Pair legacy sibling `<em/i class="fa ...">&nbsp;</em><a>Label</a>` into whole clickable buttons
			var nodes = Array.prototype.slice.call(td.childNodes);
			for( var i = 0; i < nodes.length; i++ ){
				var node = nodes[i];
				if( node.nodeType === 1 && (node.tagName === 'EM' || node.tagName === 'I') ){
					var type = NV.actionIconType(node);
					if( !type ){
						continue;
					}
					var j = i + 1;
					while( j < nodes.length && nodes[j].nodeType === 3 && /^[\s\u00a0]*$/.test(nodes[j].nodeValue) ){
						j++;
					}
					var next = nodes[j];
					if( next && next.nodeType === 1 && (next.tagName === 'A' || next.tagName === 'BUTTON') && !next.classList.contains('btn') && !next.querySelector('.fa') ){
						// Remove whitespace nodes between icon and link
						for( var k = i + 1; k < j; k++ ){
							if( nodes[k].parentNode === td ){
								td.removeChild(nodes[k]);
							}
						}
						node.textContent = '';
						node.classList.remove('fa-lg');
						node.setAttribute('aria-hidden', 'true');
						// Convert bare `javascript:void(0)` delete links to visual buttons cleanly
						next.classList.add('nv-act-btn', 'nv-act-btn--' + type);
						if( $.trim(next.textContent) === '' ){
							next.classList.add('nv-act-btn--icon');
						}
						next.insertBefore(node, next.firstChild);
						buttons.push(next);
						i = j;
					}
				}else if( node.nodeType === 1 && (node.tagName === 'A' || node.tagName === 'BUTTON') && !node.classList.contains('btn') ){
					// 2. Standalone icon-only action link/button
					var icon = node.querySelector('em.fa, i.fa');
					var txt = $.trim(node.textContent.replace(/\u00a0/g, ' '));
					if( icon && txt === '' && node.children.length === 1 ){
						var soloType = NV.actionIconType(icon);
						if( soloType ){
							icon.textContent = '';
							icon.classList.remove('fa-lg');
							icon.setAttribute('aria-hidden', 'true');
							node.classList.add('nv-act-btn', 'nv-act-btn--icon', 'nv-act-btn--' + soloType);
							buttons.push(node);
						}
					}
				}
			}
			if( buttons.length > 0 ){
				// Only wrap in flex group when cell contains purely action buttons & separators
				var onlyActions = true;
				var curNodes = Array.prototype.slice.call(td.childNodes);
				for( var n = 0; n < curNodes.length; n++ ){
					var cn = curNodes[n];
					if( cn.nodeType === 3 ){
						if( !/^[\s\u00a0\-\|\/]*$/.test(cn.nodeValue) ){
							onlyActions = false;
							break;
						}
					}else if( cn.nodeType === 1 && !cn.classList.contains('nv-act-btn') ){
						onlyActions = false;
						break;
					}
				}
				if( onlyActions ){
					var group = document.createElement('div');
					group.className = 'nv-act-group' + (td.classList.contains('text-left') || (td.parentNode && td.parentNode.parentNode && td.parentNode.parentNode.tagName === 'TFOOT') ? ' nv-act-group--left' : '');
					for( var b = 0; b < buttons.length; b++ ){
						group.appendChild(buttons[b]);
					}
					td.innerHTML = '';
					td.appendChild(group);
					td.classList.add('nv-col-actions');
				}
				td.setAttribute('data-nv-act', '1');
			}
		}
	}
};

$(document).ready(function(){
	// Control content height
	NV.fixContentHeight();
	$(window).resize(function(){
		NV.fixContentHeight();
	});

	// Show submenu
	$('#menu-horizontal .dropdown, #left-menu .dropdown:not(.active)').hover(function(){
		NV.openMenu(this);
	}, function(){
		NV.closeMenu(this);
	});

	// Left menu handle
	$('#left-menu-toggle').click(function(){
		if( $('#left-menu').is(':visible') ){
			$('#left-menu, #left-menu-bg, #container, #footer').removeClass('open');
		}else{
			$('#left-menu, #left-menu-bg, #container, #footer').addClass('open');
		}
		NV.fixContentHeight();
	});

	// Show admin confirm
	myTimerPage = setTimeout(function() {
		timeoutsessrun();
	}, nv_check_pass_mstime);

	// Show confirm message on leave, reload page
	$('form.confirm-reload').change(function() {
		$(window).bind('beforeunload', function() {
			return nv_msgbeforeunload;
		});
	});

	// Disable confirm message on submit form
	$('form').submit(function() {
		$(window).unbind();
	});

	// Bootstrap tooltip
	$('[data-toggle="tooltip"]').tooltip();

	// Upgrade legacy admin action buttons into clean, clickable pills
	NV.enhanceActionButtons();
	
	 $("#bg-left-menu .dropdown").hover(
        function() {
            $(this).children(".dropdown-menu").stop(true, true).slideDown(200);
        },
        function() {
            $(this).children(".dropdown-menu").stop(true, true).slideUp(200);
        }
    );
	
});