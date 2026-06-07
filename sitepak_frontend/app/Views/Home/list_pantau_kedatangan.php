<?
$listData = json_decode($data,true);
?>

<script type="text/javascript">
	cash(function(){
		cash('#image_captcha_login').trigger('click');
		cash('#image_captcha_daftar').trigger('click');
		cash('#image_captcha_lupa_password').trigger('click');
		cash('#image_captcha_renew_password').trigger('click');
		cash('#image_captcha_kedatangan').trigger('click');
		cash('#image_captcha_pantau_kedatangan').trigger('click');
		cash('#captchaPantauKedatangan').val('');
	});
</script>

<div class="intro-y col-span-12 sm:col-span-12 md:col-span-12 lg:col-span-12 xl:col-span-12 m-5">
	<div class="tab-content">
		<div class="mb-2 text-white text-right">
			<a href="javascript:;" class="text-white hover:text-red-300 text-xs font-bold border-none tooltip" data-placement="left" data-theme="light" title="Tutup Halaman Riwayat Pengajuan" id="tutupRiwayatPindahDatang">
				<i data-feather="x-circle" class="ml-2 w-7 h-7 lg:w-10 lg:h-10"></i>
			</a>
		</div>
		<div class="text-xs lg:text-base font-bold lg:-mt-2 text-center items-center justify-center text-white">RIWAYAT PENGAJUAN</div>
		<div class="text-xs lg:text-base font-bold lg:-mt-2 text-center items-center justify-center text-white">PERMOHONAN KEDATANGAN</div>
		<div class="text-xs lg:text-base font-bold lg:-mt-2 text-center items-center justify-center text-white">DARI LUAR KABUPATEN BEKASI</div>
		<div class="grid grid-cols-12 gap-2">
			<?
			foreach($listData as $key=>$dataPermohonan):
			if($dataPermohonan['status'] == 1){
				$status = "<span class='text-yellow-500'>Permohonan Sedang Proses Verifikasi</span>";
				$warna = "yellow-500";
				$warnaBox = "from-yellow-100 to-yellow-200";
			}elseif($dataPermohonan['status'] == 2){
				$status = "<span class='text-blue-500'>Permohonan Sudah Terverifikasi</span>";
				$warna = "blue-500";
				$warnaBox = "from-blue-100 to-blue-200";
			}elseif($dataPermohonan['status'] == 3){
				$status = "<span class='text-green-700'>Dokumen Sudah Selesai, Silakan Cek E-Mail Yang Didaftarkan Secara Berkala</span>";
				$warna = "green-700";
				$warnaBox = "from-green-100 to-green-200";
			}else{
				$status = "<span class='text-red-700'>Permohonan Ditolak</span>";
				$warna = "red-700";
				$warnaBox = "from-red-100 to-red-200";
			}
			$date = date_create($dataPermohonan['tgl_permohonan']['date']);
			
			if($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN PINDAH KEDATANGAN"){
				if($dataPermohonan['alasan_penolakan'] == 1){
					$alasanTolak = "PERSYARATAN TIDAK SESUAI";
				}elseif($dataPermohonan['alasan_penolakan'] == 2){
					$alasanTolak = "FOTO BERKAS PERSYARATAN TIDAK JELAS";
				}elseif($dataPermohonan['alasan_penolakan'] == 3){
					$alasanTolak = "DATA TIDAK SESUAI";
				}elseif($dataPermohonan['alasan_penolakan'] == 4){
					$alasanTolak = "LAINNYA";
				}else{
					$alasanTolak = "TIDAK TERDEFINISI";
				}
				
				$redaksiAlasan = "Jenis Kepindahan";
				if($dataPermohonan['alasan'] == 1){
					$alasanCetak = "Kepala Keluarga";
				}elseif($dataPermohonan['alasan'] == 2){
					$alasanCetak = "Kepala Keluarga Dan Seluruh Anggota Keluarga";
				}elseif($dataPermohonan['alasan'] == 3){
					$alasanCetak = "Kepala Keluarga Dan Sebagian Anggota Keluarga";
				}elseif($dataPermohonan['alasan'] == 4){
					$alasanCetak = "Sebagian Anggota Keluarga";
				}else{
					$alasanCetak = "Tidak Terdefinisi";
				}
			}
			
			
			?>
			<div class="col-span-12 sm:col-span-12 md:col-span-12 lg:col-span-12 xl:col-span-12 mt-1">
				<div class="px-0">
					<div class="box zoom-in bg-gradient-to-b <?=$warnaBox;?> p-2 cursor-default">
						<div id="cetak_<?=$dataPermohonan['id_permohonan'];?>">					
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
								ID Permohonan
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-center items-center justify-center mt-0 lg:-mt-2 leading-none text-<?=$warna;?>">
								<?=str_replace("_"," ",$dataPermohonan['id_permohonan']);?><br>
							</div>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
								Nomor Surat Pindah / SKPWNI
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-center items-center justify-center mt-0 lg:-mt-2 leading-none">
								<?=$dataPermohonan['no_skpwni'];?>
							</div>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
								NIK
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-center items-center justify-center mt-0 lg:-mt-2 leading-none">
								<?=$dataPermohonan['nik'];?>
							</div>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
								Nama
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-center items-center justify-center mt-0 lg:-mt-2 leading-none">
								<?=$dataPermohonan['nama'];?>
							</div>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
								Tanggal Permohonan
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-center items-center justify-center mt-0 lg:-mt-1 leading-none">
								<?=date_format($date, 'd-m-Y H:i:s');?>
							</div>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
								Status Permohonan
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-center items-center justify-center mt-0 lg:-mt-2 leading-none">
								<?=$status;?>
							</div>
							
							<?if($dataPermohonan['status'] == 9){?>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-left items-center justify-center mt-2 ml-2">
								Alasan Penolakan
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-left items-center justify-center mt-0 lg:-mt-2 ml-6 leading-none">
								<?=$alasanTolak;?>
							</div>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-left items-center justify-center mt-2 ml-2">
								Catatan
							</div>
							<div class="text-xs font-extrabold lg:text-sm xl:text-sm text-left items-center justify-center mt-0 lg:-mt-2 ml-6 leading-none">
								<?=$dataPermohonan['pesan'];?>
							</div>
							<?}?>
						</div>
						<?if($dataPermohonan['status'] == 3 && $listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN PINDAH KEDATANGAN" ){?>
							<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700 cetak_permohonan" id="<?=$dataPermohonan['id_permohonan'];?>">
								CETAK RESI PENGAMBILAN
							</button>
							<div class="text-xs font-bold lg:text-sm xl:text-sm text-center items-center justify-center mt-2">
							Silakan berikan ulasan Anda dengan klik Link dibawah ini
								<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">
									<a href='https://www.google.com/maps/place/Dinas+Kependudukan+dan+Catatan+Sipil+Kabupaten+Bekasi+1/@-6.3656432,107.1746316,17z/data=!4m8!3m7!1s0x2e699be0e723f74b:0xa6c7b6a84003a947!8m2!3d-6.3656432!4d107.1746316!9m1!1b1!16s%2Fg%2F11cjh_0syc?hl=id' target='_blank'>DISDUKCAPIL</a>
								</button>
							</div>
						<?}?>
					</div>
				</div>
			</div>
			<?endforeach;?>
		</div>
	</div>
</div>

<script type="text/javascript">
	cash(function(){
		cash("#tutupRiwayatPindahDatang").on("click",function(){
			cash("#form_list_pantau_kedatangan").hide();
		});
		window.jsPDF = window.jspdf.jsPDF;
		let doc = new jsPDF();
		cash(".cetak_permohonan").on("click",function(){
			console.log(this);
			let idPermohonan=cash(this).attr("id");
			let elementHtml=document.querySelector("#cetak_"+idPermohonan);
			doc.html(elementHtml, {
				callback: function(doc) {
					// Save the PDF
					doc.save('resi-sitepak.pdf');
				},
				margin: [10, 10, 10, 10],
				autoPaging: 'text',
				x: 0,
				y: 0,
				width: 190, //target width in the PDF document
				windowWidth: 675 //window width in CSS pixels
			});	
		});
	});
</script>