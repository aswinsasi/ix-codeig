<?php
	$router         			=   service('router');
	$controllerName 			= 	preg_replace('/^.+\\\\/', '', $router->controllerName());
    $controllerName  			=   basename($controllerName);
    $actionName     			=   $router->methodName();
    $params     				=   $router->params();
    
	$pgData['controllerName']	=	$controllerName;
	$pgData['actionName']		=	$actionName;
	$pgData['params']			=	$params;

	$mainContent				=	isset($mainContent) ? view($mainContent,$pgData):'';
	$showSubheader 				=	isset($showSubheader) ? 'subheader-enabled subheader-fixed':'';
	$showSidebar 				=	isset($showSidebar) ? $showSidebar :'';

?>
<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<?= view('admin/layout/partials/_doc-header') ?>	
	<!--end::Head-->
	<?= view('admin/layout/partials/_scripts') ?>	
	<body id="kt_body" class="header-fixed header-mobile-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading <?=$showSubheader?> <?=$showSidebar?>">
		<?= view("admin/layout/partials/_page-loader.php") ?>
		<!--begin::Main-->
		<?= view("admin/layout/partials/_header-mobile") ?>
		<div class="d-flex flex-column flex-root">
			<!--begin::Page-->
			<div class="d-flex flex-row flex-column-fluid page">
				<?= view("admin/layout/partials/_aside",$pgData) ?>
				<!--begin::Wrapper-->
				<div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
					<!--begin::X-mas banner-->
					<!-- <font style="font-size:15px;color: #f50606; font-family: cursive;font-weight:bolder;">
						<Marquee direction="left" style="background-color:#EAEBF4 !important" behavior="alternative" width="100%" height="80%">&nbsp;
							<img src="<?= base_url('custom/media/Christmas.gif') ?>" alt="Santa" style="width:1.9%;" loading="lazy" />
							&nbsp;
							Merry Christmas & Happy New Year
							&nbsp;
							<img src="<?= base_url('custom/media/Christmas.gif') ?>" alt="Santa" style="width:1.9%;" loading="lazy"/>
						</Marquee>
					</font> -->
					<!--End::X-mas banner-->
					<!--begin::Vishu banner-->
					<!-- <font style="font-size:15px;color: #f50606; font-family: cursive;font-weight:bolder;">
						<Marquee direction="left" style="background-color:#EAEBF4 !important" behavior="alternative" width="100%" height="80%">
							<p>Eid Mubarak & Happy Vishu</p>
						</Marquee>
					</font> -->
					<!--End::Vishu banner-->
					<?= view("admin/layout/partials/_header",$pgData) ?>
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
		<?php /* <?= view("admin/layout/partials/_extras/offcanvas/quick-actions.php") ?>
		
		<?= view("admin/layout/partials/_extras/offcanvas/quick-panel.php") ?> */ ?>
		<?= view("admin/layout/partials/_extras/offcanvas/quick-user.php") ?>
		<?= view("admin/layout/partials/_extras/scrolltop.php") ?>

		<script src="//instant.page/5.1.0" type="module" integrity="sha384-by67kQnR+pyfy8yWP4kPO12fHKRLHZPfEsiSXR8u2IKcTdxD805MGUXBzVPnkLHw"></script>
	</body>
	<!--end::Body-->
</html>