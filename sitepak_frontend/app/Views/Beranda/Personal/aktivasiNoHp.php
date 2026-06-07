<div class="box rounded-xl p-5 mt-3" id="cetak_ktp">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		AKTIVASI PERUBAHAN NOMOR HANDPHONE
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
							<div class="m-5">
								<form data-component="formInput" method="post" action="<?=site_url("Beranda/Personal/aktivasiNoHp")?>" id="form-aktivasi-no-hp">
									<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
										<div class="mt-2">
											<label class="form-label w-full text-white text-left">TOKEN</label>
											<div class="form-inline has-error">
												<input type="text" class="login__input form-control p-4 border-white block" placeholder="Token" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="TOKEN WAJIB DIISI" name="input[TOKEN]" id="token" autocomplete="nope">
											</div>
										</div>
										<div class="mt-2">
											<label class="form-label w-full text-white">NOMOR HANDPHONE BARU</label>
											<div class="form-inline has-error">
												<div class="input-group w-full">
													<div class="input-group-text p-4 flex items-center" style="background-color:#10b981; border-color:#10b981;">+62</div>
													<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="15" data-pristine-minlength="8" data-pristine-minlength-message="NOMOR HANDPHONE BARU KURANG DARI 8 DIGIT" placeholder="Nomor Handphone Baru" data-pristine-required="true" data-pristine-required-message="NOMOR HANDPHONE BARU WAJIB DIISI" name="input[NEW_NO_HP]" id="new_no_hp" autocomplete="nope">
												</div>
											</div>
										</div>
										<div class="mt-2" id="div-captcha">
											<label class="form-label w-full text-white">CAPTCHA</label>
											<div class="form-inline has-error w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
												<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-aktivasi-ubah-no-hp]" id="cek-captcha-aktivasi-ubah-no-hp">
												<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_aktivasi_ubah_no_hp" is="img-server">
											</div>
											<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
												<ol class="list-none">
													<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
												</ol>
											</div>
										</div>
										<div class="mt-3 grid grid-cols-12 gap-2">
											<a href="javascript:;" class="col-span-12 md:col-span-6 btn bg-red-500 text-white py-2 w-full lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="hal_2" data-hidden="hal_3" id="backAktivasiToUbahNoHp">
												<i data-feather="x-circle" class="w-5 h-5 mr-2"></i>BATAL
											</a>
											<button type="submit" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="simpan">
												<i data-feather="send" class="w-5 h-5 mr-2"></i>UPDATE
											</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		cash(function(){
			cash("#image_captcha_aktivasi_ubah_no_hp").on("click",function(){
				cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
				app.showLoading();
				cash("#cek-captcha-aktivasi-ubah-no-hp").val("");
			});
			cash("#image_captcha_aktivasi_ubah_no_hp").on("load",function(){
				app.hideLoading();
			});
			cash("#image_captcha_aktivasi_ubah_no_hp").trigger("click");
		});
	</script>
</div>