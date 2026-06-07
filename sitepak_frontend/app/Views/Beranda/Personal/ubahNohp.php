<div class="box rounded-xl p-5 mt-3" id="hal_ubah_no_hp">
	<div class="text-sm font-bold md:text-lg md:font-lg text-center items-center justify-center">
		UBAH NOMOR HANDPHONE
	</div>
	<div class="w-full xl:grid lg:grid md:grid sm:grid lg:grid-cols-6 gap-2">
		<div class="xl:col-start-3 xl:col-end-5 lg:col-start-2 lg:col-end-6 xl:flex flex-col flex">
			<div class="my-auto mx-auto bg-transparent w-full">
				<div class="w-full overflow-hidden font-bold">
					<div class="grid grid-cols-1 gap-2 place-content-center">
						<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
							<div class="m-5">
								<form id="formUbahNoHp" action="<?=site_url("Beranda/Personal/saveNohp")?>" data-component="formInput" method="post" data-confirm="Apakah Data Yang Diinputkan Sudah Benar">
									<div class="grid grid-cols-1 gap-x-4 gap-y-2 mt-3">
										<div class="mt-2">
											<label class="form-label w-full text-white">NOMOR HANDPHONE LAMA</label>
											<div class="form-inline has-error">
												<div class="input-group w-full">
													<div class="input-group-text p-4 flex items-center" style="background-color:#10b981; border-color:#10b981;">+62</div>
													<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="15" data-pristine-minlength="8" data-pristine-minlength-message="NOMOR HANDPHONE LAMA KURANG DARI 8 DIGIT" placeholder="Nomor Handphone Lama" data-pristine-required="true" data-pristine-required-message="NOMOR HANDPHONE LAMA WAJIB DIISI" name="input[OLD_NO_HP]" id="old_no_hp" autocomplete="nope">
												</div>
											</div>
										</div>
										<div class="mt-2">
											<label class="form-label w-full text-white">NOMOR HANDPHONE BARU</label>
											<div class="form-inline has-error">
												<div class="input-group w-full">
													<div class="input-group-text p-4 flex items-center" style="background-color:#10b981; border-color:#10b981;">+62</div>
													<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="15" data-pristine-minlength="8" data-pristine-minlength-message="NOMOR HANDPHONE BARU KURANG DARI 8 DIGIT" placeholder="Nomor Handphone Baru" data-pristine-required="true" data-pristine-required-message="NOMOR HANDPHONE BARU WAJIB DIISI" name="input[NEW_NO_HP]" id="new_no_hp" autocomplete="nope">
												</div>
											</div>
										</div>
										<div class="mt-2">
											<label class="form-label w-full text-white">ULANGI NOMOR HANDPHONE BARU</label>
											<div class="form-inline has-error">
												<div class="input-group w-full">
													<div class="input-group-text p-4 flex items-center" style="background-color:#10b981; border-color:#10b981;">+62</div>
													<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="15" data-pristine-minlength="8" data-pristine-minlength-message="ULANGI NOMOR HANDPHONE BARU KURANG DARI 8 DIGIT" placeholder="Ulangi Nomor Handphone Baru" data-pristine-required="true" data-pristine-required-message="ULANGI NOMOR HANDPHONE BARU WAJIB DIISI" name="input[RENEW_NO_HP]" id="renew_no_hp" autocomplete="nope" data-pristine-equals="#new_no_hp" data-pristine-equals-message="NOMOR HANDPHONE BARU YANG DIINPUTKAN TIDAK SAMA">
												</div>
											</div>
										</div>
										<div class="mt-2" id="div-captcha">
											<label class="form-label w-full text-white">CAPTCHA</label>
											<div class="form-inline has-error w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
												<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-ubah-no-hp]" id="cek-captcha-ubah-no-hp">
												<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_ubah_no_hp" is="img-server">
											</div>
											<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
												<ol class="list-none">
													<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
												</ol>
											</div>
										</div>
										<div class="mt-2 form-inline">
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
										<div class="mt-2 text-center xl:text-center">
											<div class="grid grid-cols-2 gap-2 place-content-center">
												<button type="submit" class="btn bg-green-500 text-green-900 py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="lanjutAktivasiNoHp">
													LANJUTKAN
												</button>
												<a href="javascript:;" class="btn bg-red-500 text-white py-2 w-full text-xs lg:text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" data-component="backLink" data-show="hal_1" data-hidden="hal_2">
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
						<div class="m-3">
							<div class="flex flex-col sm:flex-row items-center">
								<div class="text-center sm:text-left w-full">
									<a href="<?=site_url("Beranda/Personal/aktivasiNoHp")?>" class="p-2 btn w-full text-xs lg:text-lg font-bold bg-green-300 text-green-700 hover:bg-red-300 hover:text-red-700 border-none text-center items-center justify-center" data-component="ajaxLink" data-target="hal_3" data-hidden="hal_2" id="keAktivasiUbahNoHp">
										Aktivasi Perubahan Nomor Handphone? Klik Disini
									</a>
								</div>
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
		
		cash("#image_captcha_ubah_no_hp").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
			cash("#cek-captcha-ubah-no-hp").val("");
		});
		cash("#image_captcha_ubah_no_hp").on("load",function(){
			app.hideLoading();
		});
		cash("#image_captcha_ubah_no_hp").trigger("click");
	});
</script>