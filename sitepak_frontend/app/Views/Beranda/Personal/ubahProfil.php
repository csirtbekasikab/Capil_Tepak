<?
$session = service("session");
$config=config("Config_app");
$wilayah=service("wilayah",["kec"=>"kec","kel"=>"kel",
	"value"=>["no_prop"=>$config->noProp,"no_kab"=>$config->noKab,"no_kec"=>$no_kec,"no_kel"=>$no_kel]
]);
?>
<div class="box rounded-xl p-5 mt-3" id="hal_ubah_data_profil">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		PENGAJUAN PERMOHONAN PERBAHARUI DATA ALAMAT
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
							<div class="m-5">
								<form data-component="formInput" method="post" action="<?=site_url("Beranda/Personal/saveProfil")?>" enctype="multipart/form-data" id="form-permohonan-ubah-profil">
									<div class="grid grid-cols-12 gap-x-4 gap-y-2 mt-2">
										<div class="mt-2 col-span-12">
											<label class="form-label w-full text-white">NIK</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" value="<?=$nik?>" readonly>
											</div>
										</div>
										<div class="mt-2 col-span-12">
											<label class="form-label w-full text-white">NO KK</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" placeholder="No KK" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="No KK Harus 16 Digit" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="input[NO_KK]" id="NO_KK" autocomplete="nope" value="<?=$no_kk?>">
											</div>
										</div>
										<div class="mt-2 col-span-12">
											<label class="form-label w-full text-white">KECAMATAN</label>
											<div class="form-inline">
												<?=$wilayah->showKec("input[KEC]",["url"=>site_url("wilayah/getKelLokal"),"class"=>"tom-select w-full font-normal","default"=>"== Pilih Kecamatan ==","field"=>"fieldTail","pristine-notzero"=>"true","pristine-notzero-message"=>"KECAMATAN HARUS DIPILIH","pristine-required"=>"true","pristine-required-message"=>"KECAMATAN HARUS DIPILIH","search"=>"true"])?>
											</div>
										</div>
										<div class="mt-2 col-span-12">
											<label class="form-label w-full text-white">KELURAHAN/DESA</label>
											<div class="form-inline">
												<?=$wilayah->showKel("input[KEL]",["class"=>"tom-select w-full font-normal","default"=>"== Pilih Kelurahan/Desa ==","field"=>"fieldTail","pristine-notzero"=>"true","pristine-notzero-message"=>"KELURAHAN HARUS DIPILIH","pristine-required"=>"true","pristine-required-message"=>"KELURAHAN HARUS DIPILIH","search"=>"true"])?>
											</div>
										</div>
										<div class="mt-2 col-span-12">
											<label class="form-label w-full text-white">ALAMAT</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" placeholder="Alamat" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-pristine-required="true" data-pristine-required-message="ALAMAT WAJIB DIISI" name="input[ALAMAT]" id="ALAMAT" autocomplete="nope" value="<?=$alamat?>">
											</div>
										</div>
										<?/*
										<div class="mt-2 col-span-12">
											<?
											if($doc_kk == 0){
												$labelDocKk = "DOKUMEN KARTU KELUARGA BELUM PERNAH DIUPLOAD";
											}else{
												$labelDocKk = "DOKUMEN KARTU KELUARGA";
											}
											?>
											<label class="form-label w-full text-white"><?=$labelDocKk;?></label>
											<?if($doc_kk == 0){?>
											<div class="w-full form-inline mt-0">
												<label for="doc_kk" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs font-medium md:text-base tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_kk">CARI FOTO / GAMBAR</label>
												<input type="file" id="doc_kk" name="doc_kk" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="FOTO / GAMBAR DOKUMEN KK HARUS DIUPLOAD" is="file-resize" data-max-height="640" data-max-width="960" data-quality="1">
											</div>
											<div class="form-help mt-1 ml-5 italic text-yellow-300">
												<ol class="list-disc">
													<li class="ml-3">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
													<li class="ml-3">Pastikan Posisi Foto/Gambar Harus Menyamping Vertical</li>
												</ol>
											</div>
											<?}else{?>
											<div class="grid grid-cols-12 gap-x-4 gap-y-2">
												<div class="col-span-12 lg:col-span-6 items-center justify-center">
													<div class="w-full h-52 flex-none image-fit relative tooltip" title="Lihat Dokumen Kartu Keluarga">
														<?
														if(!file_exists(getcwd()."/".$path_kk)){
															$srcKk = base_url().'/upload/kk_not_found.jpg'.'?_='.time();
														}else{
															$srcKk = base_url().'/'.$path_kk.'?_='.time();
														}
														?>
														<img class="rounded-lg zoom-in transform" src="<?=$srcKk;?>" data-action="zoom">
													</div>
												</div>
												<div class="col-span-12 lg:col-span-6 items-center justify-center">
													<div class="w-full form-inline mt-0">
														<label for="doc_kk" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs font-medium md:text-base tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_kk">CARI FOTO / GAMBAR</label>
														<input type="file" id="doc_kk" name="doc_kk" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="FOTO / GAMBAR DOKUMEN KK HARUS DIUPLOAD" is="file-resize" data-max-height="640" data-max-width="960" data-quality="1">
													</div>
													<div class="form-help mt-1 ml-5 italic text-yellow-300">
														<ol class="list-disc">
															<li class="ml-0">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
															<li class="ml-0">Patikan Posisi Foto/Gambar Harus Menyamping Vertical</li>
														</ol>
													</div>
												</div>
											</div>
											<?}?>
										</div>
										<?/*<div class="mt-2 col-span-12" id="div-captcha">
											<label class="form-label w-full text-white">CAPTCHA</label>
											<div class="form-inline w-full">
												<input type="text" class="form-control p-4 border-gray-100 block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha_ubah_profil]" id="cek-captcha-ubah-profil">
												<img src="" class="bg-green-500 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Mengganti Captcha" alt="Captcha" id="image_captcha_ubah_profil" is="img-server">
											</div>
										</div>*/?>
										<div class="mt-2 col-span-12 form-inline">
											<div class="flex flex-row">
												<div class="form-check">
													<div class="mr-2">
														<input class="form-check-input" type="checkbox" value="1" name="input[KETENTUAN]" id="ketentuan" data-pristine-required="true" data-pristine-required-message="ANDA BELUM MENYETUJUI PERNYATAAN DAN KETENTUAN HUKUM YANG BERLAKU">
													</div>
													<div class="mt-0 text-white">
														<label class="form-check-label text-white ml-0" for="ketentuan">
															Saya Menyetujui Pernyataan Dan Ketentuan Hukum Yang Berlaku
														</label>
													</div>
													<a href="javascript:;" class="hidden flex items-center p-2 mb-1 transition duration-300 ease-in-out bg-gray-600 hover:bg-theme-3 rounded-md tooltip" title="Lihat Detail" data-placement="top" data-theme="light" data-toggle="modal" data-target="#sk" id="mod_sk">
														<i data-feather="search" class="w-4 h-4 mr-1"></i>Lihat Detail
													</a>
												</div>
											</div>
										</div>
										<div class="mt-2 col-span-12 text-center xl:text-center">
											<div class="grid grid-cols-12 gap-2 place-content-center">
												<button type="submit" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="simpan">
													UPDATE
												</button>
												<a href="javascript:;" class="col-span-12 md:col-span-6 btn bg-red-500 text-white py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="hal_1" data-hidden="hal_2">
													BATAL
												</a>
											</div>
										</div>
									</div>
									<div id="sk" class="modal overflow-y-auto show" data-backdrop="static" tabindex="-1" aria-hidden="true">
										<div class="modal-dialog modal-xl">
											<div class="modal-content">
												<div class="modal-header p-5">
													<h2 class="font-medium text-base mr-auto">Pernyataan Dan Ketentuan Hukum Yang Berlaku</h2>
												</div>
												<div class="modal-body">
													<div class="mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
														<div class="px-2">
															<div class="truncate sm:whitespace-normal font-medium text-sm">Pernyataan Pertama</div>
															<span class="text-base font-bold hover:text-white">Dengan ini saya menyatakan dengan sesungguhnya bahwa semua data yang saya input serta lampiran-lampirannya ini adalah benar dan kesatuan yang tidak dapat dipisahkan.</span>
														</div>
													</div>
													<div class="mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
														<div class="px-2">
															<div class="truncate sm:whitespace-normal font-medium text-sm">Pernyataan Kedua</div>
															<span class="text-base font-bold hover:text-white">Apabila dikemudian hari ditemukan dan/atau dibuktikan adanya penipuan atau pemalsuan atau kesalahan data yang disebabkan oleh pengisian data yang tidak sesuai atas data yang saya sampaikan, maka saya tidak akan menuntut perubahan data.</span>
														</div>
													</div>
													<div class="mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
														<div class="px-2">
															<div class="truncate sm:whitespace-normal font-medium text-sm">Ketentuan Pertama</div>
															<span class="text-base font-bold hover:text-white">"Barang siapa dengan sengaja memalsukan identitas diri atau dokumen terhadap instansi pelaksana, maka dapat terancam hukuman pidana 6 tahun atau denda sebesar 50 Juta Rupiah" Undang - Undang No. 23 Tahun 2006 Bab 12."</span>
														</div>
													</div>
													<div class="mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
														<div class="px-2">
															<div class="truncate sm:whitespace-normal font-medium text-sm">Ketentuan Kedua</div>
															<span class="text-base font-bold hover:text-white">"Pemalsuan surat atau manipulasi informasi elektronik dan/atau dokumen elektronik dapat dikenakan Pasal 35 dan Pasal 51 ayat 1, UU ITE No. 11 Tahun 2008 dengan ancaman hukuman paling lama 12 tahun penjara dan/atau denda paling banyak Rp12 miliar."</span>
														</div>
													</div>
												</div>
												<div class="modal-footer text-center">
													<button type="button" data-dismiss="modal" class="btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">OK<i data-feather="thumbs-up" class="w-5 h-5 ml-2"></i></button>
												</div>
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
		cash("#ketentuan").on("change",function(){
			if(cash("#ketentuan").is(":checked")){
				cash("#mod_sk").trigger("click");
			}
		});
		
		cash("#doc_kk").on('change',function(){
			var fileInput_2 = document.getElementById('doc_kk');
			var filePath_2 = fileInput_2.value;
			
			// Allowing file type
			var allowedExtensions =/(\.jpg|\.jpeg|\.png)$/i;
			if (!allowedExtensions.exec(filePath_2)) {
				alert('File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)');
				fileInput_2.value = '';
				return false;
			}
			else
			{
				// Image preview
				if (fileInput_2.files && fileInput_2.files[0]) {
					var reader_2 = new FileReader();
					reader_2.onload = function(e) {
						document.getElementById(
							'imagePreview').innerHTML =
							'<img src="' + e.target.result
							+ '"/>';
					};
					
					reader_2.readAsDataURL(fileInput_2.files[0]);
				}
			}
			
			cash("#label_doc_kk").text("UBAH FOTO / GAMBAR");
			cash("#label_doc_kk").removeAttr("class");
			cash("#label_doc_kk").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
		});
		
		/*cash("#image_captcha_ubah_profil").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
			cash("#cek-captcha-ubah-profil").val("");
		});
		cash("#image_captcha_ubah_profil").on("load",function(){
			app.hideLoading();
		});
		cash("#image_captcha_ubah_profil").trigger("click");*/
	});
</script>