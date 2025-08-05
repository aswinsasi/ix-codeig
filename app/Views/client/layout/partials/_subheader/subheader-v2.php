<?php
	$page			=	'Pages.pg'.ucfirst($controllerName);
	$heading		=	lang($page.'.'.$actionName.'.subHeader');
	$breadcrumbs 	=	lang($page.'.'.$actionName.'.breadCrumbs'); 
?>
<div class="subheader py-2 py-lg-6 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-1">
            <!--begin::Page Heading-->
            <div class="d-flex align-items-baseline flex-wrap mr-5">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold my-1 mr-5"><?=$heading?></h5>
                <!--end::Page Title-->
                <!--begin::Breadcrumb-->
				<?php if(is_array($breadcrumbs)): ?>
                <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
					<?php foreach ($breadcrumbs as $crumbs=>$links): ?> 
                    <li class="breadcrumb-item">
                        <a href="<?=$links?:'javascript:;'?>" class="text-muted"><?=$crumbs?></a>
                    </li>
					<?php endforeach; ?>
                </ul>
				<?php endif; ?>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Page Heading-->
        </div>
        <!--end::Info-->
        <!--begin::Toolbar-->
		<div class="d-flex align-items-center">
            <!--begin::Actions-->
			<!--begin::Actions-->
            <a href="#" class="btn btn-light btn-hover-primary btn-circle btn-sm btn-icon mr-2">
                <i class="flaticon2-writing"></i>
            </a>
            <a href="#" class="btn btn-light btn-hover-primary btn-circle btn-sm btn-icon mr-2">
                <i class="flaticon2-send"></i>
            </a>
            <a href="#" class="btn btn-light btn-hover-primary btn-circle btn-sm btn-icon mr-2">
                <i class="fa fa-phone"></i>
            </a>
           
            <!--end::Actions-->          
            <!--end::Actions-->
        </div>
        <!--end::Toolbar-->
    </div>
</div>