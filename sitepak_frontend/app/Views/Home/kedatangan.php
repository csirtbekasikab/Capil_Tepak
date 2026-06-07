<? 
$config=config("Config_app");
$wilayah=service("wilayah",["kec"=>"kec_datang","kel"=>"kel_datang",
	"value"=>["no_prop"=>$config->noProp,"no_kab"=>$config->noKab,"no_kec"=>null,"no_kel"=>null]
]);
?>
<div class="w-full grid xl:grid-cols-5 lg:grid-cols-6 gap-2 my-2">
	<div class="xl:col-start-2 xl:col-end-5 lg:col-start-1 lg:col-end-7 flex flex-col">
		<div class="my-auto mx-auto w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2">
					<div class="mx-8">
						<div class="intro-x flex flex-col sm:flex-row items-center grid xl:grid-cols-2 lg:grid-cols-2 md:grid-cols-1 sm:grid-cols-1 gap-2">
							<div class="lg:mr-auto">
								<a href="<?=base_url()?>/home/pantau_kedatangan" class="p-2 intro-x btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box flex items-center text-xs" data-component="ajaxLink" data-target="form_pantau_kedatangan" data-hidden="form_kedatangan" id="redirect_pantau_kedatangan">
									Pantau Permohonan Kedatangan? Klik Disini
								</a>
							</div>
						</div>
					</div>
					<div class="mx-8 bg-red-700 bg-opacity-100 rounded-lg">
						<div class="m-5">
							<div class="intro-x text-white text-base font-bold text-center">PERMOHONAN KEDATANGAN DARI LUAR KABUPATEN BEKASI</div>
							<form data-component="formCari" action="<?=site_url("home/simpanKedatangan")?>" method="POST" novalidate="true" >
								<div class="intro-x grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-2 mt-3">
									<div class="intro-x mt-0 text-white text-sm font-bold text-left">
										Silakan isi semua data pada form permohonan kedatangan dibawah dengan benar, apabila data yang anda isi tidak benar maka permohonan kedatangan tidak dapat disetujui. Pengiriman informasi permohonan kedatangan hanya dilakukan pada hari senin s/d jumat pukul 08:00 s/d 15:30 WIB melalui whatsapp dan e-mail, Sedangkan hari sabtu, minggu dan tanggal merah libur.
									</div>
								</div>
								<div class="intro-x grid xl:grid-cols-3 lg:grid-cols-3 md:grid-cols-1 sm:grid-cols-1 gap-2 mt-3">
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">NOMOR SURAT PINDAH / SKPWNI</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nomor Surat Pindah / SKPWNI" data-pristine-required="true" data-pristine-required-message="NOMOR SURAT PINDAH / SKPWNI WAJIB DIISI" name="input[NO_SKPWNI]" id="no_skpwni" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">NIK PEMOHON</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">NAMA LENGKAP PEMOHON</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap Pemohon" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP PEMOHON WAJIB DIISI" name="input[NAMA]" id="nama" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">ALAMAT TUJUAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Alamat Tujuan" data-pristine-required="true" data-pristine-required-message="ALAMAT TUJUAN WAJIB DIISI" name="input[ALAMAT]" id="alamat" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">KECAMATAN TUJUAN</label>
										<div class="form-inline">
											<?=$wilayah->showKec("input[KEC_DATANG]",["url"=>site_url("wilayah/getKelLokal"),"class"=>"tom-select w-full font-normal text-left","default"=>"== Pilih Kecamatan Tujuan ==","field"=>"fieldTail","pristine-notzero"=>"true","pristine-notzero-message"=>"KECAMATAN TUJUAN HARUS DIPILIH","pristine-required"=>"true","pristine-required-message"=>"KECAMATAN TUJUAN HARUS DIPILIH","search"=>"true"])?>
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">KELURAHAN TUJUAN</label>
										<div class="form-inline">
											<?=$wilayah->showKel("input[KEL_DATANG]",["class"=>"tom-select w-full font-normal text-left","default"=>"== Pilih Desa/Kel Tujuan ==","field"=>"fieldTail","pristine-notzero"=>"true","pristine-notzero-message"=>"KELURAHAN TUJUAN HARUS DIPILIH","pristine-required"=>"true","pristine-required-message"=>"KELURAHAN TUJUAN HARUS DIPILIH","search"=>"true"])?>
										</div>
									</div>
									<?/*
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">DUSUN TUJUAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Dusun Tujuan" name="input[DUSUN]" id="dusun" autocomplete="false" maxlength="100">
										</div>
										<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs">
											<ol class="list-none">
												<li class="ml-0">Kosongkan Apabila Dusun Tujuan Tidak Ada</li>
											</ol>
										</div>
									</div>
									*/?>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">NOMOR HANDPHONE</label>
										<div class="form-inline">
											<div class="input-group w-full">
												<div class="input-group-text p-4 flex items-center" style="background-color:#10b981; border-color:#10b981;">+62</div>
												<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="15" data-pristine-minlength="8" data-pristine-minlength-message="NOMOR HANDPHONE KURANG DARI 8 DIGIT" placeholder="Nomor Handphone Yang Aktif" data-pristine-required="true" data-pristine-required-message="NOMOR HANDPHONE WAJIB DIISI" name="input[NO_HP]" id="no_hp" autocomplete="false">
											</div>
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">E-MAIL</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="email" data-inputmask-casing="lower" data-pristine-email="true" data-pristine-email-message="FORMAT E-MAIL TIDAK VALID" data-pristine-required="true" data-pristine-required-message="E-MAIL WAJIB DIISI" placeholder="E-Mail Yang Aktif" name="input[EMAIL]" id="email" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-2">
										<label class="form-label w-full text-white">CATATAN PERMOHONAN</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-4 border-white block" data-inputmask-alias="" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Catatan Permohonan (Maksimal 60 Karakter)" name="input[CATATAN]" id="catatan" autocomplete="false" maxlength="60">
										</div>
										<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-left">
											<ol class="list-none">
												<li class="ml-0">Kosongkan Apabila Tidak Ada Catatan</li>
											</ol>
										</div>
									</div>
									<div class="intro-x mt-2" id="div-captcha">
										<label class="form-label w-full text-white">CAPTCHA</label>
										<div class="form-inline w-full flex flex-col lg:flex-row place-content-center align-center text-center items-center">
											<input type="text" class="form-control p-4 border-white block sm:rounded-r-none" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Captcha" data-pristine-required="true" data-pristine-required-message="CAPTCHA WAJIB DIISI" name="cek[captcha-kedatangan]">
											<img src="" class="bg-green-500 hover:bg-green-600 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Memuat Ulang Captcha" alt="Captcha" id="image_captcha_kedatangan" is="img-server">
										</div>
										<div class="form-help mt-1 ml-0 italic text-yellow-300 text-xs text-center lg:text-left">
											<ol class="list-none">
												<li class="ml-0">Klik Gambar Untuk Memuat Ulang Captcha</li>
											</ol>
										</div>
									</div>
								</div>
								<div class="intro-x grid grid-cols-2 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-2 text-center xl:text-center">
										<button type="submit" class="btn bg-green-500 text-green-900 p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700" id="simpan_kedatangan">AJUKAN PERMOHONAN</button>
									</div>
									<div class="intro-x mt-2 text-center xl:text-center">
										<a href="javascript:;" class="btn bg-red-300 text-red-700 hover:bg-yellow-300 hover:text-yellow-700 box p-2 w-full text-xs lg:text-base font-bold lg:tracking-widest border-none" data-component="backLink" data-show="form_login" data-hidden="form_kedatangan">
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

<script type="text/javascript">
	cash(function(){
		cash("#image_captcha_kedatangan").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
		});
		cash("#image_captcha_kedatangan").on("load",function(){
			app.hideLoading();
		});
		cash('#image_captcha_login').trigger('click');
		cash('#image_captcha_daftar').trigger('click');
		cash('#image_captcha_lupa_password').trigger('click');
		cash('#image_captcha_renew_password').trigger('click');
		cash('#image_captcha_kedatangan').trigger('click');
		cash('#image_captcha_pantau_kedatangan').trigger('click');
	});
</script>