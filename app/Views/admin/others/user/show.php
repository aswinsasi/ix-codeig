<?php
       
    $CompanyVatBasisAttribute = [
        'id'        => 'CompanyVatBasis',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $CompanyVatFrequencyAttribute = [
        'id'        => 'CompanyVatFrequency',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
    $CompanyVatRegistrationTypeAttribute = [
        'id'        => 'CompanyVatRegistrationType',
        'class'     => 'form-control select2drop clsSelectReadonly',
    ];
?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid">
        <div class="card card-custom " id="cardUser">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label"><?=lang('AdminUI.user.label.detail')?>                    
                </div>
                <div class="card-toolbar">
                </div>
            </div>
            <div class="card-body">
                <!--begin::Form-->
                <form class="form" id="frmuser" name="frmuser">
                    <fieldset>
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.user.forms.fname.label')?></label>
                                    <?=generateFormInput('UserFirstName', $user->UserFirstName??'', lang('AdminUI.user.forms.fname.placeholder'))?>
                                </div>
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.user.forms.lname.label')?></label>
                                    <?=generateFormInput('UserLastName', $user->UserFirstName??'', lang('AdminUI.user.forms.lname.placeholder'))?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <label><?=lang('AdminUI.user.forms.email.label')?></label>
                                    <div class="input-group">
                                        <?=generateFormInput('UserEmail', $user->UserEmail??'', lang('AdminUI.user.forms.email.placeholder'))?>
                                        <div class="input-group-append">
                                            <button id="btnResetPassword" class="btn btn-light-warning" type="button"><?=lang('AdminUI.user.button.resetPassword')?></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        
                                    </div>
                                </div>
                            </div>
                            
                           
                        </div>
                    </fieldset>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
        
       
    </div>
</div>
<script language="javascript">
    var _USERID_ =   '<?=$user->UserId?>'
</script>

<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script type="text/javascript">
     $('#btnResetPassword').click(function(){
        $(this).blur();
        toasterConfirm(function(data){
            if(data.isConfirmed){
                var endpoint = "admin/user/resetpassword";
                var method = "POST";
                var dataJson = {"UserId" : _USERID_};
                AjaxHandler(endpoint, method, 'json', dataJson, function(response){
                    toasterAlert('Success', 'Mail Sent Successfully!.');
                });  
            }
        });
    });
</script>