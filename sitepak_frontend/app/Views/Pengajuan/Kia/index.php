<div class="box rounded-xl p-5 mt-3" id="cetak_kia">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		PERMOHONAN KARTU IDENTITAS ANAK (KIA)
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
							<div class="m-5">
								<form data-component="formInput" method="post" action="<?=site_url("Pengajuan/Kia/savePermohonan")?>" enctype="multipart/form-data" id="form-permohonan-kia">
									<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
										<div class="mt-3">
											<label class="form-label w-full text-white">NIK</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">NAMA LENGKAP</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP WAJIB DIISI" name="input[NAMA]" id="nama" autocomplete="false">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">NO KK</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NO KK TIDAK SESUAI" placeholder="No KK" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="input[NO_KK]" id="no_kk" autocomplete="false" readonly value="<?=$noKk;?>">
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
											<label class="form-label w-full text-white">NOMOR AKTA KELAHIRAN</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nomor Akta Kelahiran" data-pristine-required="true" data-pristine-required-message="NOMOR AKTA KELAHIRAN WAJIB DIISI" name="input[NO_AKTA_LAHIR]" id="no_akta_lahir" autocomplete="false">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">ALASAN CETAK</label>
											<div class="form-inline">
												<select class="tom-select w-full" data-search="false" data-field="fieldTail" name="input[ALASAN]" id="alasan"  data-pristine-notzero="true" data-pristine-notzero-message="ALASAN CETAK HARUS DIPILIH" data-pristine-required="true" data-pristine-required-message="ALASAN CETAK HARUS DIPILIH">
													<option value="0">== Pilih Alasan ==</option>
													<option value="1">Pembuatan KIA Baru</option>
													<option value="2">KIA Hilang</option>
													<option value="3">KIA Rusak</option>
													<option value="4">Perubahan Data</option>
												</select>
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">JENIS PENGAMBILAN</label>
											<div class="form-inline">
												<select class="tom-select w-full" data-search="false" data-field="fieldTail" name="input[PENGAMBILAN]" id="pengambilan"  data-pristine-notzero="true" data-pristine-notzero-message="JENIS PENGAMBILAN HARUS DIPILIH" data-pristine-required="true" data-pristine-required-message="JENIS PENGAMBILAN HARUS DIPILIH">
													<option class="pengambilan_0 pengambilan_1 pengambilan_2 pengambilan_3 pengambilan_4" value="0">== Pilih Pengambilan ==</option>
													<option class="pengambilan_0 pengambilan_1 pengambilan_2 pengambilan_3 pengambilan_4" value="1">Loket Pengambilan Kantor Kecamatan</option>
													<option class="" value="2">Antar Via POS</option>
												</select>
											</div>
										</div>
										<div class="alasan_1 detail_alasan">
											<div class="mt-3">
												<label class="form-label w-full text-white">UPLOAD AKTA KELAHIRAN</label>
												<div class="w-full form-inline">
													<label for="dokumen_1" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_dokumen_1">CARI FOTO / GAMBAR</label>
													<input type="file" id="dokumen_1" name="doc_kia" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="AKTA KELAHIRAN HARUS DIUPLOAD" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
												</div>
												<div class="form-help mt-0 ml-5 italic text-yellow-300">
													<ol class="list-disc">
														<li class="ml-3">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
													<li class="ml-3">Posisi Foto/Gambar Harus Tegak Horizontal</li>
													</ol>
												</div>
											</div>
										</div>
										<div class="alasan_2 detail_alasan">
											<div class="mt-3">
												<label class="form-label w-full text-white">UPLOAD SURAT KEHILANGAN DARI KEPOLISIAN</label>
												<div class="w-full form-inline">
													<label for="dokumen_2" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_dokumen_2">CARI FOTO / GAMBAR</label>
													<input type="file" id="dokumen_2" name="doc_kia" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="SURAT KEHILANGAN DARI KEPOLISIAN HARUS DIUPLOAD" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
												</div>
												<div class="form-help mt-0 ml-5 italic text-yellow-300">
													<ol class="list-disc">
														<li class="ml-3">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
													<li class="ml-3">Posisi Foto/Gambar Harus Tegak Horizontal</li>
													</ol>
												</div>
											</div>
										</div>
										<div class="alasan_3 detail_alasan">
											<div class="mt-3">
												<label class="form-label w-full text-white">UPLOAD KIA RUSAK</label>
												<div class="w-full form-inline">
													<label for="dokumen_3" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_dokumen_3">CARI FOTO / GAMBAR</label>
													<input type="file" id="dokumen_3" name="doc_kia" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="KIA RUSAK HARUS DIUPLOAD" is="file-resize" data-max-height="640" data-max-width="960" data-quality="1">
												</div>
												<div class="form-help mt-0 ml-5 italic text-yellow-300">
													<ol class="list-disc">
														<li class="ml-3">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
													<li class="ml-3">Posisi Foto/Gambar Harus Menyamping Vertical</li>
													</ol>
												</div>
											</div>
										</div>
										<div class="alasan_4 detail_alasan">
											<div class="mt-3">
												<label class="form-label w-full text-white">UPLOAD AKTA KELAHIRAN</label>
												<div class="w-full form-inline">
													<label for="dokumen_4" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_dokumen_4">CARI FOTO / GAMBAR</label>
													<input type="file" id="dokumen_4" name="doc_kia" class="hidden bg-white form-control cursor-pointer" data-pristine-required="true" data-pristine-required-message="AKTA KELAHIRAN HARUS DIUPLOAD" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
												</div>
												<div class="form-help mt-0 ml-5 italic text-yellow-300">
													<ol class="list-disc">
														<li class="ml-3">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
													<li class="ml-3">Posisi Foto/Gambar Harus Tegak Horizontal</li>
													</ol>
												</div>
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">UPLOAD PAS FOTO</label>
											<div class="w-full form-inline">
												<label for="pas_foto" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_pas_foto">CARI FOTO / GAMBAR</label>
												<input type="file" id="pas_foto" name="doc_pas_foto" class="hidden bg-white form-control cursor-pointer" is="file-resize" data-max-height="960" data-max-width="640" data-quality="1">
											</div>
											<div class="form-help mt-0 ml-5 italic text-yellow-300">
												<ol class="list-disc">
													<li class="ml-3">Hanya Untuk Anak Diatas Usia 5 Tahun</li>
													<li class="ml-3">Pastikan Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)</li>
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
											<a href="javascript:;" class="col-span-12 md:col-span-6 btn bg-red-500 text-white py-2 w-full lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="hal_menu_permohonan" data-hidden="hal_detail_permohonan">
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
	</div>
	<script type="text/javascript">
		cash(function(){
			cash("#ketentuan").on("change",function(){
				if(cash("#ketentuan").is(":checked")){
					cash("#mod_sk").trigger("click");
				}
			});
			
			cash("#alasan").on("change",function(){
				var optionAlasan = "alasan_"+cash(this).val();
				var optionDokumen = "dokumen_"+cash(this).val();
				var labelDokumen = "label_dokumen_"+cash(this).val();
				var optionPengambilan = "pengambilan_"+cash(this).val();
				if(optionAlasan){
					cash(".detail_alasan:not(."+optionAlasan+")").hide();
					cash(".detail_alasan:not(#"+optionDokumen+") input").attr("disabled","disabled");
					tailSelect2["pengambilan"].destroy();
					cash("#pengambilan option:not(."+optionPengambilan+")").attr("disabled","disabled");
					cash("#pengambilan option."+optionPengambilan).removeAttr("disabled");
					fieldTail.newObject(cash("#pengambilan").get(0));
					cash("#"+optionDokumen).removeAttr("disabled","disabled");
					cash(".detail_alasan:not(#"+optionDokumen+") input").removeAttr("data-pristine-required");
					cash("#"+optionDokumen).attr("data-pristine-required","true");
					cash("#"+labelDokumen).text("CARI FOTO / GAMBAR");
					cash("#"+labelDokumen).removeAttr("class");
					cash("#"+labelDokumen).attr("class","btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700");
					cash("#"+optionDokumen).val(''); 
					cash("."+optionAlasan).show();
				}else{
					cash(".detail_alasan").hide();
				}
			});
			cash("#alasan").trigger("change");
			
			cash("#dokumen_1").on('change',function(){
				var fileInput_1 = document.getElementById('dokumen_1');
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
				
				cash("#label_dokumen_1").text("UBAH FOTO / GAMBAR");
				cash("#label_dokumen_1").removeAttr("class");
				cash("#label_dokumen_1").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#dokumen_2").on('change',function(){
				var fileInput_2 = document.getElementById('dokumen_2');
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
				
				cash("#label_dokumen_2").text("UBAH FOTO / GAMBAR");
				cash("#label_dokumen_2").removeAttr("class");
				cash("#label_dokumen_2").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#dokumen_3").on('change',function(){
				var fileInput_3 = document.getElementById('dokumen_3');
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
				
				cash("#label_dokumen_3").text("UBAH FOTO / GAMBAR");
				cash("#label_dokumen_3").removeAttr("class");
				cash("#label_dokumen_3").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#dokumen_4").on('change',function(){
				var fileInput_4 = document.getElementById('dokumen_4');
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
				
				cash("#label_dokumen_4").text("UBAH FOTO / GAMBAR");
				cash("#label_dokumen_4").removeAttr("class");
				cash("#label_dokumen_4").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
			cash("#pas_foto").on('change',function(){
				var fileInput_5 = document.getElementById('pas_foto');
				var filePath_5 = fileInput_5.value;
				
				// Allowing file type
				var allowedExtensions =/(\.jpg|\.jpeg|\.png)$/i;
				if (!allowedExtensions.exec(filePath_5)) {
					alert('File Foto / Gambar Harus Format JPG / JPEG / PNG Dan Ukuran File Tidak Boleh Melebihi 5 MB (5.120 KB)');
					fileInput_5.value = '';
					return false;
				}
				else
				{
					// Image preview
					if (fileInput_5.files && fileInput_5.files[0]) {
						var reader_5 = new FileReader();
						reader_5.onload = function(e) {
							document.getElementById(
								'imagePreview').innerHTML =
								'<img src="' + e.target.result
								+ '"/>';
						};
						
						reader_5.readAsDataURL(fileInput_5.files[0]);
					}
				}
				
				cash("#label_pas_foto").text("UBAH FOTO / GAMBAR");
				cash("#label_pas_foto").removeAttr("class");
				cash("#label_pas_foto").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
			
		});
	</script>
</div>