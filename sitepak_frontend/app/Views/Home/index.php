<!DOCTYPE html>
<html lang="en" class="light">
	<head>
		<meta charset="utf-8">
		<link href="<?=base_url()?>/custom/images/logo_kab_bekasi_256.gif" rel="shortcut icon">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="SITEPAK">
		<meta name="keywords" content="sitepak, disdukcapil, bekasi">
		<meta name="sitepak" content="sitepak">
		<title>SITEPAK v.1.3.1 - Disdukcapil Kabupaten Bekasi</title>
		<link rel="stylesheet" href="<?=base_url()?>/template/css/app.css" />
		<link rel="stylesheet" href="<?=base_url()?>/custom/css/app.css" />
		<link rel="stylesheet" href="<?=base_url()?>/custom/css/litepicker.css" />
    </head>	
	<body class="login-custome p-0">
		<div class="container_custome" id="login-page">
			<div class="flex flex-col h-screen p-3 overflow-x-auto">
				<div class="flex-none h-auto">
					<div class="intro-x flex flex-col lg:flex-row place-content-center align-center text-center items-center bg-transparent bg-red-700 bg-opacity-100 rounded-lg p-3">
						<div class="w-full lg:w-16 flex place-content-center items-center">
							<div class="w-16 h-16 lg:w-16 lg:h-16 image-fit">
								<img alt="" class="" src="<?=base_url()?>/custom/images/logo_kab_bekasi_512.png">
							</div>
						</div>
						<div class="w-full lg:ml-2 lg:mr-auto text-center lg:text-left mt-2 lg:mt-0">
							<div class="text-sm lg:text-base font-bold leading-tight text-white -mt-0.5">Dinas Kependudukan Dan Pencatatan Sipil</div>
							<div class="text-sm lg:text-base font-bold leading-tight text-white -mt-0.5">Pemerintah Kabupaten Bekasi</div>
						</div>
						<div class="w-full lg:ml-2 lg:mr-auto text-center lg:text-right mt-2 lg:mt-0">
							<div class="text-sm lg:text-base font-bold leading-tight text-white">SITEPAK</div>
							<div class="text-sm lg:text-base font-bold leading-tight text-yellow-300 -mt-0.5">Sistem Informasi Terpadu</div>
							<div class="text-sm lg:text-base font-bold leading-tight text-yellow-300 -mt-0.5">Pelayanan Administrasi Kependudukan</div>
						</div>
					</div>
				</div>
				<div class="flex-grow place-content-center align-items-center text-center items-center justify-center">
					<div id="form_index">
						<div class="w-full grid xl:grid-cols-3 lg:grid-cols-5 gap-2">
							<div class="xl:col-start-2 xl:col-end-3 lg:col-start-2 lg:col-end-5 flex flex-col">
								<div class="my-auto mx-auto w-full">
									<div class="w-full intro-x overflow-hidden font-bold">
										<div class="grid grid-cols-1 gap-2">
											<div class="mx-8">
												<div class="form-inline w-full place-content-center">
													<a href="<?=base_url()?>/home/login" class="p-2 intro-x btn bg-blue-300 text-blue-700 hover:bg-yellow-300 hover:text-yellow-700 box flex items-center ml-auto sm:ml-0 text-xs" data-component="ajaxLink" data-target="form_index_2" data-hidden="form_index" id="ke_form_login">
														Login
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div id="form_index_2"></div>
				</div>
				<div class="flex-none h-auto">
					<div class="intro-x flex flex-col lg:flex-row place-content-center align-center text-center items-center bg-transparent bg-opacity-0 rounded-lg p-3">
						<div class="font-bold text-green-900">
							<div class="intro-x text-xs text-center mx-5">Copyright &#169; <?=date("Y")?> SITEPAK v 1.3.1<br><a href="https://disdukcapil.bekasikab.go.id/" target="_blank" class="text-red-700">Disdukcapil Kabupaten Bekasi</a><br>All Rights Reserved</div>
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
		
		<div id="success-notification" class="toastify-content hidden flex flex-row items-center justify-center">
			<i data-feather="check-circle" class="text-theme-2 w-10 h-10 mr-2"></i>
			<span class="text-theme-2 text-lg font-bold" id="success-text">Data Sudah Tersimpan</span>
		</div>
		
		<div id="inline-warning" class="hidden">
			<div class="alert alert-danger-soft bg-red-200 show flex items-center m-5" role="alert">
				<i data-feather="alert-octagon" class="w-5 h-5 mr-2"></i>
				<span class="inlinetext text-xs lg:text-lg font-bold">Awesome alert with icon</span>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
					<i data-feather="x" class="w-5 h-5"></i>
				</button>
			</div>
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
		<script src="<?=base_url()?>/custom/js/litepicker.js"></script>
		
		<script type="text/javascript">
			cash(function(){
				formCari.onAjax("login-page");
				inputPassword.onAjax("login-page");
				feather.replace({
					"stroke-width": 1.5,
				});
				
				cash("#ke_form_login").trigger("click");
			});
		</script>
	</body>
</html>