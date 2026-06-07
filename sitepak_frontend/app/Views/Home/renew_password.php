<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2 my-2">
	<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 flex flex-col">
		<div class="my-auto mx-auto w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2">
					<div class="mx-8 bg-green-800 bg-opacity-100 rounded-lg">
						<div class="m-5">
							<div class="intro-x text-white text-base font-bold text-center">PERBAHARUI PASSWORD</div>
							<form data-component="formCari" action="<?=site_url("home/renew_password")?>" method="POST" novalidate="true">
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2">
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">TOKEN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" placeholder="Token" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="TOKEN WAJIB DIISI" name="input[TOKEN]" id="token" autocomplete="nope">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">NIK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">PASSWORD BARU</label>
										<div class="form-inline">
											<input type="password" class="login__input form-control p-4 border-white block" placeholder="Ketik Password Baru" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="PASSWORD BARU WAJIB DIISI" name="input[NEW_PASSWORD]" id="new_password" autocomplete="new-password">
										</div>
									</div>
									<div class="intro-x mt-2" id="div-captcha">
										<label class="form-label w-full text-white text-left">CAPTCHA</label>
										<div class="form-inline w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
											<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-renew-password]">
											<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_renew_password" is="img-server">
										</div>
										<div class="form-help mt-0 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
											<ol class="list-none">
												<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
											</ol>
										</div>
									</div>
								</div>
								<marquee behavior=scroll direction="left" scrollamount="5"><div class="intro-x mt-3 text-white text-xs font-bold text-center">SILAKAN MASUKKAN <span class="text-yellow-300">TOKEN</span> DAN <span class="text-yellow-300">NIK</span> SERTA <span class="text-yellow-300">CAPTCHA</span> DENGAN BENAR</div></marquee>
								<div class="intro-x mt-2 text-center xl:text-center">
									<button type="submit" class="btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">PERBAHARUI PASSWORD</button>
								</div>
							</form>
							<div class="my-1">
								<div class="form-inline w-full place-content-end">
									<div class="intro-x">
										<a href="javascript:;" class="p-2 intro-x btn bg-green-300 text-green-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" id="klikHalLogin">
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
		
		cash("#klikHalLogin").on("click",function(){
			location.replace("<?=base_url();?>");
		});
	});
</script>