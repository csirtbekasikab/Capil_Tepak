<div class="grid grid-cols-3 gap-4 justify-items-center mx-5">
	<div class="flex justify-center items-center w-full">
		&nbsp;
	</div>
	<div class="flex justify-center items-center w-full">
		<form id="<?=$id?>" data-component="formPaging" data-target="<?=$target?>" action=<?=$action?> method="post">
			<div class="col-span-12 flex items-center justify-center sm:justify-center">
				<?if($paginator->currentPage()>1):?>
					<a class="text-normal px-0.5 mx-1 bg-theme-1 rounded text-white cursor-pointer" data-paging="prev"><i data-feather="rewind" class="m-1"></i></a>
				<?else:?>
					<span class="text-normal px-0.5 mx-1 bg-theme-2 rounded text-white"><i data-feather="rewind" class="m-1"></i></span>
				<?endif;?>
				<span class="text-normal p-2 mx-1 rounded bg-theme-1 dark:bg-theme-1 text-white" data-paging="page"><h3 class="text-2xl font-medium leading-none"><?=$paginator->currentPage()?></h3></span>
				<input type="hidden" name="page" data-paging="page" value="<?=$paginator->currentPage()?>" />
				<? 
				unset($_POST["page"]);
				foreach($_POST as $key=>$value):
					if(is_array($value)):
						foreach($value as $key1=>$value1):?>
							<input type="hidden" name="<?=$key."[".$key1."]"?>" value="<?=$value1?>" />
				<?
						endforeach;
					else:?>
						<input type="hidden" name="<?=$key?>" value="<?=$value?>" />
				<?
					endif;        
				endforeach;?>
				<?if($paginator->hasMorePages()):?>
					<a class="text-normal px-0.5 mx-1 bg-theme-1 rounded text-white cursor-pointer" data-paging="next"><i data-feather="fast-forward" class="m-1"></i></a>
				<?else:?>
					<span class="text-normal px-0.5 mx-1 bg-theme-2 rounded text-white"><i data-feather="fast-forward" class="m-1"></i></span>   
				<?endif;?>
			</div>    
		</form>
	</div>
	<div class="flex justify-end items-center w-full">
		<? if(method_exists($paginator,"total")):?>
			<div class="col-span-12 flex flex-wrap sm:flex-nowrap text-center">
				<div class="block mx-auto">
					<span class="text-theme-1 font-bold"><?=number_format($paginator->total(),0,",",".")?></span> Data, <span class="text-theme-1 font-bold"><?=number_format($paginator->lastPage(),0,",",".")?></span> Halaman
				</div>
			</div>
		<? endif;?>
	</div>
</div>