<script type="text/javascript">
	cash(function(){
		var urlParams = new URLSearchParams(window.location.search);
		var cekUrlParams = urlParams.get('act');

		if(cekUrlParams == 'renew_password'){
			cash('#halRenewPass').trigger('click');
			cash('#form_login').hide();
		}
		
		if(cekUrlParams == 'lapor'){
			cash('#halLapor').trigger('click');
			cash('#form_login').hide();
		}
	});
</script>

<div id="form_login">
	<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2 my-2">
		<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 flex flex-col">
			<div class="my-auto mx-auto w-full">
				<div class="w-full intro-x overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2">
						<div class="mx-8 bg-red-700 bg-opacity-100 rounded-lg">
							<div class="m-5">
								<div class="intro-x text-white text-base font-bold text-center">SELAMAT DATANG</div>
								<form data-component="formCari" action="<?=site_url("home/login")?>" method="POST" novalidate="true">
									<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2">
										<div class="intro-x mt-2">
											<label class="form-label w-full text-white text-left">NIK</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
											</div>
										</div>
										<div class="intro-x mt-2">
											<label class="form-label w-full text-white text-left">PASSWORD</label>
											<div class="form-inline">
												<input type="password" class="login__input form-control p-4 border-white block" placeholder="Password" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="PASSWORD WAJIB DIISI" name="input[PASSWORD]" id="password" autocomplete="new-password">
											</div>
										</div>
										<div class="intro-x mt-2">
											<label class="form-label w-full text-white text-left">CAPTCHA</label>
											<div class="form-inline w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
												<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-login]">
												<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_login" is="img-server">
											</div>
											<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
												<ol class="list-none">
													<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
												</ol>
											</div>
										</div>
									</div>
									<div class="intro-x mt-3 text-white text-xs font-bold text-center">
										SILAKAN MASUKKAN <span class="text-yellow-300">NIK </span> DAN <span class="text-yellow-300">PASSWORD</span> SERTA <span class="text-yellow-300">CAPTCHA</span> DENGAN BENAR
									</div>
									<?/*?>
									<marquee behavior=scroll direction="left" scrollamount="5">
										<div class="intro-x mt-3 text-white text-xs font-bold text-center">SILAKAN MASUKKAN <span class="text-yellow-300">NIK </span> DAN <span class="text-yellow-300">PASSWORD</span> SERTA <span class="text-yellow-300">CAPTCHA</span> DENGAN BENAR
										</div>
									</marquee>
									<?*/?>
									<button class="mt-5 bg-green-600 hover:bg-yellow-300 text-white font-bold w-full p-3 rounded-xl tracking-wide">
										MASUK
									</button>
								</form>
								<div class="my-1">
									<div class="form-inline w-full place-content-end">
										<div class="intro-x">
											<a href="<?=base_url()?>/home/lupa_password" class="p-2 intro-x btn bg-green-300 text-black-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_lupa_password" data-hidden="form_login">
												Lupa Password
											</a>
										</div>
									</div>
								</div>
								<?/*?>
								<div class="my-1">
									<div class="form-inline w-full place-content-end">
										<div class="intro-x">
											<a href="<?=base_url()?>/home/daftar" class="p-2 intro-x btn bg-green-200 text-black-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_daftar" data-hidden="form_login">
												Daftar Akun
											</a>
										</div>
									</div>
								</div>
								<?*/?>
								<div class="my-1 hidden">
									<div class="form-inline w-full place-content-end">
										<div class="intro-x">
											<a href="<?=base_url()?>/home/renew_password" class="p-2 intro-x btn bg-green-300 text-green-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_renew_password" data-hidden="form_login" id="halRenewPass">
												Perbaharui Password
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?
						$date = date("d-m-Y");
						$date2 = date("d-m-Y h:i:s");
						$date = strtotime($date);
						$date = date("l", $date);
						$date = strtolower($date);
						if($date == "saturday" || $date == "sunday" || $validasiTanggal == "Tanggal Libur") {
							$hariLibur = "YA";
						} else {
							$hariLibur = "TIDAK";
						}
						?>
						
						<div class="mx-8 bg-red-700 bg-opacity-100 rounded-lg">
							<div class="m-5">
								<div class="grid xl:grid-cols- lg:grid-cols-1 md:grid-cols-2 sm:grid-cols-2 gap-x-2 gap-y-1 mt-3">
									<?if($hariLibur == "TIDAK"){?>
										<div class="intro-x mt-3">
											<a href="<?=base_url()?>/home/daftar" class="p-2 intro-x btn bg-green-500 text-yelow-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_daftar" data-hidden="form_login">
												Daftar Akun
											</a>
										</div>
										<?/*
										<div class="intro-x mt-3">
											<a href="<?=base_url()?>/home/kedatangan" class="p-2 intro-x btn bg-green-500 text-black-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_kedatangan" data-hidden="form_login">
												Kedatangan Dari Luar Kabupaten Bekasi
											</a>
										</div>
										*/?>
									<?}?>
									<?if($hariLibur == "YA"){?>
										<?/*
										<div class="intro-x mt-3">
											<div class="btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full h-full cursor-default">
												Pembuatan Akun & Kedatangan hanya di hari Senin s/d Jum'at.<br>Sedangkan hari Sabtu, Minggu dan tanggal merah libur
											</div>
										</div>
										*/?>
										<div class="intro-x mt-3">
											<div class="btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full h-full cursor-default">
												Pembuatan Akun hanya di hari Senin s/d Jum'at.<br>Sedangkan hari Sabtu, Minggu dan tanggal merah libur
											</div>
										</div>
									<?}?>
								</div>

								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-2 sm:grid-cols-2 gap-x-1 gap-y-1 mt-3">
									<?/*?>
									<?if($hariLibur == "TIDAK"){?>
									<div class="intro-y col-span-12 lg:col-span-6 mt-2">
										<a href="<?=base_url()?>/home/daftar" class="btn bg-red-300 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-small md:text-base md:font-bold w-full flex-row sm:flex-col" data-component="ajaxLink" data-target="form_daftar" data-hidden="form_login">
											<div class="w-full flex place-content-center text-center items-center justify-center h-16 sm:h-28">
												<img class="relative w-full h-16 sm:h-28" src="<?=base_url().'/template/images/dokumen/MENU_PERMOHONAN.svg'.'?_='.time();?>">
											</div>
											<div class="w-full flex place-content-center text-center items-center justify-center">
												Membuat Akun
											</div>
										</a>
									</div>
									<div class="intro-y col-span-12 lg:col-span-6 mt-2">
										<a href="<?=base_url()?>/home/kedatangan" class="btn bg-blue-300 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-small md:text-base md:font-bold w-full flex-row sm:flex-col" data-component="ajaxLink" data-target="form_kedatangan" data-hidden="form_login">
											<div class="w-full flex place-content-center text-center items-center justify-center h-16 sm:h-28">
												<img class="relative w-full h-16 sm:h-28" src="<?=base_url().'/template/images/dokumen/MENU_PERMOHONAN.svg'.'?_='.time();?>">
											</div>
											<div class="w-full flex place-content-center text-center items-center justify-center">
												Kedatangan Dari Luar Kabupaten Bekasi
											</div>
										</a>
									</div>
									<?}?>
									<?if($hariLibur == "YA"){?>
										<div class="iintro-y col-span-12 lg:col-span-6 mt-2">
											<div class="btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full h-full cursor-default">
												Pembuatan Akun & Kedatangan hanya di hari Senin s/d Jum'at.<br>Sedangkan hari Sabtu, Minggu dan tanggal merah libur
											</div>
										</div>
									<?}?>
									<div class="intro-y col-span-12 lg:col-span-6 mt-2">
										<a href="https://sidanta.bekasikab.go.id/Sidanta/" class="btn bg-green-300 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-small md:text-base md:font-bold w-full flex-row sm:flex-col">
											<div class="w-full flex place-content-center text-center items-center justify-center h-16 sm:h-28">
												<img class="relative w-full h-16 sm:h-28" src="<?=base_url().'/template/images/dokumen/MENU_PERMOHONAN.svg'.'?_='.time();?>">
											</div>
											<div class="w-full flex place-content-center text-center items-center justify-center">
												SIDANTA
											</div>
										</a>
									</div>
									<div class="intro-y col-span-12 lg:col-span-6 mt-2">
										<a href="https://disdukcapil.bekasikab.go.id/" class="btn bg-gray-300 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-small md:text-base md:font-bold w-full flex-row sm:flex-col">
											<div class="w-full flex place-content-center text-center items-center justify-center h-16 sm:h-28">
												<img class="relative w-full h-16 sm:h-28" src="<?=base_url().'/template/images/dokumen/MENU_PERMOHONAN.svg'.'?_='.time();?>">
											</div>
											<div class="w-full flex place-content-center text-center items-center justify-center">
												Halaman Utama
											</div>
										</a>
									</div>
									<?*/?>
									
									<?/*?>
									<div class="intro-x mt-3">
										<a href="<?=base_url()?>/home/lapor" class="p-2 intro-x btn bg-indigo-300 text-indigo-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_kedatangan" data-hidden="form_login" id="halLapor">
											Lapor Keluhan Aplikasi SITEPAK? Klik Disini
										</a>
									</div>
									<?*/?>
									<div class="grid grid-cols-2 gap-3 mx-4 mt-4">
										<a href="https://sidanta.bekasikab.go.id/Sidanta/" class="bg-white shadow-md rounded-xl p-4 text-center text-sm font-semibold hover:bg-yellow-200">
											SIDANTA
										</a>
										<a href="https://disdukcapil.bekasikab.go.id/" class="bg-white shadow-md rounded-xl p-4 text-center text-sm font-semibold hover:bg-yellow-200">
											Website
										</a>
										<a href="https://s.id/IKANGAUL" class="bg-white shadow-md rounded-xl p-4 text-center text-sm font-semibold hover:bg-yellow-200">
											IKD Via Zoom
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
<div id="form_daftar"></div>
<div id="form_kedatangan"></div>
<div id="form_aktivasi"></div>
<div id="form_aktivasi_kedatangan"></div>
<div id="form_pantau_kedatangan"></div>
<div id="form_lupa_password"></div>
<div id="form_renew_password"></div>
<div id="form_lapor"></div>

<script type="text/javascript">
	cash(function(){
		cash("#image_captcha_login").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
		});
		cash("#image_captcha_login").on("load",function(){
			app.hideLoading();
		});
		cash('#image_captcha_login').trigger('click');
		
		//cash('#image_captcha_daftar').trigger('click');
		//cash('#image_captcha_lupa_password').trigger('click');
		//cash('#image_captcha_renew_password').trigger('click');
		//cash('#image_captcha_kedatangan').trigger('click');
		//cash('#image_captcha_pantau_kedatangan').trigger('click');
	});
</script>