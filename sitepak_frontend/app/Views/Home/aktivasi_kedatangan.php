<script type="text/javascript">
	cash(function(){
		cash('#image_captcha_login').trigger('click');
		cash('#image_captcha_daftar').trigger('click');
		cash('#image_captcha_lupa_password').trigger('click');
		cash('#image_captcha_renew_password').trigger('click');
		cash('#image_captcha_kedatangan').trigger('click');
		cash('#image_captcha_pantau_kedatangan').trigger('click');
	});
</script>
<div class="w-full xl:grid lg:grid md:grid sm:grid xl:grid-cols-3 lg:grid-cols-5 gap-2">
	<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 md:col-start-1 md:col-end-4 lg:flex flex-col lg:h-screen flex py-5 lg:py-0 my-5 lg:my-0">
		<div class="my-auto mx-auto bg-transparent w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2 place-content-center">
					<div class="bg-red-700 bg-opacity-70 rounded-3xl m-3">
						<div class="m-5">
							<div class="flex py-0 xl:py-0 my-0 xl:my-0">
								<div class="my-auto mx-3 bg-transparent rounded-xl w-full">
									<div class="intro-x text-white text-xs lg:text-base font-bold text-center">AKTIVASI PERMOHONAN KEDATANGAN DARI LUAR KABUPATEN BEKASI</div>
								</div>
							</div>
							<form data-component="formCari" action="<?=site_url("home/aktivasi_kedatangan")?>" method="POST" novalidate="true">
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2 mt-3">
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">NOMOR SURAT PINDAH / SKPWNI</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nomor Surat Pindah / SKPWNI" data-pristine-required="true" data-pristine-required-message="NOMOR SURAT PINDAH / SKPWNI WAJIB DIISI" name="input[NO_SKPWNI]" id="no_skpwni" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">NIK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">E-MAIL</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="email" data-inputmask-casing="lower" data-pristine-email="true" data-pristine-email-message="FORMAT E-MAIL TIDAK VALID" data-pristine-required="true" data-pristine-required-message="E-MAIL WAJIB DIISI" placeholder="E-Mail Yang Aktif" name="input[EMAIL]" id="email" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">KODE AKTIVASI</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-greedy="false" placeholder="Kode Aktivasi" data-pristine-required="true" data-pristine-required-message="KODE AKTIVASI WAJIB DIISI" name="input[KODE_AKTIVASI]" id="kode_aktivasi" autocomplete="false">
										</div>
										<div class="form-help mt-1 italic text-yellow-300 text-xs">
											<ol class="list-none">
												<li class="ml-0">Apabila Kode Aktivasi Tidak Masuk Ke Inbox, Mohon Periksa Folder Spam atau All Mail Pada E-Mail Anda</li>
											</ol>
										</div>
									</div>
								</div>
								<div class="grid grid-cols-1 gap-y-2 mt-3">
									<marquee behavior=scroll direction="left" scrollamount="5"><div class="intro-x mt-3 text-white text-xs font-bold text-center">SILAKAN MASUKKAN <span class="text-yellow-300">KODE AKTIVASI</span> YANG SUDAH DIKIRIMKAN KE E-MAIL ANDA</div></marquee>
								</div>
								<div class="grid grid-cols-2 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-2 text-center xl:text-center">
										<button type="submit" class="btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">AKTIVASI PERMOHONAN</button>
									</div>
									<div class="intro-x mt-2 text-center xl:text-center">
										<a href="javascript:;" class="btn bg-red-300 text-red-700 hover:bg-yellow-300 hover:text-yellow-700 box p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none" data-component="backLink" data-show="form_kedatangan" data-hidden="form_aktivasi_kedatangan" id="kembali_ke_form_kedatangan">
											BATAL
										</a>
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