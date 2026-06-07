<div class="box rounded-xl p-5 mt-3" id="hal_ubah_password">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		UBAH PASSWORD
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
							<div class="m-5">
								<form id="resetPass" action="<?=site_url("Beranda/Personal/savePassword")?>" data-component="formInput" method="post">
									<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
										<div class="mt-3">
											<label class="form-label w-full text-white">PASSWORD LAMA</label>
											<div class="form-inline has-error">
												<input type="password" class="login__input form-control p-4 border-white block" placeholder="Ketik Password Lama" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="PASSWORD LAMA WAJIB DIISI" name="input[OLD_PASSWORD]" id="old_password" autocomplete="new-password">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">PASSWORD BARU</label>
											<div class="form-inline has-error">
												<input type="password" class="login__input form-control p-4 border-white block" placeholder="Ketik Password Baru" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="PASSWORD BARU WAJIB DIISI" name="input[NEW_PASSWORD]" id="new_password" autocomplete="new-password">
												<input type="hidden" class="login__input form-control p-2 border-white block" name="input[NIK]" id="NIK" value="<?echo $nik?>">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">ULANGI PASSWORD BARU</label>
											<div class="form-inline has-error">
												<input type="password" class="login__input form-control p-4 border-white block" placeholder="Inputkan Kembali Password Baru" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="ULANGI PASSWORD BARU WAJIB DIISI" data-pristine-equals="#new_password" data-pristine-equals-message="PASSWORD BARU YANG DIINPUTKAN TIDAK SAMA" name="input[RENEW_PASSWORD]" id="renew_password" autocomplete="new-password">
											</div>
										</div>
										<div class="mt-3" id="div-captcha">
											<label class="form-label w-full text-white">CAPTCHA</label>
											<div class="form-inline has-error w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
												<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-ubah-password]" id="cek-captcha-ubah-password">
												<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Mengganti Captcha" alt="Captcha" id="image_captcha_ubah_password" is="img-server">
											</div>
											<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
												<ol class="list-none">
													<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
												</ol>
											</div>
										</div>
										<div class="mt-3 text-center xl:text-center">
											<div class="grid grid-cols-2 gap-2 place-content-center">
												<a href="<?=site_url("Beranda/Personal/profile")?>" class="btn bg-red-500 text-white py-2 w-full lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="ajaxLink" data-target="content_2" data-hidden="utama">
													BATAL
												</a>
												<button type="submit" class="btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">UPDATE</button>
											</div>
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
</div>

<script type="text/javascript">
	cash(function(){
		cash("#image_captcha_ubah_password").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
			cash("#cek-captcha-ubah-password").val("");
		});
		cash("#image_captcha_ubah_password").on("load",function(){
			app.hideLoading();
		});
		cash("#image_captcha_ubah_password").trigger("click");
	});
</script>