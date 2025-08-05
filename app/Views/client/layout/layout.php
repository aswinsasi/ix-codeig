<?php
	$router         			=   service('router');
	$controllerName 			= 	preg_replace('/^.+\\\\/', '', $router->controllerName());
    $controllerName  			=   basename($controllerName);
    $actionName     			=   $router->methodName();



	$pgData['controllerName']	=	$controllerName;
	$pgData['actionName']		=	$actionName;

	$mainContent				=	isset($mainContent) ? view($mainContent,$pgData):'';
	$showSubheader 				=	isset($showSubheader) ? 'subheader-enabled subheader-fixed':'';
?>
<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<?= view('layout/partials/_doc-header') ?>	
	<!--end::Head-->
	<?= view('layout/partials/_scripts') ?>	
	<body id="kt_body" class="page-loading-enabled header-fixed header-mobile-fixed footer-fixed <?=$showSubheader?>" data-instant-intensity="25">

		<?= view("layout/partials/_page-loader.php") ?>

		<!--begin::Main-->
		<?= view("layout/partials/_header-mobile") ?>
		<div class="d-flex flex-column flex-root">
			<!--begin::Page-->
			<div class="d-flex flex-row flex-column-fluid page">
				<!--begin::Wrapper-->
				<div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
					<?= view("layout/partials/_header",$pgData) ?>
					<!--begin::Content-->
					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<?= $mainContent ?>
					</div>
					<!--end::Content-->
					
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::Main-->
		<?php
			/*
				<?= view("layout/partials/_extras/offcanvas/quick-panel.php") ?>
			
			*/
		?>
		<?= view("layout/partials/_extras/offcanvas/quick-actions.php") ?>
		
		<?= view("layout/partials/_extras/offcanvas/quick-user.php") ?>
		
		<?= view("layout/partials/_extras/scrolltop.php") ?>

		<script src="//instant.page/5.1.0" type="module" integrity="sha384-by67kQnR+pyfy8yWP4kPO12fHKRLHZPfEsiSXR8u2IKcTdxD805MGUXBzVPnkLHw"></script>
	</body>
	<!--end::Body-->
</html>