<? 
$config=config("Config_app");
$wilayah=service("wilayah",["kec"=>"kec","kel"=>"kel",
	"value"=>["no_prop"=>$config->noProp,"no_kab"=>$config->noKab,"no_kec"=>null,"no_kel"=>null]
]);
?>
<div class="w-full xl:grid lg:grid md:grid sm:grid xl:grid-cols-4 lg:grid-cols-5 gap-2">
	<div class="xl:col-start-2 xl:col-end-4 lg:col-start-2 lg:col-end-5 md:col-start-1 md:col-end-4 xl:flex flex-col xl:h-screen flex py-5 xl:py-0 my-10 xl:my-0">
		<div class="my-auto mx-auto bg-transparent w-full">
			<div class="w-full intro-x overflow-hidden font-bold">
				<div class="grid grid-cols-1 gap-2 place-content-center">
					<div class="bg-green-900 bg-opacity-70 rounded-3xl m-3">
						<div class="m-10">
							<div class="flex py-0 xl:py-0 my-0 xl:my-0">
								<div class="my-auto mx-3 bg-transparent rounded-xl w-full">
									<div class="intro-x text-white text-3xl font-bold text-center">PENDAFTARAN AKUN</div>
								</div>
							</div>
							<form data-component="formCari" action="<?=site_url("home/simpanDaftar")?>" method="POST" novalidate="true" >
								<div class="grid xl:grid-cols-2 lg:grid-cols-2 md:grid-cols-1 sm:grid-cols-1 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NIK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NIK TIDAK SESUAI" placeholder="NIK" data-pristine-required="true" data-pristine-required-message="NIK WAJIB DIISI" name="input[NIK]" id="nik" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NO KK</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="16" data-pristine-minlength="16" data-pristine-minlength-message="JUMLAH KARAKTER NO KK TIDAK SESUAI" placeholder="No KK" data-pristine-required="true" data-pristine-required-message="NO KK WAJIB DIISI" name="input[NO_KK]" id="no_kk" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NAMA LENGKAP PEMOHON</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-alias="nama" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Nama Lengkap Pemohon" data-pristine-required="true" data-pristine-required-message="NAMA LENGKAP PEMOHON WAJIB DIISI" name="input[NAMA]" id="nama" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">ALAMAT</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-alias="alamat" data-inputmask-casing="upper" data-inputmask-greedy="false" placeholder="Alamat Tinggal Saat Ini" data-pristine-required="true" data-pristine-required-message="ALAMAT WAJIB DIISI" name="input[ALAMAT]" id="alamat" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">KECAMATAN</label>
										<div class="form-inline">
											<!-- <select class="tom-select w-full" data-search="true" data-field="fieldTail" name="input[KEC]" id="kec" data-pristine-notzero="true" data-pristine-notzero-message="KECAMATAN HARUS DIPILIH" data-pristine-required="true" data-pristine-required-message="KECAMATAN HARUS DIPILIH">
												<option value="0">== Pilih Kecamatan ==</option>
												<option value="1">Kecamatan 1</option>
												<option value="2">Kecamatan 2</option>
												<option value="3">Kecamatan 3</option>
											</select> -->
											<?=$wilayah->showKec("input[KEC]",["url"=>"wilayah/getKelLokal","class"=>"tom-select w-full","default"=>"== Pilih Kecamatan ==","field"=>"fieldTail","search"=>"true"])?>
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">KELURAHAN</label>
										<div class="form-inline">
											<!-- <select class="tom-select w-full" data-search="true" data-field="fieldTail" name="input[KEL]" id="kel" data-pristine-notzero="true" data-pristine-notzero-message="KELURAHAN HARUS DIPILIH" data-pristine-required="true" data-pristine-required-message="KELURAHAN HARUS DIPILIH">
												<option value="0">== Pilih Kelurahan ==</option>
												<option value="1">Kelurahan 1</option>
												<option value="2">Kelurahan 2</option>
												<option value="3">Kelurahan 3</option>
											</select> -->
											<?=$wilayah->showKel("input[KEL]",["class"=>"tom-select w-full","default"=>"== Pilih Kelurahan/Desa ==","field"=>"fieldTail","search"=>"true"])?>
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">NOMOR HANDPHONE</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-mask="9{+}" data-inputmask-greedy="false" maxlength="15" data-pristine-minlength="8" data-pristine-minlength-message="NOMOR HANDPHONE KURANG DARI 8 DIGIT" placeholder="Nomor Handphone Yang Aktif" data-pristine-required="true" data-pristine-required-message="NOMOR HANDPHONE WAJIB DIISI" name="input[NO_HP]" id="no_hp" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">E-MAIL</label>
										<div class="form-inline">
											<input type="text" class="login__input form-control p-2 border-white block" data-inputmask-alias="email" data-pristine-email="true" data-pristine-email-message="FORMAT E-MAIL TIDAK VALID" data-pristine-required="true" data-pristine-required-message="E-MAIL WAJIB DIISI" placeholder="E-Mail Yang Aktif" name="input[EMAIL]" id="email" autocomplete="false">
										</div>
									</div>
									<div class="intro-x mt-3">
										<label class="form-label w-full text-white">PASSWORD</label>
										<div class="form-inline">
											<input type="password" class="login__input form-control p-2 border-white block" placeholder="Password" data-inputmask-mask="" data-inputmask-greedy="false" data-pristine-required="true" data-pristine-required-message="PASSWORD WAJIB DIISI" name="input[PASSWORD]" id="password" autocomplete="new-password">
										</div>
									</div>
									
									<div class="intro-x mt-3" id="div-captcha">
										<label class="form-label w-full text-white">KODE VERIFIKASI</label>
										<div class="form-inline w-full">
											<input type="text" class="form-control p-4 border-gray-300 block" data-inputmask-mask="" data-inputmask-greedy="false" placeholder="Kode Verifikasi" data-pristine-required-message="KODE VERIFIKASI WAJIB DIISI" name="cek[captcha]">
											<img src="" class="bg-green-500 cursor-pointer tooltip" data-placement="bottom" data-theme="light" title="Klik Untuk Mengganti Kode Verifikasi" alt="Kode verifikasi" id="image_captcha_daftar">
										</div>
										<div class="form-help mt-0 ml-5 italic text-yellow-300">
											<ol class="list-disc">
												<li class="ml-3">Klik Gambar Untuk Memuat Ulang Kode Verifikasi</li>
											</ol>
										</div>
									</div>
								</div>
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-x-4 gap-y-2 mt-3">
									<marquee behavior=scroll direction="left" scrollamount="5"><div class="intro-x mt-3 text-white text-base font-bold text-center">SILAKAN MASUKKAN SEMUA DATA PADA FORM PENDAFTARAN DIATAS DENGAN BENAR</div></marquee>
									<div class="intro-x mt-2 text-center xl:text-center">
										<button type="submit" class="btn bg-green-500 text-green-900 py-1 w-full text-lg font-bold tracking-widest border-none hover:bg-yellow-300 hover:text-yellow-700">DAFTAR</button>
									</div>
								</div>
								<div class="grid xl:grid-cols-1 lg:grid-cols-1 md:grid-cols-1 sm:grid-cols-1 gap-x-4 gap-y-2 mt-3">
									<div class="intro-x mt-2 text-center xl:text-center">
										<a href="<?=base_url()?>/home/aktivasi" class="intro-x btn bg-red-500 text-white hover:bg-yellow-300 hover:text-yellow-700 box mr-2 flex items-center ml-auto sm:ml-0" data-component="ajaxLink" data-target="form_aktivasi" data-hidden="form_daftar" id="redirect_aktivasi">
											Aktivasi Akun? Klik Disini
										</a>
									</div>
								</div>
							</form>
							<div class="form-inline w-full place-content-end mt-5">
								<a href="javascript:;" class="intro-x btn box mr-2 flex items-center ml-auto sm:ml-0" data-component="backLink" data-show="form_login" data-hidden="form_daftar">
									Sudah Memiliki Akun, Klik Login Disini
								</a>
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
		cash("#image_captcha_daftar").on("click",function(){
			cash(this).attr("src","<?=site_url("home/showCaptcha?_=")?>"+Math.floor(Date.now() / 1000));
			app.showLoading();
		});
		cash("#image_captcha_daftar").on("load",function(){
			app.hideLoading();
		});
		cash("#image_captcha_daftar").trigger("click");
	});
</script>