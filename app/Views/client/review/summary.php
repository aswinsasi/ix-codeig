<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">
        <!--begin::Card-->
          <div class="row align-items-end">
            <div class="col-12 headingReview">
                <h2><?=lang('UI.review.label.summary')?></span> </h2>               
                <p class="text-dark-50">In this section you can review all bookkeeping submitted via myFeneroPSC. To send a new bookkeeping submission use the “Create Submission” button..</p>
            </div>
             <div class="col-12 headingReviewMobile" style="display:none;">
                <h2><?=lang('UI.bookkeeping.label.summary1')?></span> </h2>               
            </div>    
        </div>
        <div class="card card-custom">
            <div class="card-header flex-wrap border-0 pt-4 pb-0">
                <div class="card-title">
<!--                     <h3 class="card-label"><?=lang('UI.bookkeeping.label.summary')?>
 -->                        <span class="d-block text-muted pt-2 font-size-sm"><?=lang('General.labels.total')?> : <span class="pl-1 clsLabelCount"></span></span>
                    </h3>
                </div>
            </div>
            <div class="card-body pt-0 pb-0" >
            <div class="gutter-b reviewSearch" ></div>
                <div class="mb-7">
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-xl-12">
                            <div class="row align-items-center">
                                <div class="col-md-3 my-2 my-md-0">
                                    <div class="input-icon">
                                        <input type="text" class="form-control" placeholder="<?=lang('General.labels.search')?>" id="kt_datatable_search" />
                                        <span>
                                            <i class="flaticon2-search-1 text-muted"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--begin: Datatable-->
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>
                <!--end: Datatable-->
                <div class="gutter-b"></div>
            </div>
        </div>
        <!--end::Card-->   
        <div class="gutter-b"></div> 
         
    </div>
    <!--end::Container-->
</div>
<!--begin::Page Scripts(used by this page)-->
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/review.js')?>"></script>

<!--end::Page Scripts-->