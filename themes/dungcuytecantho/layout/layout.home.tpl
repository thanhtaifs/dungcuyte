<!-- BEGIN: main -->
{FILE "header_only.tpl"}
{FILE "header_extended.tpl"}
<main id="maincontent" class="site-main site-main--home">
	<div class="trust-strip">
		<div class="container">
			<div class="row">
				<div class="col-xs-12 col-sm-6 col-md-3">
					<div class="trust-item">
						<i class="fa fa-certificate"></i>
						<div><strong>Thông tin sản phẩm</strong><span>Đối chiếu hồ sơ từng thiết bị</span></div>
					</div>
				</div>
				<div class="col-xs-12 col-sm-6 col-md-3">
					<div class="trust-item">
						<i class="fa fa-refresh"></i>
						<div><strong>Đổi trả linh hoạt</strong><span>Hỗ trợ kiểm tra hàng lỗi</span></div>
					</div>
				</div>
				<div class="col-xs-12 col-sm-6 col-md-3">
					<div class="trust-item">
						<i class="fa fa-headphones"></i>
						<div><strong>Hỗ trợ mua hàng</strong><span>Tư vấn kỹ thuật và báo giá</span></div>
					</div>
				</div>
				<div class="col-xs-12 col-sm-6 col-md-3">
					<div class="trust-item">
						<i class="fa fa-money"></i>
						<div><strong>Giá cả hợp lý</strong><span>Chiết khấu tốt cho các cơ sở khám chữa bệnh</span></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<section class="hero-banner">
		<div class="container">
			<div class="hero-banner__panel">
				<div class="hero-banner__content">					
					<h1>Dụng cụ y tế Cần Thơ – Thiết bị y Khoa chính hãng | Huỳnh Gia Alpha</h1>
					<p>{BUSINESS_NAME} cung cấp thiết bị y tế, vật tư y tế, giường bệnh, xe lăn và thiết bị chăm sóc tại nhà. Hệ thống gồm hai cửa hàng ở Cần Thơ và một cửa hàng ở Vĩnh Long. Liên hệ {BUSINESS_PHONE_DISPLAY} để kiểm tra model, giá và tình trạng hàng.</p>
					<div class="hero-banner__tags">
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=shops&op=vat-tu-y-te" aria-label="Thiết bị và vật tư y tế" title="Thiết bị và vật tư y tế"><i class="fa fa-medkit" aria-hidden="true"></i>Thiết bị & vật tư y tế</a>
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=dich-vu&op=Cho-thue-may-tao-oxy" aria-label="Cho thuê máy tạo oxy" title="Cho thuê máy tạo oxy"><i class="fa fa-heartbeat" aria-hidden="true"></i>Cho thuê máy tạo oxy</a>
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=dich-vu&op=Chuyen-sua-chua-dung-cu-phau-thuat" aria-label="Sửa dụng cụ phẫu thuật" title="Sửa dụng cụ phẫu thuật"><i class="fa fa-scissors" aria-hidden="true"></i>Sửa dụng cụ phẫu thuật</a>
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=dich-vu&op=bao-tri-thiet-bi-y-te" aria-label="Sửa thiết bị y tế" title="Sửa thiết bị y tế"><i class="fa fa-wrench" aria-hidden="true"></i>Sửa thiết bị y tế</a>
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=shops&op=Dung-cu-the-duc" aria-label="Thiết bị thể thao trường học" title="Thiết bị thể thao trường học"><i class="fa fa-graduation-cap" aria-hidden="true"></i>Thiết bị thể thao trường học</a>
						<a href="{NV_BASE_SITEURL}index.php?language=vi&nv=shops&op=Dung-cu-the-duc" aria-label="Thiết bị thể dục" title="Thiết bị thể dục"><i class="fa fa-futbol-o" aria-hidden="true"></i>Thiết bị thể dục</a>
					</div>
					<div class="hero-banner__actions">
						<a class="hero-banner__button hero-banner__button--light" href="{NV_BASE_SITEURL}index.php?language=vi&nv=shops&op=san-pham-moi"><i class="fa fa-th-large"></i> Xem sản phẩm</a>
						<a class="hero-banner__button hero-banner__button--light" href="tel:{BUSINESS_PHONE}"> <i class="fa fa-phone"></i>  Gọi tư vấn ngay</a>
					</div>
				</div>
				<div class="hero-banner__stats">
					<div class="hero-stat-card">
						<i class="fa fa-cubes"></i>
						<strong>{HOME_STATS_PRODUCTS}</strong>
						<span>Sản phẩm đa dạng</span>
					</div>
					<div class="hero-stat-card">
						<i class="fa fa-hospital-o"></i>
						<strong>Phòng khám</strong>
						<span>Tư vấn thiết bị theo nhu cầu</span>
					</div>
					<div class="hero-stat-card">
						<i class="fa fa-clock-o"></i>
						<strong>Gia đình</strong>
						<span>Thiết bị chăm sóc tại nhà</span>
					</div>
					<div class="hero-stat-card">
						<i class="fa fa-map-marker"></i>
						<strong>{HOME_STATS_BRANCHES}</strong>
						<span>Chi nhánh Đồng bằng sông Cửu Long</span>
					</div>
				</div>

			</div>
		</div>
	</section>
	<section class="home-content home-section" aria-labelledby="home-catalog-title">
		<div class="container">	
			<div class="row home-layout-row">
				<aside class="col-xs-24 col-sm-8 col-md-6 col-lg-5">
					<div class="home-sidebar">
						<div class="sidebar-cat-shell">
							<div class="sidebar-cat-shell__head">
								<i class="fa fa-th-large"></i>
								<span>Danh mục sản phẩm</span>
							</div>
							<h2 class="sr-only">Danh mục sản phẩm</h2>
							[RIGHT_TOP]
						</div>
					</div>
				</aside>
				<div class="col-xs-24 col-sm-16 col-md-18 col-lg-19">
					<div class="page-shell page-shell--home-catalog">
						{MODULE_CONTENT}
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="home-buying-guide home-section" aria-labelledby="buying-guide-title">
		<div class="container">
			<div class="home-buying-guide__head">
				<span class="home-buying-guide__eyebrow home-section__eyebrow">Đồng hành cùng khách hàng</span>
				<h2 id="buying-guide-title">Thông tin cửa hàng và hướng dẫn mua hàng</h2>
				<p>Tìm cửa hàng gần bạn, tra cứu thông tin sản phẩm và chính sách trước khi đặt mua.</p>
			</div>
			<div class="home-buying-guide__grid">
				<div class="home-buying-guide__card">
					<h3><i class="fa fa-question-circle" aria-hidden="true"></i> Câu hỏi thường gặp</h3>
					{HOME_FAQ}
					<a class="home-buying-guide__more" href="{NV_BASE_SITEURL}hoi-dap/">Xem tất cả câu hỏi</a>
				</div>
				<div class="home-buying-guide__card">
					<h3><i class="fa fa-map-marker" aria-hidden="true"></i> Kết nối với Huỳnh Gia Alpha</h3>
					{GEO_LINKS}
					<div class="home-buying-guide__company">
						<strong>{BUSINESS_NAME}</strong>
						<p>{BUSINESS_ADDRESS}</p>
						<p>GPKD: {BUSINESS_REGISTRATION}</p>
					</div>
					<ul class="home-buying-guide__policies">
						<li><a href="{NV_BASE_SITEURL}index.php?language=vi&amp;nv=gioi-thieu&amp;op=Giay-phep-DKKD">Giấy phép đăng ký kinh doanh</a></li>
						<li><a href="{NV_BASE_SITEURL}index.php?language=vi&amp;nv=chinh-sach&amp;op=Chinh-sach-bao-hanh">Chính sách bảo hành</a></li>
						<li><a href="{NV_BASE_SITEURL}index.php?language=vi&amp;nv=chinh-sach&amp;op=Chinh-sach-doi-tra">Chính sách đổi trả</a></li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<section class="why-choose-us home-section" aria-labelledby="why-choose-us-title">
		<div class="container">
			<div class="why-choose-us__inner">
				<div class="why-choose-us__intro">
					<span class="why-choose-us__eyebrow home-section__eyebrow">Cam kết dịch vụ</span>
					<h2 id="why-choose-us-title">Tại sao chọn Huỳnh Gia Alpha?</h2>
					<p>Chúng tôi đồng hành cùng bệnh viện, phòng khám và gia đình tại Cần Thơ với thiết bị y tế chính hãng, tư vấn rõ ràng và hỗ trợ sau bán hàng nhanh chóng.</p>
				</div>
				<ul class="why-choose-us__list">
					<li>
						<i class="fa fa-clock-o"></i>
						<strong>Tư vấn theo nhu cầu sử dụng</strong>
						<span>Tư vấn đúng nhu cầu cho cơ sở y tế và người dùng tại nhà.</span>
					</li>
					<li>
						<i class="fa fa-cubes"></i>
						<strong>{HOME_STATS_PRODUCTS_TEXT}</strong>
						<span>Đa dạng thiết bị y tế, dụng cụ phục hồi và chăm sóc sức khỏe.</span>
					</li>
					<li>
						<i class="fa fa-hospital-o"></i>
						<strong>Hỗ trợ cơ sở y tế và gia đình</strong>
						<span>Phục vụ phòng khám, bệnh viện, nhà thuốc và đơn vị chăm sóc sức khỏe.</span>
					</li>
					<li>
						<i class="fa fa-headphones"></i>
						<strong>Bảo hành và hỗ trợ kỹ thuật</strong>
						<span>Hỗ trợ báo giá, hướng dẫn sử dụng, bảo trì và sửa chữa khi cần.</span>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- [TESTIMONIALS SECTION ADDED BELOW WHY-CHOOSE-US] -->
        <section class="testimonials" aria-labelledby="testimonials-title">
            <div class="container">
                <div class="testimonials__head">
                    <span class="testimonials__eyebrow">Đánh giá từ khách hàng</span>
                    <h2 id="testimonials-title">Khách hàng nói gì về Huỳnh Gia Alpha?</h2>
                </div>
                <div class="row">
                    <div class="col-xs-24 col-sm-8 col-md-8">
                        <div class="testimonial-card">
                            <div class="testimonial-card__heading">
                                <div class="testimonial-card__quote"><i class="fa fa-quote-left"></i></div>
                                <div class="testimonial-card__stars">
                                <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                            </div>
                            <p class="testimonial-card__text">"Chúng tôi đã hợp tác với Huỳnh Gia Alpha trong suốt 5 năm qua để trang bị thiết bị cho khoa Nội. Máy đo huyết áp và máy siêu âm chất lượng rất tốt, độ chính xác cao. Đặc biệt là dịch vụ bảo hành và bảo trì định kỳ rất chuyên nghiệp."</p>
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar"><i class="fa fa-user-md"></i></div>
                                <div>
                                    <p class="testimonial-card__name">BS. Nguyễn Minh Tuấn</p>
                                    <p class="testimonial-card__role">Trưởng khoa Nội, BVĐK TP. Cần Thơ</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-24 col-sm-8 col-md-8">
                        <div class="testimonial-card">
                            <div class="testimonial-card__heading">
                                <div class="testimonial-card__quote"><i class="fa fa-quote-left"></i></div>
                                <div class="testimonial-card__stars">
                                <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                            </div>
                            <p class="testimonial-card__text">"Khi mở phòng khám, tôi được đội ngũ Huỳnh Gia tư vấn tận tình từ A-Z về thiết bị cần thiết. Họ không chỉ bán hàng mà còn hỗ trợ setup, hướng dẫn sử dụng chi tiết. Giá cả hợp lý, chiết khấu tốt cho phòng khám mới."</p>
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar"><i class="fa fa-hospital-o"></i></div>
                                <div>
                                    <p class="testimonial-card__name">Chị Trần Thị Hồng</p>
                                    <p class="testimonial-card__role">Chủ PK Chuyên khoa Nhi - Cần Thơ</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-24 col-sm-8 col-md-8">
                        <div class="testimonial-card">
                            <div class="testimonial-card__heading">
                                <div class="testimonial-card__quote"><i class="fa fa-quote-left"></i></div>
                                <div class="testimonial-card__stars">
                                <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half-o"></i>
                                </div>
                            </div>
                            <p class="testimonial-card__text">"Mua xe lăn và giường bệnh cho ba tôi, nhân viên giao hàng tận nhà và lắp đặt tận tình. Sản phẩm chính hãng, bảo hành đầy đủ. Khi cần thuê máy tạo oxy, cũng được hỗ trợ nhanh chóng 24/7. Rất tin tưởng!"</p>
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar"><i class="fa fa-user"></i></div>
                                <div>
                                    <p class="testimonial-card__name">Anh Lê Hoàng Nam</p>
                                    <p class="testimonial-card__role">Khách hàng cá nhân - Q. Ninh Kiều</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- [/TESTIMONIALS SECTION] -->
	<!-- [footer SECTION] -->

</main>
{FILE "footer_extended.tpl"}
{FILE "footer_only.tpl"}
<!-- END: main -->

