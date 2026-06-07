<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2 my-2">
	<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 flex flex-col">
		<div class="my-auto mx-auto w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2">
					<div class="mx-8 bg-green-800 bg-opacity-100 rounded-lg">
						<div class="m-5">
							<div class="intro-x text-white text-base font-bold text-center">LAPOR KELUHAN APLIKASI SITEPAK</div>
							<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2">
								<div class="intro-x my-10 text-white text-3xl font-bold">
									Mohon maaf halaman ini belum tersedia, masih dalam pengembangan
								</div>
							</div>
							<div class="my-1">
								<div class="form-inline w-full place-content-center">
									<div class="intro-x">
										<a href="javascript:;" class="p-2 intro-x btn bg-green-300 text-green-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" id="klikHalLogin2">
											Kembali Ke Halaman Login, Klik Disini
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
</div>
		
<script type="text/javascript">
	cash(function(){
		cash("#image_captcha_renew_password").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
		});
		cash("#image_captcha_renew_password").on("load",function(){
			app.hideLoading();
		});
		cash('#image_captcha_renew_password').trigger('click');
		
		cash("#klikHalLogin2").on("click",function(){
			location.replace("<?=base_url();?>");
		});
	});
</script>