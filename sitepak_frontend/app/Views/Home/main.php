<?
$session = service("session");
$parser=service("parser");
?>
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
		<?/*<link rel="stylesheet" href="<?=base_url()?>/custom/css/litepicker.css" />*/?>
		<script src="https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.umd.min.js"></script>
    </head>
	<body class="main p-2">
		<div class="flex">
            <div class="content p-2">
				<div class="col-span-12">
					<div class="flex flex-row items-center p-1 border-b-4 border-green-900">
						<div class="w-20 h-20 image-fit mr-auto lg:mr-1">
							<img alt="" class="" src="<?=base_url()?>/custom/images/logo_kab_bekasi_512.png">
						</div>
						<div class="md:ml-2 md:mr-auto text-center md:text-left mt-3 md:mt-0 hidden lg:block">
							<div class="text-green-900 text-xs sm:text-sm font-medium">Sistem Informasi Terpadu Pelayanan Administrasi Kependudukan</div>
							<div class="text-green-900 text-base sm:text-lg font-medium">Dinas Kependudukan Dan Pencatatan Sipil</div>
							<div class="text-green-900 text-xs sm:text-sm font-medium">Pemerintah Kabupaten Bekasi</div>
						</div>
						<div class="intro-y flex -ml-2 md:ml-0 md:justify-end">
							<div class="dropdown w-12 h-12">
								<div class="dropdown-toggle w-12 h-12  rounded-lg lg:rounded-full overflow-hidden shadow-lg image-fit zoom-in place-content-center items-center justify-center bg-green-900 text-white" role="button" aria-expanded="false">
									<?
									if($doc_foto_profil == 0){
										$srcFotoProfil = base_url().'/template/images/users_profile/default.png'.'?_='.time();
									}else{
										$srcFotoProfil = base_url().'/'.$path_foto_profil.'?_='.time();
									}
									?>
									<img alt="Profile User SITEPAK" class="rounded-full zoom-in hidden lg:block" src="<?=$srcFotoProfil;?>">
									<i data-feather="align-justify" class="w-12 h-12"></i>
								</div>
								<div class="dropdown-menu w-56">
									<div class="dropdown-menu__content box bg-theme-1 text-white">
										<div class="p-4 border-b border-theme-2">
											<div class="font-medium"><?=$session->get("nik");?></div>
											<div class="text-xs text-theme-2 mt-0.5"><?=$session->get("nama_lengkap");?></div>
										</div>
										<div class="p-2">
											<a href="<?=site_url("Beranda/Personal/profile")?>" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" data-component="ajaxLink" data-target="content_2" data-hidden="content_3" id="userProfile"> <i data-feather="user" class="w-4 h-4 mr-2"></i> Profil User</a>
											<?/*
											<a href="<?=site_url("Beranda/Personal/ubahPassword")?>" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" data-component="ajaxLink" data-target="content_2" data-hidden="content_3" id="ubahPassword"> <i data-feather="lock" class="w-4 h-4 mr-2"></i> Ubah Password </a>
											
											<a href="<?=site_url("Beranda/Personal/ubahFotoProfil")?>" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" data-component="ajaxLink" data-target="content_2" data-hidden="content_3" id="ubahFotoProfil"> <i data-feather="smile" class="w-4 h-4 mr-2"></i> Ubah Foto Profil </a>
											<a href="<?=site_url("Beranda/Personal/ubahNohp")?>" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" data-component="ajaxLink" data-target="content_2" data-hidden="content_3" id="ubahNohp"> <i data-feather="lock" class="w-4 h-4 mr-2"></i> Ubah Nomor Handphone </a>
											<a href="<?=site_url("Beranda/Personal/ubahEmail")?>" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" data-component="ajaxLink" data-target="content_2" data-hidden="content_3" id="ubahEmail"> <i data-feather="lock" class="w-4 h-4 mr-2"></i> Ubah Email </a>
											<a href="<?=site_url("Beranda/Personal/ubahProfil")?>" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" data-component="ajaxLink" data-target="content_2" data-hidden="content_3" id="ubahProfil"> <i data-feather="settings" class="w-4 h-4 mr-2"></i> Ubah Profil User </a>
											*/?>
										</div>
										<div class="p-2 border-t border-theme-2">
											<a href="<?=site_url("Home/logout")?>" data-component="ajaxLink" class="flex items-center block p-2 transition duration-300 ease-in-out hover:bg-theme-3 rounded-md" data-dismiss="dropdown" id="logOut">
												<i data-feather="power" class="w-4 h-4 mr-2"></i> Logout
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
                
				<div id="content_2"></div>
				<div id="content_3"></div>
				<div id="content_4"></div>
            </div>
        </div>       
		
		<div id="modal-confirm" class="modal" data-backdrop="static" tabindex="-1" aria-hidden="undefined">
			<div class="modal-dialog modal-xl">
				<div class="modal-content">
					<div class="modal-body p-0">
						<div class="p-5 text-center">
							<div class="text-3xl mt-5"></div>
							<div class="text-gray-600 mt-2" id="confirm-text">Sudah Yakin Simpan</div>
							<i data-feather="help-circle" class="w-16 h-16 text-theme-1 mx-auto mt-3"></i>
						</div>
						<div class="px-5 pb-8 text-center">
							<button type="button" data-dismiss="modal" class="btn btn-outline-secondary w-2/5 mr-1" id="confirm-cancel">
								<i data-feather="power" class="w-4 h-4 mr-1"></i>Batal
							</button>
							<button type="button" class="btn btn-danger w-2/5 dark:border-dark-5 dark:text-gray-300" id="confirm-ok">
								<i data-feather="thumbs-up" class="w-4 h-4 mr-1"></i>Ya
							</button>							
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div id="success-notification" class="toastify-content hidden flex flex-row items-center justify-center">
			<i data-feather="check-circle" class="text-theme-2 w-10 h-10 mr-2"></i>
			<span class="text-theme-2 text-lg font-bold" id="success-text">Data Sudah Tersimpan</span>
		</div>
		
		<div id="modal-warning" class="modal" tabindex="-1" aria-hidden="undefined">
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
		
		<div id="inline-warning" class="hidden">
			<div class="alert alert-danger-soft show flex items-center my-2" role="alert">
				<i data-feather="alert-octagon" class="w-7 h-7 mr-2"></i>
				<span class="inlinetext text-lg font-bold">Awesome alert with icon</span>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
					<i data-feather="x" class="w-5 h-5"></i>
				</button>
			</div>
		</div>
		
		<button class="btn btn-warning btn-rounded-full tooltip" onclick="topFunction()" id="keAtas" title="Scroll Ke Paling Atas">
			<i data-feather="navigation-2" class="w-5 h-5 lg:w-8 lg:h-8"></i>
		</button>
		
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
		<script src="<?=base_url()?>/custom/js/jspdf.umd.js"></script>
		<script src="<?=base_url()?>/custom/js/html2canvas.min.js"></script>
		<?/*<script src="<?=base_url()?>/custom/js/file_resize.js"></script>*/?>
		<?/*<script src="<?=base_url()?>/custom/js/litepicker.js"></script>*/?>
		
		<script type="text/javascript">
			cash(function(){
				cash("#userProfile").trigger("click");
			});
			
			cash(function(){
				cash("#userProfile").on("click",function(){
					cash("#act").addClass("hidden");
				});
			});
			
			cash(function(){
				cash("#ubahPassword").on("click",function(){
					cash("#act").addClass("hidden");
				});
			});
			
			cash(function(){
				window.onpopstate = (e)=>{
					e.preventDefault();
					history.go(1);
				}
			});
			
			var buttonKeAtas = document.getElementById("keAtas");

			window.onscroll = function() {scrollFunction()};
			
			cash(document).on('keydown', function(e) { 
						if((e.ctrlKey || e.metaKey) && (e.key == "p" || e.charCode == 16 || e.charCode == 112 || e.keyCode == 80) ){
							alert("Mohon Maaf, Halaman Ini Tidak Dapat Di Print");
							e.cancelBubble = true;
							e.preventDefault();

							e.stopImmediatePropagation();
						}  
					});

			function scrollFunction() {
				if (document.body.scrollTop > 250 || document.documentElement.scrollTop > 250) {
					buttonKeAtas.style.display = "block";
				} else {
					buttonKeAtas.style.display = "none";
				}
			}

			function topFunction() {
				window.scrollTo({top: 0, behavior: 'smooth'});
			}
			
			function modeGelap() {
				var element = document.body;
				element.classList.toggle("mode-gelap");
			}
		</script>
		
		<!--Start of Tawk.to Script-->
		<script type="text/javascript">
		var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
		(function(){
		var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
		s1.async=true;
		s1.src='https://embed.tawk.to/5f2a4cd7ed9d9d26270844e0/default';
		s1.charset='UTF-8';
		s1.setAttribute('crossorigin','*');
		s0.parentNode.insertBefore(s1,s0);
		})();
		</script>
		<!--End of Tawk.to Script-->
    </body>
</html>