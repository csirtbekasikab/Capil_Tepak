<div class="box rounded-xl p-5 mt-3" id="permohonan_skpwni">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		PERMOHONAN IDENTITAS KEPENDUDUKAN DIGITAL (IKD)
	</div>
	<div class="grid grid-cols-12 gap-0 mb-2">
		<div class="col-span-12 flex flex-wrap sm:flex-nowrap box p-3 sm:p-3 overflow-x-auto bg-red-100">
			<div class="p-0">
				<div class="text-base font-medium truncate">Persyaratan Permohonan Registrasi IKD :</div>
				<div class="mt-0">
					<ol class="list-decimal">
						<li class="ml-3 my-2">
							Domisili Alamat KTP-EL Kabupaten Bekasi
						</li>
						<li class="ml-3 my-2">
							Sudah Melakukan Perekaman KTP-EL
						</li>
						<li class="ml-3 my-2">
							Sudah Menginstal Aplikasi Identitas Kependudukan Digital Di Play Store / App Store
						</li>
						<li class="ml-3 my-2">
							Siapkan 2 Device Handphone Pada Saat Pelaksanaan Aktivasi IKD Secara Daring. 1 Device Handphone Yang Sudah Terinstal Aplikasi IKD, Dan 1 Device Handphone Untuk Daring
						</li>
						<li class="ml-3 my-2">
							Handphone Android Minimal Versi 7.1 Atau Handphone IOS
						</li>
						<li class="ml-3 my-2">
							Pastikan Dokumen/Foto/Gambar Yang Diupload Harus Jelas Dan Tidak Buram Dengan Tipe File JPG/JPEG/PNG Maksimal 5 MB (5.120 KB)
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
								<form data-component="formInput" method="post" action="<?=site_url("Pengajuan/Ikd/savePermohonan")?>" enctype="multipart/form-data" id="form-permohonan-ikd">
									<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
										<div class="mt-3">
											<label class="form-label w-full text-white">NIK</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="nope" readonly value="<?=$nik;?>">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">NAMA LENGKAP</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP WAJIB DIISI" name="input[NAMA]" id="nama" autocomplete="nope" readonly value="<?=$namaLgkp;?>">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">NO KK</label>
											<div class="form-inline">
												<input type="text" class="form-control p-4 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NO KK TIDAK SESUAI" placeholder="No KK" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="input[NO_KK]" id="no_kk" autocomplete="nope" readonly value="<?=$noKk;?>">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">KECAMATAN</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Kecamatan" data-pristine-required="true" data-pristine-required-message="KECAMATAN WAJIB DIISI" name="input[KEC]" id="kec" autocomplete="nope" readonly value="<?=$namaKec;?>">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">DESA/KELURAHAN</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Desa/Kelurahan" data-pristine-required="true" data-pristine-required-message="DESA/KELURAHAN WAJIB DIISI" name="input[KEL]" id="kel" autocomplete="nope" readonly value="<?=$namaKel;?>">
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">NOMOR HANDPHONE (WHATSAPP)</label>
											<div class="form-inline">
												<div class="input-group w-full">
													<div class="input-group-text p-4 flex items-center">+62</div>
													<input type="text" class="login__input form-control p-4 border-none block" readonly value="<?=$hp?>">
												</div>
											</div>
											<div class="form-help mt-1 ml-5 italic text-yellow-300">
												<ol class="list-disc">
													<li class="ml-3">
														Apabila nomor handphone (Whatsapp) berbeda, silakan lakukan perubahan nomor handphone pada menu
														<a href="<?=site_url("Beranda/Personal/profile")?>" class="items-center p-2 transition duration-300 ease-in-out bg-yellow-500 text-green-900 hover:bg-yellow-300 hover:text-yellow-700 rounded-md tooltip inline-block" title="Halaman Profil" data-placement="top" data-theme="light" data-component="ajaxLink" data-target="content_2" data-hidden="content_3">Profil User</a>
													</li>
												</ol>
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">E-MAIL</label>
											<div class="form-inline">
												<input type="text" class="login__input form-control p-4 border-none block" readonly value="<?=$email;?>">
											</div>
											<div class="form-help mt-1 ml-5 italic text-yellow-300">
												<ol class="list-disc">
													<li class="ml-3">
														Apabila e-mail berbeda, silakan lakukan perubahan e-mail pada menu
														<a href="<?=site_url("Beranda/Personal/profile")?>" class="items-center p-2 transition duration-300 ease-in-out bg-yellow-500 text-green-900 hover:bg-yellow-300 hover:text-yellow-700 rounded-md tooltip inline-block" title="Halaman Profil" data-placement="top" data-theme="light" data-component="ajaxLink" data-target="content_2" data-hidden="content_3">Profil User</a>
													</li>
												</ol>
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">TANGGAL AKTIVASI IKD</label>
											<div class="form-inline">
												<div class="input-group w-full">
													<div class="input-group-text p-4  flex items-center"><i data-feather="calendar" class="w-5 h-5"></i></div>
													<input name="input[TGL_AKTIVASI]" id="tgl_aktivasi" class="form-control p-4 border-none block" data-inputmask-alias="datetime" data-inputmask-inputformat="dd-mm-yyyy" type="text" data-pristine-required="true" data-pristine-required-message="TANGGAL AKTIVASI IKD WAJIB DIPILIH" placeholder="Tanggal Aktivasi IKD" autocomplete="nope" data-pristine-tanggalmin = "<?=date("d-m-Y");?>" data-pristine-tanggalmin-message="TANGGAL AKTIVASI IKD TIDAK BOLEH SEBELUM TANGGAL SEKARANG">
												</div>
											</div>
											<div class="form-help mt-1 ml-5 italic text-yellow-300">
												<ol class="list-disc">
													<li class="ml-3">Silakan pilih salah satu tanggal yang tersedia untuk pelaksanaan aktivasi IKD secara daring</li>
												</ol>
												<ol class="list-disc">
													<li class="ml-3">Sesi Aktivasi IKD secara daring tersedia pada jam 08:00 - 11:30 WIB dan 13:15 - 15:15 WIB</li>
												</ol>
											</div>
										</div>
										<div class="mt-3">
											<label class="form-label w-full text-white">UPLOAD KTP-EL PEMOHON <span class="text-xxs italic">(Optional, Boleh Upload Atau Tidak)<span></label>
											<div class="w-full form-inline">
												<label for="doc_ktpel" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_ktpel">CARI FOTO / GAMBAR</label>
												<input type="file" id="doc_ktpel" name="doc_ktpel" class="hidden bg-white form-control cursor-pointer" is="file-resize" data-max-height="640" data-max-width="960" data-quality="1">
											</div>
											<div class="form-help mt-0 ml-5 italic text-yellow-300">
												<ol class="list-disc">
													<li class="ml-3">Posisi Foto/Gambar Harus Menyamping Vertical</li>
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
											<a href="javascript:;" class="col-span-12 md:col-span-6 btn bg-red-500 text-white py-2 w-full lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="hal_menu_permohonan" data-hidden="hal_detail_permohonan" id="batalIkd">
												<i data-feather="x-circle" class="w-5 h-5 mr-2"></i>BATAL
											</a>
											<button type="submit" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="ajukan">
												<i data-feather="send" class="w-5 h-5 mr-2"></i>AJUKAN
											</button>
										</div>
									</div>
									<a href="javascript:;" class="hidden flex items-center p-2 mb-1 transition duration-300 ease-in-out bg-gray-600 hover:bg-theme-3 rounded-md tooltip" title="Lihat Detail" data-placement="top" data-theme="light" data-toggle="modal" data-target="#errIkd" id="mod_err_ikd">
										<i data-feather="search" class="w-4 h-4 mr-1"></i>Lihat Detail
									</a>
									<div id="errIkd" class="modal overflow-y-auto show" data-backdrop="static" tabindex="-1" aria-hidden="undefined">
										<div class="modal-dialog">
											<div class="modal-content">
												<div class="modal-body p-0">
													<div class="p-5 text-center">
														<i data-feather="x-circle" class="w-16 h-16 text-red-700 mx-auto mt-3"></i>
														<div id="messageErrIkd" class="text-red-700 mt-3">Terjadi Kesalahan!</div>
													</div>
													<div class="px-5 pb-8 text-center">
														<button type="button" data-dismiss="modal" class="btn w-24 btn-danger">Ok</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div id="sk" class="modal overflow-y-auto show" data-backdrop="static" tabindex="-1" aria-hidden="undefined">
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
			const DateTime = easepick.DateTime;
			const tglSekarang = new DateTime();
			const tglKemarin = tglSekarang.clone().add(-1, 'day');
			let idxTglSekarang = tglSekarang.getDate();
			
			const blockedTanggal = [
				<?
				$listTanggal = json_decode($data, true);
				foreach($listTanggal as $key=>$dataTanggal):
					echo "'".$dataTanggal['tanggal']."',";
				endforeach;
				?>
			];
			
			const antrianFull = [
				<?
				$listTanggal = json_decode($data, true);
				foreach($listTanggal as $key=>$dataTanggal):
					if($dataTanggal['status'] == "PENUH"){
						echo "'".$dataTanggal['tanggal']."',";
					}
				endforeach;
				?>
			];
			
			const liburNasional = [
				<?
				$listTanggal = json_decode($data, true);
				foreach($listTanggal as $key=>$dataTanggal):
					if($dataTanggal['status'] == "LIBUR NASIONAL"){
						echo "'".$dataTanggal['tanggal']."',";
					}
				endforeach;
				?>
			];
			
			let unavailableDays = [0, 6];
			
			const picker = new easepick.create({
				element: cash('#tgl_aktivasi').get(0),
				css: [
					/*'https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.css'*/
					'<?=base_url()?>/custom/css/easepick.css',
					'<?=base_url()?>/custom/css/easepick-info.css'
				],
				
				setup(picker) {
					const ket = {};
					antrianFull.forEach(x => {
						ket[x] = 'AM';
					});
					
					const ket2 = {};
					liburNasional.forEach(y => {
						ket2[y] = 'LN';
					});
					
					picker.on('view', (evt) => {
						const { view, date, target } = evt.detail;
						const d = date ? date.format('DD-MM-YYYY') : null;
						
						if (view === 'CalendarDay' && ket[d]) {
							const span = target.querySelector('.antrian-full') || document.createElement('span');
							span.className = 'antrian-full';
							span.innerHTML = `${ket[d]}`;
							target.append(span);
						}
						
						if (view === 'CalendarDay' && ket2[d]) {
							const span = target.querySelector('.libur-nasional') || document.createElement('span');
							span.className = 'libur-nasional';
							span.innerHTML = `${ket2[d]}`;
							target.append(span);
						}
					});
				},
				
				plugins: ['LockPlugin'],
				LockPlugin: {
					filter(date, picked) {
						if (unavailableDays.includes(date.getDay())) {
							if (unavailableDays.includes(date.getDay()) == true) {
								const akhirPekan = [date.format('DD-MM-YYYY')];
								
								cash("#tgl_aktivasi").on('keydown', function(e){
									var valTanggal = [cash("#tgl_aktivasi").val()];
									valTanggal.forEach( function(value) {
										const valTanggal2 = new DateTime(cash("#tgl_aktivasi").val(), "DD-MM-YYYY", "id-ID");
										if(e.keyCode == 13){
											if(akhirPekan.indexOf(value) != -1){
												var hasilTanggal = akhirPekan.indexOf(value);
												if(hasilTanggal == null){
													return true;
												}else{
													e.cancelBubble = true;
													e.preventDefault();
													e.stopImmediatePropagation();
													cash("#tgl_aktivasi").val("");
													cash("#mod_err_ikd").trigger("click");
													cash("#messageErrIkd").text("SABTU DAN MINGGU TIDAK ADA PELAYANAN");
												}
											}
											
											if(valTanggal2 < tglSekarang){
												e.cancelBubble = true;
												e.preventDefault();
												e.stopImmediatePropagation();
												cash("#tgl_aktivasi").val("");
												cash("#mod_err_ikd").trigger("click");
												cash("#messageErrIkd").text("TANGGAL AKTIVASI IKD TIDAK BOLEH SEBELUM TANGGAL SEKARANG");
											}
											
											if(antrianFull.indexOf(value) != -1){
												var hasilTanggal = antrianFull.indexOf(value);
												if(hasilTanggal == null){
													return true;
												}else{
													e.cancelBubble = true;
													e.preventDefault();
													e.stopImmediatePropagation();
													cash("#tgl_aktivasi").val("");
													cash("#mod_err_ikd").trigger("click");
													cash("#messageErrIkd").text("ANTREAN PELAYANAN IKD SUDAH MENCAPAI MAKSIMAL PADA TANGGAL YANG DIPILIH");
												}
											}
											
											if(liburNasional.indexOf(value) != -1){
												var hasilTanggal = liburNasional.indexOf(value);
												if(hasilTanggal == null){
													return true;
												}else{
													e.cancelBubble = true;
													e.preventDefault();
													e.stopImmediatePropagation();
													cash("#tgl_aktivasi").val("");
													cash("#mod_err_ikd").trigger("click");
													cash("#messageErrIkd").text("TANGGAL AKTIVASI IKD YANG DIPILIH MERUPAKAN LIBUR NASIONAL, TIDAK ADA PELAYANAN");
												}
											}
										}
									});
								});
								
								cash("#tgl_aktivasi").on("change",function(){
									var valTanggal = [cash("#tgl_aktivasi").val()];
									valTanggal.forEach( function( value ) {
										const valTanggal2 = new DateTime(cash("#tgl_aktivasi").val(), "DD-MM-YYYY", "id-ID");
										
										if(akhirPekan.indexOf(value) != -1){
											var hasilTanggal = akhirPekan.indexOf(value);
											if(hasilTanggal == null){
												return true;
											}else{
												cash("#tgl_aktivasi").val("");
												cash("#mod_err_ikd").trigger("click");
												cash("#messageErrIkd").text("SABTU DAN MINGGU TIDAK ADA PELAYANAN");
											}
										}
										
										if(valTanggal2 < tglSekarang){
											cash("#tgl_aktivasi").val("");
											cash("#mod_err_ikd").trigger("click");
											cash("#messageErrIkd").text("TANGGAL AKTIVASI IKD TIDAK BOLEH SEBELUM TANGGAL SEKARANG");
										}
										
										if(antrianFull.indexOf( value ) != -1){
											var hasilTanggal = antrianFull.indexOf(value);
											if(hasilTanggal == null){
												return true;
											}else{
												cash("#tgl_aktivasi").val("");
												cash("#mod_err_ikd").trigger("click");
												cash("#messageErrIkd").text("ANTREAN PELAYANAN IKD SUDAH MENCAPAI MAKSIMAL PADA TANGGAL YANG DIPILIH");
											}
										}
										
										if(liburNasional.indexOf( value ) != -1){
											var hasilTanggal = liburNasional.indexOf(value);
											if(hasilTanggal == null){
												return true;
											}else{
												cash("#tgl_aktivasi").val("");
												cash("#mod_err_ikd").trigger("click");
												cash("#messageErrIkd").text("TANGGAL AKTIVASI IKD YANG DIPILIH MERUPAKAN LIBUR NASIONAL, TIDAK ADA PELAYANAN");
											}
										}
									});
								});
							}
							return true;
						}
						return blockedTanggal.includes(date.format('DD-MM-YYYY'));
					},
					minDate: tglSekarang,
					/*maxDate: tglSekarang.clone().add(31, 'day'),*/
				},
				lang: 'id-ID',
				format: 'DD-MM-YYYY',
				readonly: false,
				grid: 2,
				autoApply: false,
				locale: {
					cancel: 'Batal',
					apply: 'Ok'
				},
				zIndex: 9999999999,
				header: "<div style='font-size: 12px; color: #08503c;'>"+
							"<span style='background-image: repeating-linear-gradient(135deg,transparent,var(--color-bg-locked) 2px,transparent 2px,transparent 4px); padding: 5px; width: fit-content; font-style: italic; font-weight: 900;'>AM</span> : Antrean Pelayanan Sudah Mencapai Maksimal"+
						"</div>"+
						"<br>"+
						"<br>"+
						"<div style='font-size: 12px; color: #b91c1c;'>"+
							"<span style='background-image: repeating-linear-gradient(135deg,transparent,var(--color-bg-locked) 2px,transparent 2px,transparent 4px); padding: 5px; width: fit-content; font-style: italic; font-weight: 900;'>LN</span> : Libur Nasional"+
						"</div>",
			});
			
			cash("#ketentuan").on("change",function(){
				if(cash("#ketentuan").is(":checked")){
					cash("#mod_sk").trigger("click");
				}
			});
			
			cash("#doc_ktpel").on('change',function(){
				var fileInput_2 = document.getElementById('doc_ktpel');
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
				
				cash("#label_doc_ktpel").text("UBAH FOTO / GAMBAR");
				cash("#label_doc_ktpel").removeAttr("class");
				cash("#label_doc_ktpel").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
			});
		});
	</script>
</div>