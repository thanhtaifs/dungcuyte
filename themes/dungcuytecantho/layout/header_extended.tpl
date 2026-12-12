	<!-- BEGIN: lt_ie7 -->
	<p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">activate Google Chrome Frame</a> to improve your experience.</p>
	<!-- END: lt_ie7 -->
	<noscript>
		<div class="alert alert-danger">{LANG.nojs}</div>
	</noscript>
	<div class="humberger__menu__overlay"></div>
	<div class="humberger__menu__wrapper" id="mobileMenuDrawer" aria-hidden="true" inert>
		<div class="mobile-drawer__header">
			<div class="mobile-drawer__title">{BUSINESS_NAME}</div>
			<button class="mobile-drawer__close" type="button" aria-label="Đóng menu">
				<i class="fa fa-times"></i>
			</button>
		</div>
		<nav class="humberger__menu__nav mobile-menu" aria-label="Dieu huong di dong"></nav>
	</div>
	<header class="header site-header">
		<div class="header__brand">
			<div class="container">
				<div class="site-brand site-brand--header">
					<div class="site-brand__identity-wrap">
						<a class="site-brand__identity" href="{THEME_SITE_HREF}" aria-label="{SITE_NAME}">
							<span class="site-brand__logo">
								<img src="{LOGO_SRC}" width="{LOGO_WIDTH}" height="{LOGO_HEIGHT}" alt="{SITE_NAME}" loading="eager" decoding="async" fetchpriority="high" />
							</span>
							<span class="site-brand__copy">
								<span class="site-brand__eyebrow">Huỳnh Gia Alpha</span>
								<span class="site-brand__name">{SITE_NAME}</span>							
							</span>
						</a>
					</div>
					<div class="site-brand__search">
						<div class="hero__search__form">
							<form action="{NV_BASE_SITEURL}index.php" method="get" onsubmit="return {THEME_SEARCH_SUBMIT_ONCLICK}">
								<input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}" />
								<input type="hidden" name="{NV_NAME_VARIABLE}" value="seek" />
								<div class="hero__search__categories">
									<i class="fa fa-search"></i>
									<span>Tat ca san pham</span>
								</div>
								<input type="text" name="q" id="topmenu_search_query" maxlength="{THEME_SEARCH_QUERY_MAX_LENGTH}" placeholder="{LANG.search}..." />
								<div class="search__button">
									<button type="submit" id="topmenu_search_submit" aria-label="Tìm kiếm sản phẩm">
										<i class="fa fa-search"></i>
									</button>
								</div>
							</form>
						</div>
					</div>
					<div class="site-brand__aside">
						<a class="header-hotline" href="tel:{BUSINESS_PHONE}" aria-label="Gọi hotline {BUSINESS_PHONE_DISPLAY}">
							<div class="header-hotline__icon">
								<i class="fa fa-phone"></i>
							</div>
							<div class="header-hotline__content">
								<span class="header-hotline__label">Hotline</span>
								<span class="header-hotline__number">{BUSINESS_PHONE_DISPLAY}</span>
							</div>
						</a>
						<a class="header-hotline" href="mailto:{BUSINESS_EMAIL}" aria-label="Gửi thư điện tử cho {BUSINESS_EMAIL}">
							<div class="header-hotline__icon">
								<i class="fa fa-envelope"></i>
							</div>
							<div class="header-hotline__content">
								<span class="header-hotline__label">Email</span>
								<span class="header-hotline__number">{BUSINESS_EMAIL}</span>
							</div>
						</a>

				<!-- User Account Button (Desktop) -->
				<div class="header-user-btn" id="headerUserBtn">
					<a class="user-icon-btn" id="userToggle" href="{NV_BASE_SITEURL}index.php?nv=users&amp;op=login" aria-label="Tài khoản - Đăng nhập">
						<i class="fa fa-user"></i>
						<span class="user-icon-btn__label">TÀI KHOẢN</span>
					</a>
				</div>
						<div class="cart_postion">
							<div class="position-relative d-inline-block">
								<button class="cart-icon-btn" id="cartToggle">
									<span class="cart-icon-btn__icon-wrap">
										<i class="fa fa-shopping-cart"></i>
										<span class="cart-badge" id="cartBadge">0</span>
									</span>
									<span class="cart-icon-btn__label">Giỏ hàng </span>
								</button>
								<div id="cartContentWrapper">
									<div class="cart-dropdown" id="cartDropdown">
										<div class="cart-dropdown-header">
											<i class="fa fa-shopping-cart"></i>
											<span>Giỏ hàng của Bạn</span>
										</div>
										<div class="cart-content" id="cartContent">
											<div class="empty-cart">
												<i class="fa fa-shopping-bag"></i>
												<p class="mb-0">Giỏ hàng trống !</p>
												<small>Thêm sản phẩm để bắt đầu mua sắm.</small>
											</div>
										</div>
										<div class="cart-footer" id="cartFooter" style="display: none;">
											<div class="cart-total">
												<span>Tổng cộng:</span>
												<span class="total-price" id="totalPrice-popup">0 VND</span>
											</div>
											<a class="checkout-btn" href="{NV_BASE_SITEURL}index.php?nv=shops&amp;op=cart" onclick="window.location.href='{NV_BASE_SITEURL}index.php?nv=shops&op=cart'; return false;" ontouchend="window.location.href='{NV_BASE_SITEURL}index.php?nv=shops&op=cart'; return false;">
												<i class="fa fa-credit-card"></i>
												<span>Xem giỏ hàng</span>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="header__top_menu">
			<div class="container">
				<div class="site-nav-shell">
					<div class="site-nav-shell__cta">
						<button class="humberger__open" type="button" aria-label="Mở menu" aria-controls="mobileMenuDrawer" aria-expanded="false">
							<i class="fa fa-bars"></i>
						</button>
					</div>
					<a class="mobile-nav-brand" href="{THEME_SITE_HREF}" aria-label="{SITE_NAME}">
						<img src="{LOGO_SRC}" width="{LOGO_WIDTH}" height="{LOGO_HEIGHT}" alt="{SITE_NAME}" loading="eager" decoding="async" fetchpriority="high" />
					</a>
					[MENU_SITE]
					<div class="site-nav-branch">
						<span class="site-nav-branch__icon"><i class="fa fa-map-marker"></i></span>
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=contact" aria-label="Xem hệ thống cửa hàng và bản đồ chi nhánh"><span class="site-nav-branch__text">Hệ thống cửa hàng và bản đồ</span></a>
					</div>
					<div class="mobile-nav-actions">
							<a class="mobile-user-toggle" id="mobileUserToggle" href="{NV_BASE_SITEURL}index.php?nv=users&amp;op=login" aria-label="Đăng nhập">
								<i class="fa fa-user"></i>
								<span class="mobile-user-toggle__label">Tài khoản</span>
							</a>
						<button class="mobile-search-toggle" type="button" aria-label="Tìm kiếm" aria-controls="mobileSearchPanel" aria-expanded="false">
							<i class="fa fa-search"></i>
						</button>
						<button class="mobile-cart-toggle" id="cart-mobile" type="button" aria-label="Giỏ hàng">
							<span class="cart-icon-btn__icon-wrap">
								<i class="fa fa-shopping-cart"></i>
								<span class="cart-badge" id="cartBadgeMobile">0</span>
							</span>
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="mobile-search-panel" id="mobileSearchPanel" aria-hidden="true">
			<div class="mobile-search-panel__head">
				<div class="mobile-search-panel__title">
					<span class="mobile-search-panel__eyebrow">Tìm kiếm</span>
					<strong>Công ty TNHH Huỳnh Gia Alpha</strong>
				</div>
				<button class="mobile-search-close" type="button" aria-label="Đóng tìm kiếm">
					<i class="fa fa-times"></i>
				</button>
			</div>
			<div class="mobile-search-panel__body"></div>
		</div>

	</header>
	[THEME_ERROR_INFO]
