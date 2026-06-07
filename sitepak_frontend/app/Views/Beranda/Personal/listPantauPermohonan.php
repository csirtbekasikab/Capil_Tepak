<?
$listData = json_decode($data,true);
?>

<div class="intro-y col-span-12 sm:col-span-12 md:col-span-12 lg:col-span-12 xl:col-span-12 p-3 -mt-36">
	<div class="tab-content">
		<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center"><?=$listData[0]['jenis_permohonan'];?></div>
		<div class="grid grid-cols-12 gap-4">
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
				if($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN KARTU KELUARGA" || $listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN AKTA KELAHIRAN" || $listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN SURAT KETERANGAN PINDAH" || $listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN PEKALAHIRIA" || $listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN SALAM"){
					$status = "<span class='text-green-700'>Dokumen Sudah Selesai, Silakan Cek E-Mail Yang Didaftarkan Secara Berkala</span>";
					$warna = "green-700";
					$warnaBox = "from-green-100 to-green-200";
				}else{
					if($dataPermohonan['pengambilan'] == 1){
						$status = "<span class='text-green-700'>Selesai Dicetak, Sudah Bisa Diambil</span>";
						$warna = "green-700";
						$warnaBox = "from-green-100 to-green-200";
					}else{
						$status = "<span class='text-yellow-500'>Selesai Dicetak, Menunggu Penjemputan Oleh POS</span>";
						$warna = "yellow-500";
						$warnaBox = "from-yellow-100 to-yellow-200";
					}
				}
			}elseif($dataPermohonan['status'] == 4){
				$status = "<span class='text-yellow-500'>Selesai Dicetak, Menunggu Penjemputan Oleh POS</span>";
				$warna = "yellow-500";
				$warnaBox = "from-yellow-100 to-yellow-200";
			}elseif($dataPermohonan['status'] == 5){
				$status = "<span class='text-green-700'>Proses Pengiriman Oleh POS Ke Alamat Tujuan</span>";
				$warna = "green-700";
				$warnaBox = "from-green-100 to-green-200";
			}elseif($dataPermohonan['status'] == 6){
				$status = "<span class='text-green-700'>Selesai Dicetak, Sudah Bisa Diambil</span>";
				$warna = "green-700";
				$warnaBox = "from-green-100 to-green-200";
			}elseif($dataPermohonan['status'] == 21){
				$status = "<span class='text-green-700'>Akun IKD Sudah Teraktivasi</span>";
				$warna = "green-700";
				$warnaBox = "from-green-100 to-green-200";
			}elseif($dataPermohonan['status'] == 22){
				$status = "<span class='text-green-700'>Profil Sudah Berhasil Diperbaharui</span>";
				$warna = "green-700";
				$warnaBox = "from-green-100 to-green-200";
			}else{
				$status = "<span class='text-red-700'>Permohonan Ditolak</span>";
				$warna = "red-700";
				$warnaBox = "from-red-100 to-red-200";
			}
			$date = date_create($dataPermohonan['tgl_permohonan']['date']);
			
			if($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN KTP-EL"){
				if($dataPermohonan['alasan_penolakan'] == 1){
					$alasanTolak = "BELUM PEREKAMAN";
				}elseif($dataPermohonan['alasan_penolakan'] == 2){
					$alasanTolak = "DALAM PROSES PENUNGGALAN";
				}elseif($dataPermohonan['alasan_penolakan'] == 3){
					$alasanTolak = "DUPLIKAT DATA";
				}elseif($dataPermohonan['alasan_penolakan'] == 4){
					$alasanTolak = "PERSYARATAN TIDAK VALID";
				}elseif($dataPermohonan['alasan_penolakan'] == 5){
					$alasanTolak = "LAINNYA";
				}else{
					$alasanTolak = "TIDAK TERDEFINISI";
				}
				
				$redaksiAlasan = "Alasan Cetak";
				if($dataPermohonan['alasan'] == 1){
					$alasanCetak = "Pembuatan KTP-EL Baru";
				}elseif($dataPermohonan['alasan'] == 2){
					$alasanCetak = "KTP-EL Hilang, Membawa Surat Keterangan Hilang dari Kepolisian";
				}elseif($dataPermohonan['alasan'] == 3){
					$alasanCetak = "KTP-EL Rusak, Membawa KTPel Lamanya";
				}elseif($dataPermohonan['alasan'] == 4){
					$alasanCetak = "Perubahan Data, Membawa KTPel Lamanya";
				}else{
					$alasanCetak = "Tidak Terdefinisi";
				}
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN KIA"){
				if($dataPermohonan['alasan_penolakan'] == 1){
					$alasanTolak = "PAS PHOTO TIDAK SESUAI";
				}elseif($dataPermohonan['alasan_penolakan'] == 2){
					$alasanTolak = "NOMOR AKTA KELAHIRAN TIDAK SESUAI";
				}elseif($dataPermohonan['alasan_penolakan'] == 3){
					$alasanTolak = "SCAN AKTA KELAHIRAN TIDAK SESUAI";
				}elseif($dataPermohonan['alasan_penolakan'] == 4){
					$alasanTolak = "PERSYARATAN TIDAK VALID";
				}elseif($dataPermohonan['alasan_penolakan'] == 5){
					$alasanTolak = "LAINNYA";
				}else{
					$alasanTolak = "TIDAK TERDEFINISI";
				}
				
				$redaksiAlasan = "Alasan Cetak";
				if($dataPermohonan['alasan'] == 1){
					$alasanCetak = "Pembuatan KIA Baru";
				}elseif($dataPermohonan['alasan'] == 2){
					$alasanCetak = "KIA Hilang";
				}elseif($dataPermohonan['alasan'] == 3){
					$alasanCetak = "KIA Rusak";
				}elseif($dataPermohonan['alasan'] == 4){
					$alasanCetak = "Perubahan Data";
				}else{
					$alasanCetak = "Tidak Terdefinisi";
				}
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN KARTU KELUARGA"){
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
				
				$redaksiAlasan = "Alasan Cetak";
				if($dataPermohonan['alasan'] == 1){
					$alasanCetak = "Penambahan Jiwa";
				}elseif($dataPermohonan['alasan'] == 2){
					$alasanCetak = "Pengurangan Jiwa";
				}elseif($dataPermohonan['alasan'] == 3){
					$alasanCetak = "KK Rusak";
				}elseif($dataPermohonan['alasan'] == 4){
					$alasanCetak = "KK Hilang";
				}elseif($dataPermohonan['alasan'] == 5){
					$alasanCetak = "Perubahan Biodata Dalam KK";
				}elseif($dataPermohonan['alasan'] == 6){
					$alasanCetak = "Permohonan KK Baru Karena Membentuk Keluarga Baru";
				}else{
					$alasanCetak = "Tidak Terdefinisi";
				}
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN AKTA KELAHIRAN"){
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
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN SURAT KETERANGAN PINDAH"){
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
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN IKD"){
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
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN PEKALAHIRIA"){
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
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN SALAM"){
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
			}elseif($listData[0]['jenis_permohonan'] == "RIWAYAT PENGAJUAN PERMOHONAN PERBAHARUI PROFIL DATA ALAMAT"){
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
			}
			
			
			?>
			<div class="col-span-12 sm:col-span-12 md:col-span-12 lg:col-span-12 xl:col-span-12 mt-1">
				<div class="px-5">
					<div class="box zoom-in bg-gradient-to-b <?=$warnaBox;?> p-2 cursor-default">
						<div id="cetak_<?=$dataPermohonan['id_permohonan'];?>">
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								Jenis Permohonan
							</div>
							<div class="text-sm font-extrabold sm:text-lg md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none text-<?=$warna;?>">
								<?=str_replace("RIWAYAT PENGAJUAN PERMOHONAN ","",$listData[0]['jenis_permohonan']);?>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								ID Permohonan
							</div>
							<div class="text-sm font-extrabold sm:text-lg md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none text-<?=$warna;?>">
								<?=str_replace("_"," ",$dataPermohonan['id_permohonan']);?><br>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								NIK
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$dataPermohonan['nik'];?>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								Nomor KK
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$dataPermohonan['no_kk'];?>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								Nama
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$dataPermohonan['nama_lgkp'];?>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								Tanggal Permohonan
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=date_format($date, 'd-m-Y H:i:s');?>
							</div>
							<?if($listData[0]['jenis_permohonan'] != "RIWAYAT PENGAJUAN PERMOHONAN AKTA KELAHIRAN"){?>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								<?=$redaksiAlasan;?>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$alasanCetak;?>
							</div>
							<?}?>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								Status Permohonan
							</div>
							<div class="text-sm font-extrabold sm:text-lg md:text-lg lg:text-lg xl:text-lg text-center items-center justify-center mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$status;?>
							</div>
							
							<?if($dataPermohonan['status'] == 9){?>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-left items-center justify-center mt-2 ml-2">
								Alasan Penolakan
							</div>
							<div class="text-xs font-normal sm:text-xs md:text-sm lg:text-base xl:text-base text-left items-center justify-center ml-6 mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$alasanTolak;?>
							</div>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-left items-center justify-center mt-2 ml-2">
								Catatan
							</div>
							<div class="text-xs font-normal sm:text-xs md:text-sm lg:text-base xl:text-base text-left items-center justify-center ml-6 mt-0 sm:-mt-2 md:-mt-2 lg:-mt-2 xl:-mt-2 leading-none">
								<?=$dataPermohonan['pesan'];?>
							</div>
							<?}?>
						</div>
						<?if($dataPermohonan['status'] == 3 && $jenisPermohonan == 1 || $jenisPermohonan == 2 ){?>
							<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-1 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700 cetak_permohonan" id="<?=$dataPermohonan['id_permohonan'];?>">
								CETAK RESI PENGAMBILAN
							</button>
						<?}?>
						<?if($dataPermohonan['status'] == 6){?>
							<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-1 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700 cetak_permohonan" id="<?=$dataPermohonan['id_permohonan'];?>">
								CETAK RESI PENGAMBILAN
							</button>
						<?}?>
						<?/*
						<?if($dataPermohonan['status'] == 5 && $jenisPermohonan == 2 ){?>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-1 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">
									<a href='http://disdukcapil.kantorposcikarang.com/cek-resi/' target='_blank'>www.posindonesia.co.id</a>
								</button>
							</div>
						<?}?>
						<?if($dataPermohonan['status'] == 5){?>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
								<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-1 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">
									<a href='http://disdukcapil.kantorposcikarang.com/cek-resi/' target='_blank'>www.posindonesia.co.id</a>
								</button>
							</div>
						<?}?>
						*/?>
						<?if($dataPermohonan['status'] == 3 || $dataPermohonan['status'] == 5 || $dataPermohonan['status'] == 6){?>
							<div class="text-xs font-bold sm:text-sm md:text-sm lg:text-base xl:text-base text-center items-center justify-center mt-2">
							Silakan berikan ulasan Anda dengan klik Link dibawah ini
								<button type="button" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-1 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">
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
		window.jsPDF = window.jspdf.jsPDF;
		let doc = new jsPDF();
		cash(".cetak_permohonan").on("click",function(){
			//console.log(this);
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