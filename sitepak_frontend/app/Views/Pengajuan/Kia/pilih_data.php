<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
	<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
		<div class="my-auto mx-auto bg-transparent w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2 place-content-center">
					<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
						<div class="m-10">
							<div class="intro-y text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center text-white">
								PERMOHONAN KARTU IDENTITAS ANAK (KIA)
							</div>
							<form data-component="formCari" action="<?=site_url("home/daftar")?>" method="POST" novalidate="true">
								<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NIK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="nik" id="nik" autocomplete="false" readonly value="1234567890123456">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NO KK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-none block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NO KK TIDAK SESUAI" placeholder="No KK" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="no_kk" id="no_kk" autocomplete="false" readonly value="3216000000000000">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NAMA LENGKAP</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-none block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP WAJIB DIISI" name="nama" id="nama" autocomplete="false" readonly value="NAMA LENGKAP DARI NIK">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">KECAMATAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-none block" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Kecamatan" data-pristine-required="true" data-pristine-required-message="KECAMATAN WAJIB DIISI" name="kec" id="kec" autocomplete="false" readonly value="NAMA KECAMATAN DARI NIK">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">DESA/KELURAHAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-none block" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Desa/Kelurahan" data-pristine-required="true" data-pristine-required-message="DESA/KELURAHAN WAJIB DIISI" name="kel" id="kel" autocomplete="false" readonly value="NAMA DESA/KELURAHAN DARI NIK">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">ALASAN CETAK</label>
										<div class="form-inline">
											<select class="tom-select w-full" data-search="false" data-field="fieldTail" name="alasan" id="alasan">
												<option value="0">== Pilih Alasan ==</option>
												<option value="1">Pembuatan KIA Baru</option>
												<option value="2">KIA Hilang</option>
												<option value="3">KIA Rusak</option>
												<option value="4">Perubahan Data</option>
											</select>
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NOMOR AKTA KELAHIRAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-none block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nomor Akta Kelahiran" data-pristine-required="true" data-pristine-required-message="NOMOR AKTA KELAHIRAN WAJIB DIISI" name="no_akta_lahir" id="no_akta_lahir" autocomplete="false" value="NOMOR AKTA KELAHIRAN DARI KIA">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">UPLOAD DOKUMEN</label>
										<div class="w-full tooltip" title="Pilih Dokumen">
											<input type="file" id="file" name="file" class="bg-white form-control cursor-pointer">
										</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Upload Akta Kelahiran Untuk Pembuatan KIA Baru Atau KIA Rusak Atau Perubahan Data</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Upload Surat Kehilangan Untuk Alasan KIA Hilang</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Format Tipe File JPG/PNG Dengan Ukuran Gambar Maksimal 5 MB</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Posisi Gambar Harus Tegak Horizontal</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">UPLOAD PAS FOTO</label>
										<div class="w-full tooltip" title="Pilih Dokumen">
											<input type="file" id="file" name="file" class="bg-white form-control cursor-pointer">
										</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Hanya Untuk Anak Diatas Usia 5 Tahun</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Format Tipe File JPG/PNG Dengan Ukuran Gambar Maksimal 5 MB</div>
										<div class="form-help mt-0 ml-2 italic text-yellow-300">&#42; Posisi Gambar Harus Tegak Horizontal</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">JENIS PENGAMBILAN</label>
										<div class="form-inline">
											<select class="tom-select w-full" data-search="false" data-field="fieldTail" name="pengambilan" id="pengambilan">
												<option value="0">== Pilih Pengambilan ==</option>
												<option value="1">Loket Pengambilan Kantor Kecamatan</option>
												<option value="2">Antar Via POS</option>
											</select>
										</div>
									</div>
									<div class="intro-x mt-3">
										<div class="flex items-center mr-auto form-inline">
											<div class="form-check mr-2 w-full">
												<input class="form-check-input checked:bg-green-500" type="checkbox" value="1" name="persetujuan" id="persetujuan">
												<label class="form-check-label text-white" for="persetujuan">Syarat dan Ketentuan Yang Berlaku</label>	
											</div>
											<a href="javascript:;" class="hidden flex items-center p-2 mb-1 transition duration-300 ease-in-out bg-gray-600 hover:bg-theme-3 rounded-md tooltip" title="Lihat Detail" data-placement="top" data-theme="light" data-toggle="modal" data-target="#sk" id="mod_sk">
												<i data-feather="search" class="w-4 h-4 mr-1"></i>Lihat Detail
											</a>
										</div>
									</div>
									<div class="intro-x mt-2 text-center xl:text-center">
										<div class="grid grid-cols-2 gap-2 place-content-center">
											<a href="javascript:;" class="btn bg-red-500 text-white py-1 w-full lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="permohonan_kia" data-hidden="cetak_kia">
												<i data-feather="x-circle" class="w-5 h-5 mr-2"></i>BATAL
											</a>
											<button type="submit" class="btn bg-green-500 text-green-900 py-1 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">AJUKAN<i data-feather="send" class="w-5 h-5 ml-2"></i></button>
										</div>
									</div>
								</div>
								<div id="sk" class="modal overflow-y-auto show" data-backdrop="static" tabindex="-1" aria-hidden="true">
									<div class="modal-dialog modal-xl">
										<div class="modal-content">
											<a data-dismiss="modal" href="javascript:;">
												<i data-feather="x" class="w-8 h-8 text-gray-500"></i>
											</a>
											<div class="modal-header p-5">
												<h2 class="font-medium text-base mr-auto">Syarat Dan Ketentuan</h2>
											</div>
											<div class="modal-body">
												<div class="intro-y mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
													<div class="px-2">
														<div class="truncate sm:whitespace-normal font-medium text-sm">Syarat 1</div>
														<span class="text-base font-bold hover:text-white"><?//=$lib->namaWilayah($dataAppUser->no_prop,$dataAppUser->no_kab)?></span>
													</div>
												</div>
												<div class="intro-y mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
													<div class="px-2">
														<div class="truncate sm:whitespace-normal font-medium text-sm">Syarat 2</div>
														<span class="text-base font-bold hover:text-white"><?//=$dataAppUser->ref_lembaga->nama_lembaga_pengguna?></span>
													</div>
												</div>
												<div class="intro-y mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
													<div class="px-2">
														<div class="truncate sm:whitespace-normal font-medium text-sm">Ketentuan 1</div>
														<span class="text-base font-bold hover:text-white"><?//=$dataAppUser->ref_lembaga->nama_dashboard?></span>
													</div>
												</div>
												<div class="intro-y mb-1 col-span-12 md:col-span-6 xl:col-span-6 box bg-gray-200 hover:bg-theme-1 hover:text-white p-1">
													<div class="px-2">
														<div class="truncate sm:whitespace-normal font-medium text-sm">Ketentuan 2</div>
														<span class="text-base font-bold hover:text-white"><?//=$dataAppUser->ref_lembaga->nama_dashboard?></span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<script type="text/javascript">
									cash(function(){
										cash("#persetujuan").on("change",function(){
											if(cash("#persetujuan").is(":checked")){
												cash("#mod_sk").trigger("click");
											}
										});
									});
								</script>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>