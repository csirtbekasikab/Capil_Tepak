<script>
document.addEventListener('DOMContentLoaded', function () {
    const elements = document.querySelectorAll('.watermarkedKK');
    elements.forEach(function (el) {
        const baseText = el.dataset.watermark || "";
        el.dataset.watermark = (baseText + " ").repeat(4000);
    });
});
</script>
<div class="box rounded-xl p-5 mt-3" id="hal_1">
	<div class="text-center block lg:hidden mb-2">
		<div class="text-green-900 text-xxs font-medium">Sistem Informasi Terpadu Pelayanan Administrasi Kependudukan</div>
		<div class="text-green-900 text-xs font-bold">Dinas Kependudukan Dan Pencatatan Sipil</div>
		<div class="text-green-900 text-xxs font-medium">Pemerintah Kabupaten Bekasi</div>
	</div>
	
	<div class="col-span-12">
		<?/*?>
		<marquee class="text-green-900 text-sm font-bold md:text-xl md:font-bold" scrollamount="5"></marquee>
		<?*/?>
		<div class="text-green-900 text-sm font-bold md:text-xl md:font-bold flex items-center justify-center">
			Selamat Datang di Aplikasi Sistem Informasi Terpadu Pelayanan Administrasi Kependudukan (SITEPAK)
		</div>
	</div>
	<div class="px-5 pt-5">
		<div class="flex flex-col lg:flex-row border-b border-gray-200 pb-5 -mx-5">
			<div class="flex flex-1 place-content-center items-center">
				<div class="grid grid-cols-12 gap-2">
					<div class="col-span-12 flex place-content-center">
						<div class="w-32 h-32 flex-none image-fit relative">
							<?
							if($doc_foto_profil == 0 || !file_exists(getcwd()."/".$path_foto_profil)){
								$srcFotoProfil = base_url().'/template/images/users_profile/default.png'.'?_='.time();
							}else{
								$srcFotoProfil = base_url().'/'.$path_foto_profil.'?_='.time();
							}
							?>
							<img class="rounded-full zoom-in transform tooltip" src="<?=$srcFotoProfil;?>" data-action="zoom" title="Lihat Foto Profil">
							<div class="absolute mb-1 mr-1 flex items-center justify-center bottom-0 right-0">
								<a href="<?=base_url()?>/Beranda/Personal/ubahFotoProfil" class="bg-theme-1 hover:bg-yellow-300 hover:text-yellow-700 rounded-full p-1 lg:p-2 ml-1 text-white flex items-center block tooltip" title="Ubah Foto Profil" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1" id="ubahFotoProfil">
									<i data-feather="settings" class="w-5 h-5 text-xs lg:text-base"></i>
								</a>
							</div>
						</div>
					</div>
					<div class="col-span-12 flex place-content-center">
						<span class="text-xs lg:text-base font-bold"><?if($nama_lengkap == NULL){echo "-";}else{echo $nama_lengkap;};?></span>
					</div>
					<div class="col-span-12 flex place-content-left items-center justify-left">
						<span class="text-xs lg:text-base font-bold"><i data-feather="phone" class="w-5 h-5 mr-2"></i><?if($hp == NULL){echo "-";}else{echo "+62".$hp;};?></span>
						<a href="<?=base_url()?>/Beranda/Personal/ubahNoHp" class="bg-theme-1 hover:bg-yellow-300 hover:text-yellow-700 rounded-full p-1 lg:p-2 ml-1 text-white flex items-center block tooltip" title="Ubah Nomor Handphone" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1" id="ubahNoHp">
							<i data-feather="settings" class="w-5 h-5 text-xs lg:text-base"></i>
						</a>
					</div>
					<div class="col-span-12 flex place-content-left items-center justify-left">
						<span class="text-xs lg:text-base font-bold"><i data-feather="mail" class="w-5 h-5 mr-2"></i><?if($email == NULL){echo "-";}else{echo $email;};?></span>
						<a href="<?=base_url()?>/Beranda/Personal/ubahEmail" class="bg-theme-1 hover:bg-yellow-300 hover:text-yellow-700 rounded-full p-1 lg:p-2 ml-1 text-white flex items-center block tooltip" title="Ubah E-mail" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1" id="ubahEmail">
							<i data-feather="settings" class="w-5 h-5 text-xs lg:text-base"></i>
						</a>
					</div>
					<div class="col-span-12 flex place-content-left items-center justify-left">
						<span class="text-xs lg:text-base font-bold"><i data-feather="lock" class="w-5 h-5 mr-2"></i>Password</span>
						<a href="<?=base_url()?>/Beranda/Personal/ubahPassword" class="bg-theme-1 hover:bg-yellow-300 hover:text-yellow-700 rounded-full p-1 lg:p-2 ml-1 text-white flex items-center block tooltip" title="Ubah Password" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1" id="ubahPassword">
							<i data-feather="settings" class="w-5 h-5 text-xs lg:text-base"></i>
						</a>
					</div>
					<?/*
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<a href="<?=site_url("Home/logout")?>" class="btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full flex flex-row" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
						<i data-feather="power" class="w-5 h-5 ml-1"></i> Logout
						</a>
					</div>
					*/?>
				</div>
			</div>
			<div class="mt-6 lg:mt-0 flex-1 px-5 border-l-0 border-r-0 border-t border-b lg:border-l lg:border-r lg:border-t-0 lg:border-b-0 border-gray-200 py-5 lg:py-0">
				<div class="grid grid-cols-12 gap-2">
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">NIK</div>
									<span class="text-xs lg:text-base font-bold"><?if($nik == NULL){echo "-";}else{echo $nik;};?></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">Nomor Kartu Keluarga</div>
									<span class="text-xs lg:text-base font-bold"><?if($no_kk == NULL){echo "-";}else{echo $no_kk;};?></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">Alamat</div>
									<span class="text-xs lg:text-base font-bold"><?if($alamat == NULL){echo "-";}else{echo $alamat;};?></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">Kelurahan</div>
									<span class="text-xs lg:text-base font-bold"><?if($namaKel == NULL){echo "-";}else{echo $namaKel;};?></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">Kecamatan</div>
									<span class="text-xs lg:text-base font-bold"><?if($namaKec == NULL){echo "-";}else{echo $namaKec;};?></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">Kabupaten</div>
									<span class="text-xs lg:text-base font-bold">BEKASI</span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<div class="px-2 py-0.5">
							<div class="relative flex items-center">
								<div class="ml-0">
									<div class="text-xs lg:text-base font-normal">Provinsi</div>
									<span class="text-xs lg:text-base font-bold">JAWA BARAT</span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<a href="<?=base_url()?>/Beranda/Personal/ubahProfil" class="btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full flex flex-row" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
							Perbaharui Data Alamat<i data-feather="settings" class="w-5 h-5 ml-1"></i>
						</a>
					</div>
				</div>
			</div>
			<div class="mt-6 lg:mt-0 flex flex-1 px-5 py-5 lg:py-0 place-content-center items-center">
				<div class="grid grid-cols-12 gap-2 w-full">
					<?if($doc_kk == 0){?>
					<div class="col-span-12">
						<a href="<?=base_url()?>/Beranda/Personal/upload_kk" class="p-2 btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
							Silakan upload Kartu Keluarga terakhir disini
						</a>
					</div>
					<?
					}else{
						$session = service("session");
						$date = date('d-m-Y H:i:s');
					?>
					<div class="col-span-12 px-5 flex flex-col place-content-center items-center watermarkedKKk" data-watermark="<?=$session->get('nik')." ".$session->get('nama_lengkap')." ".$date;?>">
						<div class="w-56 h-56 sm:w-60 sm:h-60 lg:w-60 lg:h-60 xl:w-96 xl:h-96 flex-none image-fit relative tooltip" title="Lihat Kartu Keluarga">
							<?
							if(!file_exists(getcwd()."/".$path_kk)){
								$srcKk = base_url().'/upload/kk_not_found.jpg'.'?_='.time();
							}else{
								$srcKk = base_url().'/'.$path_kk.'?_='.time();
							}
							?>
							<img class="rounded-lg zoom-in transform" src="<?=$srcKk;?>" data-action="zoom">
						</div>
						<?if(!file_exists(getcwd()."/".$path_kk)){?>
						<a href="<?=base_url()?>/Beranda/Personal/upload_kk" class="p-2 btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full mt-2" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
							Silakan upload ulang Kartu Keluarga terakhir disini
						</a>
						<?}?>
					</div>
					<div class="col-span-12 box rounded-lg bg-gradient-to-b from-green-300 to-green-400 hover:bg-gradient-to-t hover:from-green-600 hover:to-green-500 hover:text-white">
						<a href="<?=base_url()?>/Beranda/Personal/upload_kk" class="btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full flex flex-row" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
							Perbaharui Kartu Keluarga<i data-feather="settings" class="w-5 h-5 ml-1"></i>
						</a>
					</div>
					<?}?>
				</div>
			</div>
		</div>
	</div>
	<div class="mt-2 grid grid-cols-12 gap-2">
		<?if($doc_kk == 0){?>
		<div class="col-span-12">
			<a class="p-2 btn bg-green-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full"	>
				Silakan upload Kartu Keluarga terlebih dahulu agar dapat melanjutkan Pelayanan
			</a>
		</div>
		<?
		}else{
			$session = service("session");
			$date = date('d-m-Y H:i:s');
		?>
		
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
		<?if($hariLibur == "TIDAK"){?>
		<div class="intro-y col-span-12 lg:col-span-6 mt-2">
			<a href="<?=base_url()?>/Beranda/Personal/menu_permohonan" class="btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full flex-row sm:flex-col" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
				<div class="w-full flex place-content-center text-center items-center justify-center h-16 sm:h-28">
					<img class="relative w-full h-16 sm:h-28" src="<?=base_url().'/template/images/dokumen/MENU_PERMOHONAN.svg'.'?_='.time();?>">
				</div>
				<div class="w-full flex place-content-center text-center items-center justify-center">
					Mulai Pengajuan Permohonan
				</div>
			</a>
		</div>
		<?}?>
		<?if($hariLibur == "YA"){?>
		<div class="intro-y col-span-12 lg:col-span-6 mt-2">
			<div class="btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full h-full cursor-default">
				Pelayanan SITEPAK hanya melayani di hari Senin s/d Jum'at.<br>Sedangkan hari Sabtu, Minggu dan tanggal merah tutup
			</div>
		</div>
		<?}?>
		<?}?>
		<div class="intro-y col-span-12 lg:col-span-6 mt-2">
			<a href="<?=base_url()?>/Beranda/Personal/pantau_permohonan" class="btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box text-xs font-medium md:text-base md:font-bold w-full flex flex-row sm:flex-col" data-component="ajaxLink" data-target="hal_2" data-hidden="hal_1">
				<div class="w-full flex place-content-center text-center items-center justify-center h-16 sm:h-28">
					<img class="relative w-full h-16 sm:h-28" src="<?=base_url().'/template/images/dokumen/PANTAU_PERMOHONAN.svg'.'?_='.time();?>">
				</div>
				<div class="w-full flex place-content-center text-center items-center justify-center">
					Pantau Pengajuan Permohonan
				</div>
			</a>
		</div>
	</div>
</div>
<div class="" id="hal_2"></div>
<div class="" id="hal_3"></div>