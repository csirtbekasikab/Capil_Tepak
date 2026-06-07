<div class="box rounded-xl p-5 mt-3" id="hal_ubah_data_profil">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		UBAH FOTO PROFIL
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
							<div class="m-5">
								<form data-component="formInput" method="post" action="<?=site_url("Beranda/Personal/saveFotoProfil")?>" enctype="multipart/form-data" id="form-permohonan-ubah-foto-profil">
									<div class="grid grid-cols-12 gap-x-4 gap-y-2 mt-2">
										<div class="mt-2 col-span-12">
											<?
											if($doc_foto_profil == 0 || !file_exists(getcwd()."/".$path_foto_profil)){
												$srcFotoProfil = base_url().'/template/images/users_profile/default.png'.'?_='.time();
											}else{
												$srcFotoProfil = base_url().'/'.$path_foto_profil.'?_='.time();
											}
											?>
											<label class="form-label w-full text-white text-center">FOTO PROFIL</label>
											<div class="grid grid-cols-12 gap-x-4 gap-y-2">
												<div class="col-span-12 lg:col-span-12 flex items-center justify-center place-content-center">
													<div class="w-32 h-32 flex-none image-fit relative tooltip" title="Lihat Foto Profil">
														<img class="rounded-full zoom-in transform" src="<?=$srcFotoProfil;?>" data-action="zoom">
													</div>
												</div>
												<div class="col-span-12 lg:col-span-12 items-center justify-center place-content-center">
													<div class="w-full form-inline mt-0">
														<label for="doc_foto_profil" class="btn bg-yellow-500 text-green-900 py-2 w-full text-xs font-medium md:text-base tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="label_doc_foto_profil">CARI FOTO / GAMBAR</label>
														<input type="file" id="doc_foto_profil" name="doc_foto_profil" class="hidden bg-white form-control cursor-pointer" is="file-resize" data-max-height="960" data-max-width="960" data-quality="1">
													</div>
													<div class="form-help mt-1 ml-5 italic text-yellow-300">
														<ol class="list-disc">
															<li class="ml-0">Pastikan Foto/Gambar Dengan Tipe File JPG/JPEG Maksimal 5 MB (5.120 KB)</li>
														</ol>
													</div>
												</div>
											</div>
										</div>
										<div class="mt-3 col-span-12 text-center xl:text-center">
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
		cash("#doc_foto_profil").on('change',function(){
			var fileInput_1 = document.getElementById('doc_foto_profil');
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
			
			cash("#label_doc_foto_profil").text("UBAH FOTO / GAMBAR");
			cash("#label_doc_foto_profil").removeAttr("class");
			cash("#label_doc_foto_profil").attr("class","btn bg-yellow-300 text-yellow-700 py-2 w-full text-xs lg:text-base font-bold tracking-widest border-none hover:bg-yellow-500 hover:text-green-700");
		});
	});
</script>