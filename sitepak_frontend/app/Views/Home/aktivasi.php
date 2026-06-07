<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2 my-2">
	<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 flex flex-col">
		<div class="my-auto mx-auto w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2">
					<div class="mx-8 bg-red-700 bg-opacity-100 rounded-lg">
						<div class="m-5">
							<div class="intro-x text-white text-base font-bold text-center">AKTIVASI AKUN</div>
							<form data-component="formCari" action="<?=site_url("home/aktivasi")?>" method="POST" novalidate="true">
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2 mt-3">
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">NIK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">NO KK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NO KK TIDAK SESUAI" placeholder="No KK" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="input[NO_KK]" id="no_kk" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">E-MAIL</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="email" data-inputmask-casing="lower" data-pristine-email="true" data-pristine-email-message="FORMAT E-MAIL TIDAK VALID" data-pristine-required="true" data-pristine-required-message="E-MAIL WAJIB DIISI" placeholder="E-Mail Yang Aktif" name="input[EMAIL]" id="email" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">KODE AKTIVASI</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-greedy="false" placeholder="Kode Aktivasi" data-pristine-required="true" data-pristine-required-message="KODE AKTIVASI WAJIB DIISI" name="input[KODE_AKTIVASI]" id="kode_aktivasi" autocomplete="false">
										</div>
										<div class="form-help mt-1 italic text-yellow-300 text-xs text-left">
											<ol class="list-none">
												<li class="ml-0">Apabila Kode Aktivasi Tidak Masuk Ke Inbox, Mohon Periksa Folder Spam atau All Mail Pada E-Mail Anda</li>
											</ol>
										</div>
									</div>
									<?/*
									<div class="intro-x mt-2" id="div-captcha">
										<label class="form-label w-full text-white text-left">CAPTCHA</label>
										<div class="form-inline w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
											<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-aktivasi]">
											<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_aktivasi" is="img-server">
										</div>
										<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
											<ol class="list-none">
												<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
											</ol>
										</div>
									</div>
									*/?>
								</div>
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-3 text-white text-xs font-bold text-center">SILAKAN MASUKKAN 
										<span class="text-yellow-300">KODE VERIFIKASI</span> YANG SUDAH DIKIRIMKAN KE E-MAIL ANDA
									</div>
									<div class="intro-x mt-2 text-center xl:text-center">
										<button type="submit" class="btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">AKTIVASI AKUN</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div class="mx-8 my-1">
						<div class="form-inline w-full place-content-center">
							<a href="javascript:;" class="p-2 intro-x btn box flex items-center text-xs bg-green-300 text-green-700 hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="form_login" data-hidden="form_aktivasi" id="kembali_ke_login">
								Kembali Ke Halaman Login, Klik Disini
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	cash(function(){
		cash("#image_captcha_lupa_password").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
		});
		cash("#image_captcha_lupa_password").on("load",function(){
			app.hideLoading();
		});
		cash('#image_captcha_login').trigger('click');
		cash('#image_captcha_daftar').trigger('click');
		cash('#image_captcha_lupa_password').trigger('click');
		cash('#image_captcha_renew_password').trigger('click');
		cash('#image_captcha_kedatangan').trigger('click');
		cash('#image_captcha_pantau_kedatangan').trigger('click');
	});
</script>