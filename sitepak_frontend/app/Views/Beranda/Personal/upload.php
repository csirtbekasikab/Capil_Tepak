<?$session = service("session");
?>
<div id="foto">
	<div class="intro-y flex flex-col sm:flex-row items-center mt-1">
		<h2 class="text-base font-bold mr-auto">
			Ubah Foto User Portal
		</h2>
	</div>
	<!-- BEGIN: Wizard Layout -->
	<form id="foto-utama" action="<?=site_url("Beranda/Personal/upload?userId=".$session->get('user_id'))?>" data-component="formInput" method="post">
		<div class=" box py-5 sm:py-5 mt-5">
			<div class="col-span-12 lg:flex lg:flex-wrap sm:flex-nowrap p-2 place-content-center">
				<div class="flex justify-center items-center lg:w-1/3 sm:w-2/3">
					<div class="input-group form-inline w-full tooltip" title="Pilih Foto">
						<input type="file" id="file" name="file" class="form-control cursor-pointer">
					</div>
				</div>
			</div>
			<div class="col-span-12 flex flex-wrap sm:flex-nowrap p-2 place-content-center">
				<div class="flex justify-center items-center w-full border-t border-gray-200 dark:border-dark-5 mt-5">
					<div class="bg-white dark:bg-dark-3 px-5 -mt-5 flex">
						<button type="submit" class="btn btn-success" id="simpan">Upload<i data-feather="save" class="w-5 h-5 ml-1"></i></button>
					</div>
				</div>
			</div>
		</div>
	</form>
	<!-- END: Wizard Layout -->
</div>
<div id="add-detail"></div>