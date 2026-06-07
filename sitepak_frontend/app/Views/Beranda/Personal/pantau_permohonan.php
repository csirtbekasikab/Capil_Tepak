<div class="box rounded-xl p-5 mt-3" id="hal_pantau">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		PANTAU PENGAJUAN PERMOHONAN
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl mb-40">
							<div class="m-5">
								<form action="<?=site_url("Beranda/Personal/listPantauPermohonan")?>" data-component="formCari" data-target="listPantau" data-hidden="act" id="formCari" method="POST" novalidate="true">
									<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
										<div class="mt-3">
											<label class="form-label w-full text-white">JENIS PERMOHONAN</label>
											<div class="form-inline">
												<select class="tom-select w-full" data-search="false" data-field="fieldTail" name="input[JENIS_PERMOHONAN]" id="jenis_permohonan" data-pristine-notzero="true" data-pristine-notzero-message="JENIS PERMOHONAN HARUS DIPILIH" data-pristine-required="true" data-pristine-required-message="JENIS PERMOHONAN HARUS DIPILIH">
													<option value="0">== Pilih Jenis Permohonan ==</option>
													<option value="1">KTP-EL</option>
													<option value="2">KIA</option>
													<option value="3">Kartu Keluarga</option>
													<option value="4">Akta Kelahiran</option>
													<option value="5">Surat Keterangan Pindah</option>
													<option value="6">Identitas Kependudukan Digital</option>
													<option value="7">Pekalahiria</option>
													<option value="8">Salam</option>
													<option value="9">Perbaharui Profil Data Alamat</option>
												</select>
											</div>
										</div>
										<div class="mt-3 grid grid-cols-12 gap-2">
											<button type="submit" class="col-span-12 md:col-span-6 btn bg-green-500 text-green-900 py-2 text-xs lg:text-lg font-bold border-none hover:bg-yellow-300 hover:text-yellow-700 w-full tracking-widest" id="cek_permohonan">
												CEK
											</button>
											<a href="javascript:;" class="col-span-12 md:col-span-6 btn bg-red-500 text-white py-2 text-xs lg:text-lg font-bold border-none hover:bg-yellow-300 hover:text-yellow-700 w-full tracking-widest" data-component="backLink" data-show="hal_1" data-hidden="hal_2">
												BATAL
											</a>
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
	<div id="listPantau"></div>
</div>