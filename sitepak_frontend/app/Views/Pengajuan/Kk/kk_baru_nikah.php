<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
	PERMOHONAN KARTU KELUARGA (KK) BARU KARENA MEMBENTUK KELUARGA BARU
</div>
<div class="grid grid-cols-12 gap-0 mb-2">
	<div class="col-span-12 flex flex-wrap sm:flex-nowrap box p-3 sm:p-3 overflow-x-auto bg-red-100">
		<div class="p-0">
			<div class="text-base font-medium truncate">Perhatian :</div>
			<div class="mt-0">
				<ol class="list-decimal">
					<li class="ml-3">
						Download Formulir Permohonan Biodata Penduduk (F-1.01) <a href="<?=base_url()?>/custom/download/Formulir_F-1.01.pdf" target="_blank" class="items-center p-1 transition duration-300 ease-in-out bg-green-700 hover:bg-yellow-300 hover:text-yellow-900 rounded-md tooltip text-white inline-block" title="Formulir Permohonan F-1.01" data-placement="top" data-theme="light">Disini<i data-feather="file-text" class="w-5 h-5 ml-1"></i></a>
					</li>
					<li class="ml-3 mt-1">
						Download Formulir SPTJM Pernikahan (F-1.05) <a href="<?=base_url()?>/custom/download/Formulir_F-1.05_SPTJM_Pernikahan.pdf" target="_blank" class="items-center p-1 transition duration-300 ease-in-out bg-green-700 hover:bg-yellow-300 hover:text-yellow-900 rounded-md tooltip text-white inline-block" title="Formulir F-1.05 SPTJM Pernikahan" data-placement="top" data-theme="light">Disini<i data-feather="file-text" class="w-5 h-5 ml-1"></i></a>
					</li>
					<li class="ml-3 my-2">
						Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)
					</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
	<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
		<div class="my-auto mx-auto bg-transparent w-full">
			<div class="w-full overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2 place-content-center">
					<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
						<div class="m-5">
							<form data-component="formInput" method="post" action="<?=site_url("Pengajuan/Kk/savePermohonanBaruNikah")?>" enctype="multipart/form-data" id="form-permohonan-kk-baru-nikah">
								<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
									<div class="mt-3">
										<label class="form-label w-full text-white">NIK PEMOHON</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK PEMOHON TIDAK SESUAI" placeholder="NIK Pemohon" data-pristine-required="true" data-pristine-required-message="NIK PEMOHON WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false" readonly value="<?=$nik;?>">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">NAMA LENGKAP PEMOHON</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap Pemohon" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP PEMOHON WAJIB DIISI" name="input[NAMA]" id="nama" autocomplete="false" readonly value="<?=$namaLgkp;?>">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">NO KK</label>
										<div class="form-inline">
											<input type="text" class="form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NO KK TIDAK SESUAI" placeholder="No KK" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="input[NO_KK]" id="no_kk" autocomplete="false" readonly value="<?=$noKk;?>">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">KECAMATAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Kecamatan" data-pristine-required="true" data-pristine-required-message="KECAMATAN WAJIB DIISI" name="input[KEC]" id="kec" autocomplete="false" readonly value="<?=$namaKec;?>">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">DESA/KELURAHAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Desa/Kelurahan" data-pristine-required="true" data-pristine-required-message="DESA/KELURAHAN WAJIB DIISI" name="input[KEL]" id="kel" autocomplete="false" readonly value="<?=$namaKel;?>">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">NIK PASANGAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK PASANGAN TIDAK SESUAI" placeholder="NIK Pasangan" data-pristine-required="true" data-pristine-required-message="NIK PASANGAN WAJIB DIISI" name="input[NIK_PASANGAN]" id="nik_pasangan" autocomplete="false">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">NAMA LENGKAP PASANGAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap Pasangan" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP PASANGAN WAJIB DIISI" name="input[NAMA_PASANGAN]" id="nama_pasangan" autocomplete="false">
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">UPLOAD FORMULIR F 1.01</label>
										<div class="w-full form-inline">
											<label for="doc_f101" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_f101">CARI FOTO / GAMBAR</label>
											<input type="file" id="doc_f101" name="doc_f101" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="FORMULIR F 1.01 HARUS DIUPLOAD" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
										</div>
										<div class="form-help mt-0 ml-5 italic text-yellow-300">
											<ol class="list-disc">
												<li class="ml-3">Posisi Foto/Gambar Harus Tegak Horizontal</li>
											</ol>
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">UPLOAD BUKU NIKAH / AKTA PERNIKAHAN / SPTJM PERNIKAHAN (FORMULIR F 1.05)</label>
										<div class="w-full form-inline">
											<label for="doc_nikah" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_nikah">CARI FOTO / GAMBAR</label>
											<input type="file" id="doc_nikah" name="doc_nikah" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="BUKU NIKAH / AKTA PERNIKAHAN / SPTJM PERNIKAHAN (FORMULIR F 1.05) HARUS DIUPLOAD" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
										</div>
										<div class="form-help mt-0 ml-5 italic text-yellow-300">
											<ol class="list-disc">
												<li class="ml-3">Foto Halaman Kedua Buku Nikah Yang Ada Tanggal Nikah Dan No Register Nikah</li>
												<li class="ml-3">Posisi Foto/Gambar Harus Tegak Horizontal</li>
											</ol>
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">UPLOAD KTP-EL PASANGAN</label>
										<div class="w-full form-inline">
											<label for="doc_ktp_pasangan" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_ktp_pasangan">CARI FOTO / GAMBAR</label>
											<input type="file" id="doc_ktp_pasangan" name="doc_ktp_pasangan" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="KTP-EL PASANGAN HARUS DIUPLOAD" is="file-resize" data-max-height="640" data-max-width="960" data-quality="1">
										</div>
										<div class="form-help mt-0 ml-5 italic text-yellow-300">
											<ol class="list-disc">
												<li class="ml-3">Posisi Foto/Gambar Harus Menyamping Vertical</li>
											</ol>
										</div>
									</div>
									<div class="mt-3">
										<label class="form-label w-full text-white">UPLOAD DOKUMEN KK / SKPWNI PASANGAN</label>
										<div class="w-full form-inline">
											<label for="doc_pasangan" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_pasangan">CARI FOTO / GAMBAR</label>
											<input type="file" id="doc_pasangan" name="doc_pasangan" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="KK / SKPWNI PASANGAN HARUS DIUPLOAD" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
										</div>
										<div class="form-help mt-0 ml-5 italic text-yellow-300">
											<ol class="list-disc">
												<li class="ml-3">Posisi Foto/Gambar Harus Tegak Horizontal</li>
											</ol>
										</div>
									</div>
									<div class="mt-3 form-inline">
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
									<div class="mt-3 grid grid-cols-12 gap-2">
										<a href="javascript:;" class="col-span-12 md:col-span-6 btn bg-red-500 text-white py-2 w-full lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="hal_permohonan_kk" data-hidden="hal_detail_permohonan_kk">
											<i data-feather="x-circle" class="w-5 h-5 mr-2"></i>BATAL
										</a>
										<button type="submit" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="ajukan">
												<i data-feather="send" class="w-5 h-5 mr-2"></i>AJUKAN
										</button>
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
	<script type="text/javascript">
		cash(function(){
			cash("#ketentuan").on("change",function(){
				if(cash("#ketentuan").is(":checked")){
					cash("#mod_sk").trigger("click");
				}
			});
			
			cash("#doc_f101").on('change',function(){
				var fileInput_1 = document.getElementById('doc_f101');
				var filePath_1 = fileInput_1.value;
				
				// Allowing file type
				var allowedExtensions =/(\.jpg|\.jpeg|\.png)$/i;
				if (!allowedExtensions.exec(filePath_1)) {
					alert('File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)');
					fileInput_1.value = '';
					return false;
				}
				else
				{
					// Image preview
					if (fileInput_1.files && fileInput_1.files[0]) {
						var reader_1 = new FileReader();
						reader_1.onload = function(e) {
							document.getElementById(
								'imagePreview').innerHTML =
								'<img src="' + e.target.result
								+ '"/>';
						};
						
						reader_1.readAsDataURL(fileInput_1.files[0]);
					}
				}
				
				cash("#label_doc_f101").text("UBAH FOTO / GAMBAR");
				cash("#label_doc_f101").removeAttr("class");
				cash("#label_doc_f101").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#doc_nikah").on('change',function(){
				var fileInput_2 = document.getElementById('doc_nikah');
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
				
				cash("#label_doc_nikah").text("UBAH FOTO / GAMBAR");
				cash("#label_doc_nikah").removeAttr("class");
				cash("#label_doc_nikah").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#doc_ktp_pasangan").on('change',function(){
				var fileInput_3 = document.getElementById('doc_ktp_pasangan');
				var filePath_3 = fileInput_3.value;
				
				// Allowing file type
				var allowedExtensions =/(\.jpg|\.jpeg|\.png)$/i;
				if (!allowedExtensions.exec(filePath_3)) {
					alert('File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)');
					fileInput_3.value = '';
					return false;
				}
				else
				{
					// Image preview
					if (fileInput_3.files && fileInput_3.files[0]) {
						var reader_3 = new FileReader();
						reader_3.onload = function(e) {
							document.getElementById(
								'imagePreview').innerHTML =
								'<img src="' + e.target.result
								+ '"/>';
						};
						
						reader_3.readAsDataURL(fileInput_3.files[0]);
					}
				}
				
				cash("#label_doc_ktp_pasangan").text("UBAH FOTO / GAMBAR");
				cash("#label_doc_ktp_pasangan").removeAttr("class");
				cash("#label_doc_ktp_pasangan").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#doc_pasangan").on('change',function(){
				var fileInput_4 = document.getElementById('doc_pasangan');
				var filePath_4 = fileInput_4.value;
				
				// Allowing file type
				var allowedExtensions =/(\.jpg|\.jpeg|\.png)$/i;
				if (!allowedExtensions.exec(filePath_4)) {
					alert('File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)');
					fileInput_4.value = '';
					return false;
				}
				else
				{
					// Image preview
					if (fileInput_4.files && fileInput_4.files[0]) {
						var reader_4 = new FileReader();
						reader_4.onload = function(e) {
							document.getElementById(
								'imagePreview').innerHTML =
								'<img src="' + e.target.result
								+ '"/>';
						};
						
						reader_4.readAsDataURL(fileInput_4.files[0]);
					}
				}
				
				cash("#label_doc_pasangan").text("UBAH FOTO / GAMBAR");
				cash("#label_doc_pasangan").removeAttr("class");
				cash("#label_doc_pasangan").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
		});
	</script>
</div>