<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2 my-2">
	<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 flex flex-col">
		<div class="my-auto mx-auto w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2">
					<div class="mx-8 bg-red-700 bg-opacity-100 rounded-lg">
						<div class="m-5">
							<div class="intro-x text-white text-base font-bold text-center">PANTAU PERMOHONAN KEDATANGAN DARI LUAR KABUPATEN BEKASI</div>
							<form data-component="formCari" action="<?=site_url("home/list_pantau_kedatangan")?>" method="POST" novalidate="true" data-target="form_list_pantau_kedatangan" data-hidden="act" id="formCari">
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2 mt-3">
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">NOMOR SURAT PINDAH / SKPWNI</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nomor Surat Pindah / SKPWNI" data-pristine-required="true" data-pristine-required-message="NOMOR SURAT PINDAH / SKPWNI WAJIB DIISI" name="input[NO_SKPWNI]" id="no_skpwni" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">NIK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white text-left">E-MAIL</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="email" data-inputmask-casing="lower" data-pristine-email="true" data-pristine-email-message="FORMAT E-MAIL TIDAK VALID" data-pristine-required="true" data-pristine-required-message="E-MAIL WAJIB DIISI" placeholder="E-Mail Yang Aktif" name="input[EMAIL]" id="email" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2" id="div-captcha">
										<label class="form-label w-full text-white text-left">CAPTCHA</label>
										<div class="form-inline w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
											<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-pantau-kedatangan]" id="captchaPantauKedatangan">
											<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_pantau_kedatangan" is="img-server">
										</div>
										<div class="form-help mt-0 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
											<ol class="list-none">
												<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
											</ol>
										</div>
									</div>
								</div>
								<div class="grid grid-cols-2 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-2 text-center xl:text-center">
										<button type="submit" class="btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="bukaRiwayatPindahDatang">CEK PERMOHONAN</button>
									</div>
									<div class="intro-x mt-2 text-center xl:text-center">
										<a href="javascript:;" class="btn bg-red-300 text-red-700 hover:bg-yellow-300 hover:text-yellow-700 box p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none" data-component="backLink" data-show="form_kedatangan" data-hidden="form_pantau_kedatangan" id="kembali_ke_form_kedatangan">
											BATAL
										</a>
									</div>
								</div>
							</form>
						</div>
					</div>
					
					<script type="text/javascript">
						cash(function(){
							cash("#image_captcha_pantau_kedatangan").on("click",function(){
								cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
								app.showLoading();
							});
							cash("#image_captcha_pantau_kedatangan").on("load",function(){
								app.hideLoading();
							});
							
							cash("#bukaRiwayatPindahDatang").on("click",function(){
								//cash('#form_list_pantau_kedatangan').addClass('hidden');
								cash("#form_list_pantau_kedatangan").show();
							});
							
							cash('#image_captcha_login').trigger('click');
							cash('#image_captcha_daftar').trigger('click');
							cash('#image_captcha_lupa_password').trigger('click');
							cash('#image_captcha_renew_password').trigger('click');
							cash('#image_captcha_kedatangan').trigger('click');
							cash('#image_captcha_pantau_kedatangan').trigger('click');
						});
					</script>
					
					<div class="mx-8 bg-green-800 bg-opacity-100 rounded-lg hidden" id="form_list_pantau_kedatangan"></div>
				</div>
			</div>
		</div>
	</div>
</div>