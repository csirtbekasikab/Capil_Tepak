<!DOCTYPE html>
<html lang="en" class="light">
	<head>
		<meta charset="utf-8">
		<link href="<?=base_url()?>/custom/images/logo_kab_bekasi_256.gif" rel="shortcut icon">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="SITEPAK">
		<meta name="keywords" content="sitepak, disdukcapil, bekasi">
		<meta name="sitepak" content="sitepak">
		<title>SITEPAK v.1.3 - Disdukcapil Kabupaten Bekasi</title>
		<link rel="stylesheet" href="<?=base_url()?>/template/css/app.css" />
		<link rel="stylesheet" href="<?=base_url()?>/custom/css/app.css" />
    </head>	
	<body class="login-custome p-0">
		<div class="container_custome" id="login-page">
			<div class="w-full lg:fixed top-1">
				<div class="intro-x flex flex-col lg:flex-row place-content-center align-center text-center items-center bg-transparent bg-green-900 bg-opacity-70 rounded-xl p-3 mx-3">
					<div class="w-12 h-12 image-fit">
						<img alt="" class="" src="<?=base_url()?>/custom/images/logo_kab_bekasi_512.png">
					</div>
					<div class="lg:ml-2 lg:mr-auto text-center lg:text-left">
						<div class="text-white text-sm">Sistem Informasi Terpadu Pelayanan Administrasi Kependudukan</div>
						<div class="text-white text-lg -mt-1">Dinas Kependudukan Dan Pencatatan Sipil</div>
						<div class="text-white text-sm -mt-1">Pemerintah Kabupaten Bekasi</div>
					</div>
				</div>
			</div>
			
			<div id="form_login">
				<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2">
					<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 lg:flex flex-col xl:h-screen flex py-5 lg:py-0 my-10 lg:my-0">
						<div class="my-auto mx-auto bg-transparent w-full">
							<div class="w-full intro-x overflow-hidden font-bold">
								<div class="grid grid-cols-1 gap-2 place-content-center">
									<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
										<div class="m-10">
											<div class="flex py-0 lg:py-0 my-0 lg:my-0">
												<div class="my-auto mx-3 bg-transparent rounded-xl w-full">
													<div class="intro-x text-white text-3xl font-bold text-center">MASUK</div>
												</div>
											</div>
											<form data-component="formCari" action="<?=site_url("home/login")?>" method="POST" novalidate="true">
												<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-x-4 gap-y-2 mt-3">
													<div class="intro-x mt-3">
														<label class="form-label w-full text-white">NIK</label>
														<div class="form-inline">
															<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
														</div>
													</div>
													<div class="intro-x mt-3">
														<label class="form-label w-full text-white">PASSWORD</label>
														<div class="form-inline">
															<input type="password" class="login__input form-control p-2 border-white block" placeholder="Password" data-pristine-required="true" data-pristine-required-message="PASSWORD WAJIB DIISI" name="input[PASSWORD]" id="password" autocomplete="new-password">
														</div>
													</div>
													<div class="intro-x mt-3">
														<label class="form-label w-full text-white">KODE VERIFIKASI</label>
														<div class="form-inline">
															<input type="text" class="form-control p-4 border-gray-300 block" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Kode Verifikasi" data-pristine-required-message="KODE VERIFIKASI WAJIB DIISI" name="captcha">
															<img src="" class="bg-green-500 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Mengganti Kode Verifikasi" alt="Kode verifikasi" id="image-captcha">
														</div>
														<div class="form-help mt-0 ml-5 italic text-yellow-300">
															<ol class="list-disc">
																<li class="ml-3">Klik Gambar Untuk Memuat Ulang Kode Verifikasi</li>
															</ol>
														</div>
													</div>
												</div>
												<marquee behavior=scroll direction="left" scrollamount="5"><div class="intro-x mt-3 text-white text-base font-bold text-center">SILAKAN MASUKKAN <span class="text-yellow-300">NIK</span> DAN <span class="text-yellow-300">PASSWORD</span> SERTA <span class="text-yellow-300">KODE VERIFIKASI</span> DENGAN BENAR</div></marquee>
												<div class="intro-x mt-2 text-center xl:text-center">
													<button type="submit" class="btn bg-green-500 text-green-900 py-1 w-full text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">MASUK</button>
												</div>
												<?/*?><a href="<?=base_url()?>/home/main" class="intro-x btn bg-green-500 text-green-900 py-1 w-full text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-target="form_utama" data-hidden="form_login">
													MASUK
												</a><?*/?>
											</form>
											<div class="grid xl:grid-cols-2 lg:grid-cols-2 md:grid-cols-1 sm:grid-cols-1 gap-x-4 gap-y-2 mt-3">
												<div class="intro-x mt-3">
													<a href="<?=base_url()?>/home/lupa_password" class="intro-x btn bg-green-300 text-green-700 hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" data-component="ajaxLink" data-target="form_lupa_password" data-hidden="form_login">
														Lupa Password? Klik Disini
													</a>
												</div>
												<?
												$date = date("d-m-Y");
												$date2 = date("d-m-Y h:i:s");
												//$tomorrow_timestamp = strtotime("+ 2 day");
												//$date = date("Y-m-d", $tomorrow_timestamp);
												$date = strtotime($date);
												$date = date("l", $date);
												$date = strtolower($date);
												//echo $date2;
												if($date == "saturday" || $date == "sunday") {
													$hariLibur = "YA";
												} else {
													$hariLibur = "TIDAK";
												}
												?>
												<?if($hariLibur == "TIDAK"){?>
												<div class="intro-x mt-3">
													<a href="<?=base_url()?>/home/daftar" class="intro-x btn bg-red-300 text-red-700 hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" data-component="ajaxLink" data-target="form_daftar" data-hidden="form_login">
														Belum Memiliki Akun, Klik Daftar Disini
													</a>
												</div>
												<?}?>
												<!--<div class="intro-x mt-3">
													<a href="<?=base_url()?>/home/daftar" class="intro-x btn bg-red-300 text-red-700 hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" data-component="ajaxLink" data-target="form_daftar" data-hidden="form_login">
														Belum Memiliki Akun, Klik Daftar Disini
													</a>
												</div>-->
												<div class="intro-x mt-3">
													<a href="/Gp" class="intro-x btn bg-blue-300 text-blue-700 hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0">
														HALAMAN UTAMA
													</a>
												</div>
												<!--<div class="intro-x mt-3">
													<a href="https://s.id/Hcipy" id="yyy" class="intro-x btn bg-gray-300 text-gray-900 hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" target="_blank">
														Untuk Persyaratan, Klik Disini
													</a>
												</div>
												<div class="intro-x mt-3">
													<a href="https://docs.google.com/forms/d/e/1FAIpQLSdUEuw4Q1p_K5Xlx5Cn6jmS73QsctlKUNuyPuYeSgfXCPZTIw/viewform" id="yyy" class="intro-x btn bg-purple-300 text-black-900 hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" target="_blank">
														Pendaftaran IKD Online, Klik Disini
													</a>
												</div>-->
												<?/*?>
												<div class="intro-x mt-3">
													<a href="<?=base_url()?>/home/renew_password" class="intro-x btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" data-component="ajaxLink" data-target="form_renew_password" data-hidden="form_login">
														Perbaharui Password? Klik Disini
													</a>
												</div>
												<?*/?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="form_utama"></div>
			<div id="form_daftar"></div>
			<div id="form_aktivasi"></div>
			<div id="form_lupa_password"></div>
			<div id="form_renew_password"></div>
			
			
			<div class="w-full lg:fixed bottom-1">
				<div class="intro-x grid grid-cols-1 gap-0">
					<div class="bg-transparent bg-green-900 bg-opacity-0 rounded-xl mx-3">
						<div class="my-2">
							<div class="font-bold text-green-900">
								<div class="intro-x text-xs text-center md:text-right mx-5">Copyright &#169; <?=date("Y")?> SITEPAK v 1.3 <a href="https://disdukcapil.bekasikab.go.id/" target="_blank" class="text-green-500">Disdukcapil Kabupaten Bekasi</a>. All Rights Reserved</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div id="modal-warning" class="modal" tabindex="-1" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-body p-0">
						<div class="p-5 text-center">
							<i data-feather="x-circle" class="w-16 h-16 text-red-700 mx-auto mt-3"></i>
							<div id="warning-text" class="text-red-700 mt-3">Terjadi Kesalahan!</div>
						</div>
						<div class="px-5 pb-8 text-center">
							<button type="button" data-dismiss="modal" class="btn w-24 btn-danger" id="warning-ok">Ok</button>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div id="loading" wire:loading class="fixed top-0 left-0 right-0 bottom-0 w-full h-full z-50 overflow-hidden bg-gray-700 opacity-75 flex flex-col items-center justify-center hidden">
			<i data-loading-icon="ball-triangle" data-color="white" class="w-10 h-10"></i>
			<h2 class="text-center text-white text-xl font-semibold">Sedang Proses...</h2>
		</div>
		
		<div id="success-notification" class="toastify-content hidden flex flex-col sm:flex-row">
			<i data-feather="check-circle" class="text-theme-2 w-10 h-10 mr-2"></i>
			<span class="text-theme-2 text-lg font-bold flex items-center justify-center" id="success-text">Data Sudah Tersimpan</span>
		</div>
		
		<script src="<?=base_url()?>/template/js/app.js"></script>
		<script src="<?=base_url()?>/custom/js/inputmask/inputmask.min.js"></script>
		<script src="<?=base_url()?>/custom/js/component/base_component.js"></script>
		<script src="<?=base_url()?>/custom/js/component/ajax_link.js"></script>
		<script src="<?=base_url()?>/custom/js/component/back_link.js"></script>
		<script src="<?=base_url()?>/custom/js/component/form_cari.js"></script>
		<script src="<?=base_url()?>/custom/js/component/form_input.js"></script>
		<script src="<?=base_url()?>/custom/js/component/form_paging.js"></script>
		<script src="<?=base_url()?>/custom/js/component/dropdown_wilayah.js"></script>
		<script src="<?=base_url()?>/custom/js/component/menu_link.js"></script>
		<script src="<?=base_url()?>/custom/js/component/button_cari.js"></script>
		<script src="<?=base_url()?>/custom/js/component/input_password.js"></script>
		<script src="<?=base_url()?>/custom/js/component/confirm_link.js"></script>
		<script src="<?=base_url()?>/custom/js/component/list_access.js"></script>
		<script src="<?=base_url()?>/custom/js/field/base_field.js"></script>
		<script src="<?=base_url()?>/custom/js/field/field_wilayah.js"></script>
		<script src="<?=base_url()?>/custom/js/field/field_tail.js"></script>
		<script src="<?=base_url()?>/custom/js/app.js"></script>
		
		<script type="text/javascript">
			cash(function(){
				formCari.onAjax("login-page");
				inputPassword.onAjax("login-page");
				cash("#remember-me").on("change",function(){
					if(cash(this).is(":checked")){
						cash("#user_id").attr("autocomplete","on");
					}else{
						cash("#user_id").attr("autocomplete","off");
					}
				});
				feather.replace({
					"stroke-width": 1.5,
				});
				cash("#image-captcha").on("click",function(){
					cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
					app.showLoading();
                });
				cash("#image-captcha").on("load",function(){
					app.hideLoading();
				});
				cash("#image-captcha").trigger("click");
			});
		</script>

	</body>
	
</html>