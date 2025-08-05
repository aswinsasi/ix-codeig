<?php 
$YearAttribute= [
        'id'        => 'Year',
        'class'     => 'form-control select2drop clsSelectReadonly',
];

$UmbrellaNoWorkCommenced            = 0;
$UmbrellaChecklistOutstanding       = 0;
$UmbrellaChecklistreceived          = 0;
$UmbrellaPreptaskscompleted         = 0;
$UmbrellaAwaitingReview             = 0;
$UmbrellaReviewActionPoints         = 0;
$UmbrellaAwaitingClientApproval     = 0;
$UmbrellaApprovedbyClient           = 0;
$UmbrellaClientQueries              = 0;
$UmbrellaFiledwithRevenue           = 0;
$UmbrellaPostFilingTasksComplete    = 0;   
$UmbrellaCount                      = 0;   
                      
if($UmbrellaStatusCount && is_array($UmbrellaStatusCount)){
    //print_r($UmbrellaStatusCount);
    foreach ($UmbrellaStatusCount as $key => $value) {
        if($value->ReturnStatus == 'No Work Commenced'){
            $UmbrellaNoWorkCommenced = $value->cnt;
        }else if($value->ReturnStatus == 'Checklist Outstanding'){
            $UmbrellaChecklistOutstanding = $value->cnt;
        }else if($value->ReturnStatus == 'Checklist Received'){
            $UmbrellaChecklistreceived = $value->cnt;
        }else if($value->ReturnStatus == 'Prep Tasks Completed'){
            $UmbrellaPreptaskscompleted = $value->cnt;
        }else if($value->ReturnStatus == 'Ready for Review'){
            $UmbrellaAwaitingReview = $value->cnt;
        }else if($value->ReturnStatus == 'Review action points'){
            $UmbrellaReviewActionPoints = $value->cnt;
        }else if($value->ReturnStatus == 'Sent to Client'){
            $UmbrellaAwaitingClientApproval = $value->cnt;
        }else if($value->ReturnStatus == 'Approved by Client'){
            $UmbrellaApprovedbyClient = $value->cnt;
        }else if($value->ReturnStatus == 'Client Queries'){
            $UmbrellaClientQueries = $value->cnt;
        }else if($value->ReturnStatus == 'Filed with Revenue'){
            $UmbrellaFiledwithRevenue = $value->cnt;
        }else if($value->ReturnStatus == 'Post Filing Task Completed'){
            $UmbrellaPostFilingTasksComplete = $value->cnt;
        }
        $UmbrellaCount += $value->cnt;
    }
}

$PSCNoWorkCommenced            = 0;
$PSCChecklistOutstanding       = 0;
$PSCChecklistreceived          = 0;
$PSCPreptaskscompleted         = 0;
$PSCAwaitingReview             = 0;
$PSCReviewActionPoints         = 0;
$PSCAwaitingClientApproval     = 0;
$PSCApprovedbyClient           = 0;
$PSCClientQueries              = 0;
$PSCFiledwithRevenue           = 0;
$PSCPostFilingTasksComplete    = 0;   
$PSCCount                      = 0;   
                      
if($PscStatusCount && is_array($PscStatusCount)){
    //print_r($UmbrellaStatusCount);
    foreach ($PscStatusCount as $key1 => $value) {
        if($value->ReturnStatus == 'No Work Commenced'){
            $PSCNoWorkCommenced = $value->cnt;
        }else if($value->ReturnStatus == 'Checklist Outstanding'){
            $PSCChecklistOutstanding = $value->cnt;
        }else if($value->ReturnStatus == 'Checklist Received'){
            $PSCChecklistreceived = $value->cnt;
        }else if($value->ReturnStatus == 'Prep Tasks Completed'){
            $PSCPreptaskscompleted = $value->cnt;
        }else if($value->ReturnStatus == 'Ready for Review'){
            $PSCAwaitingReview = $value->cnt;
        }else if($value->ReturnStatus == 'Review Action Points'){
            $PSCReviewActionPoints = $value->cnt;
        }else if($value->ReturnStatus == 'Sent to Client'){
            $PSCAwaitingClientApproval = $value->cnt;
        }else if($value->ReturnStatus == 'Approved by Client'){
            $PSCApprovedbyClient = $value->cnt;
        }else if($value->ReturnStatus == 'Client Queries'){
            $PSCClientQueries = $value->cnt;
        }else if($value->ReturnStatus == 'Filed with Revenue'){
            $PSCFiledwithRevenue = $value->cnt;
        }else if($value->ReturnStatus == 'Post Filing Task Completed'){
            $PSCPostFilingTasksComplete = $value->cnt;
        }
        $PSCCount                      += $value->cnt;
    }
}


$PracticeNoWorkCommenced            = 0;
$PracticeChecklistOutstanding       = 0;
$PracticeChecklistReceived          = 0;
$PracticePreptaskscompleted         = 0;
$PracticeAwaitingReview             = 0;
$PracticeReviewActionPoints         = 0;
$PracticeAwaitingClientApproval     = 0;
$PracticeApprovedbyClient           = 0;
$PracticeClientQueries              = 0;
$PracticeFiledwithRevenue           = 0;
$PracticePostFilingTasksComplete    = 0;   
$PracticeCount                      = 0;   
                      
if($PracticeStatusCount && is_array($PracticeStatusCount)){
    //print_r($UmbrellaStatusCount);
    foreach ($PracticeStatusCount as $key2 => $value) {
        if($value->ReturnStatus == 'No Work Commenced'){
            $PracticeNoWorkCommenced = $value->cnt;
        }else if($value->ReturnStatus == 'Checklist Outstanding'){
            $PracticeChecklistOutstanding = $value->cnt;
        }else if($value->ReturnStatus == 'Checklist Received'){
            $PracticeChecklistReceived = $value->cnt;
        }else if($value->ReturnStatus == 'Prep Tasks Completed'){
            $PracticePreptaskscompleted = $value->cnt;
        }else if($value->ReturnStatus == 'Ready for Review'){
            $PracticeAwaitingReview = $value->cnt;
        }else if($value->ReturnStatus == 'Review Action Points'){
            $PracticeReviewActionPoints = $value->cnt;
        }else if($value->ReturnStatus == 'Sent to Client'){
            $PracticeAwaitingClientApproval = $value->cnt;
        }else if($value->ReturnStatus == 'Approved by Client'){
            $PracticeApprovedbyClient = $value->cnt;
        }else if($value->ReturnStatus == 'Client Queries'){
            $PracticeClientQueries = $value->cnt;
        }else if($value->ReturnStatus == 'Filed with Revenue'){
            $PracticeFiledwithRevenue = $value->cnt;
        }else if($value->ReturnStatus == 'Post Filing Task Completed'){
            $PracticePostFilingTasksComplete = $value->cnt;
        }
         $PracticeCount                      += $value->cnt;
    }
}

$tatalCount                     = ($UmbrellaCount+$PSCCount+$PracticeCount);
$NoWorkCommenced                = $UmbrellaNoWorkCommenced+$PSCNoWorkCommenced+$PracticeNoWorkCommenced;
$ChecklistOutstanding           = $UmbrellaChecklistOutstanding+$PSCChecklistOutstanding+$PracticeChecklistOutstanding;
$ChecklistReceived              = $UmbrellaChecklistreceived+$PSCChecklistreceived+$PracticeChecklistReceived;
$Preptaskcompleted              = $UmbrellaPreptaskscompleted+$PSCPreptaskscompleted+$PracticePreptaskscompleted;
$AwaitingReview                 = $UmbrellaAwaitingReview+$PSCAwaitingReview+$PracticeAwaitingReview;
$ReviewActionPoints             = $UmbrellaReviewActionPoints+$PSCReviewActionPoints+$PracticeReviewActionPoints;
$AwaitingClientApproval         = $UmbrellaAwaitingClientApproval+$PSCAwaitingClientApproval+$PracticeAwaitingClientApproval;
$ApprovedbyClient               = $UmbrellaApprovedbyClient+$PSCApprovedbyClient+$PracticeApprovedbyClient;
$ClientQueries                  = $UmbrellaClientQueries+$PSCClientQueries+$PracticeClientQueries;
$FiledwithRevenue               = $UmbrellaFiledwithRevenue+$PSCFiledwithRevenue+$PracticeFiledwithRevenue;
$PostFilingTasksComplete        = $UmbrellaPostFilingTasksComplete+$PSCPostFilingTasksComplete+$PracticePostFilingTasksComplete;

    $currentYear            =   date('Y');
    $Year[$currentYear-1]   =   $currentYear-1;
    $Year[$currentYear-2]   =   $currentYear-2;
    $Year[$currentYear-3]   =   $currentYear-3;
$attributes                 = array('id' => 'DashboardForm', 'name' => 'DashboardForm');
echo form_open('', $attributes);

?>


<style type="text/css">
    .no-gutters{
        padding-left: 0px !important;
        padding-right: 0px !important;
    }
    h3{
        font-weight: 500 !important;
    }
    .year{
        padding-left: 30px;
    }
</style>
<div class="col-md-2">
    <div class="d-flex align-items-center year" >
        <?=form_dropdown('Year',$Year,$CYear,$YearAttribute); ?>
    </div>
</div>
<?php echo form_close();?>

<div class="d-flex flex-column-fluid flex-row-fluid">
    <!--begin::Container-->
    <div class="container-fluid scroll" data-scroll="true" data-wheel-propagation="true">        
        <div class="card-body">
            <div class="row statusTable">
                <div class="col-12">
                    <div class="row">
                    <div class="col-md-3 no-gutters">
                        <div class="pricing2 hover-effect pricingheight">
                            <div class="pricing-head2">
                                <h3>STATUS </h3>
                            </div>
                            <table class="table table-striped table-bordered table-hover no-footer">
                                <tbody>
                                    <tr height="42px">
                                        <td></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>No Work Commenced</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Checklists Outstanding</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Checklist Received</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Prep tasks completed</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Ready for review</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Review Action Points</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Sent to client</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Approved by client</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Client Queries</b></td>
                                    </tr>
                                     <tr height="42px">
                                        <td><b>Filed with Revenue</b></td>
                                    </tr>
                                    <tr height="42px">
                                        <td><b>Post Filing Tasks Complete</b></td>
                                    </tr>
                            </tbody></table>
                        </div>
                    </div>
                    <div class="col-md-2 no-gutters">
                        <div class="pricing2 hover-effect pricingheight">
                            <div class="pricing-head2">
                                <h3>UMBRELLA </h3>
                            </div>
                            <table class="table table-striped table-bordered table-hover no-footer">
                                <tbody>
                                <tr height="42px">
                                        <td><b>Number</b></td>
                                        <td><b>%</b></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaNoWorkCommenced?></td>
                                    <td><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaNoWorkCommenced/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaChecklistOutstanding?></td>
                                    <td><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaChecklistOutstanding/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaChecklistreceived?></td>
                                    <td><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaChecklistreceived/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaPreptaskscompleted?></td>
                                    <td><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaPreptaskscompleted/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaAwaitingReview?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaAwaitingReview/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaReviewActionPoints?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaReviewActionPoints/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaAwaitingClientApproval?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaAwaitingClientApproval/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaApprovedbyClient?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaApprovedbyClient/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaClientQueries?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaClientQueries/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaFiledwithRevenue?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaFiledwithRevenue/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$UmbrellaPostFilingTasksComplete?></td>
                                    <td ><?php echo ($UmbrellaCount>0)?number_format(($UmbrellaPostFilingTasksComplete/$UmbrellaCount)*100,2):0; ?></td>
                                </tr>
                            </tbody></table>
                        </div>
                    </div>
                    <div class="col-md-2 no-gutters">
                        <div class="pricing2 hover-effect pricingheight">
                            <div class="pricing-head2">
                                <h3>PSC </h3>
                            </div>
                            <table class="table table-striped table-bordered table-hover no-footer">
                                <tbody>
                                    <tr height="42px">
                                        <td><b>Number</b></td>
                                        <td><b>%</b></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCNoWorkCommenced?></td>
                                    <td><?php echo ($PSCCount>0)?number_format(($PSCNoWorkCommenced/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCChecklistOutstanding?></td>
                                    <td><?php echo ($PSCCount>0)?number_format(($PSCChecklistOutstanding/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCChecklistreceived?></td>
                                    <td><?php echo ($PSCCount>0)?number_format(($PSCChecklistreceived/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCPreptaskscompleted?></td>
                                    <td><?php echo ($PSCCount>0)?number_format(($PSCPreptaskscompleted/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCAwaitingReview?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCAwaitingReview/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCReviewActionPoints?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCReviewActionPoints/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCAwaitingClientApproval?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCAwaitingClientApproval/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCApprovedbyClient?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCApprovedbyClient/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCClientQueries?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCClientQueries/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCFiledwithRevenue?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCFiledwithRevenue/$PSCCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PSCPostFilingTasksComplete?></td>
                                    <td ><?php echo ($PSCCount>0)?number_format(($PSCPostFilingTasksComplete/$PSCCount)*100,2):0; ?></td>
                                </tr>
                            </tbody></table>
                        </div>
                    </div>
                    <div class="col-md-2 no-gutters">
                        <div class="pricing2 hover-effect pricingheight">
                            <div class="pricing-head2">
                                <h3>PRACTICE </h3>
                            </div>
                            <table class="table table-striped table-bordered table-hover no-footer">
                                <tbody>
                                    <tr height="42px">
                                        <td><b>Number</b></td>
                                        <td><b>%</b></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeNoWorkCommenced?></td>
                                    <td><?php echo ($PracticeCount>0)?number_format(($PracticeNoWorkCommenced/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeChecklistOutstanding?></td>
                                    <td><?php echo ($PracticeCount>0)?number_format(($PracticeChecklistOutstanding/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeChecklistReceived?></td>
                                    <td><?php echo ($PracticeCount>0)?number_format(($PracticeChecklistReceived/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticePreptaskscompleted?></td>
                                    <td><?php echo ($PracticeCount>0)?number_format(($PracticePreptaskscompleted/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeAwaitingReview?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticeAwaitingReview/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeReviewActionPoints?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticeReviewActionPoints/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeAwaitingClientApproval?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticeAwaitingClientApproval/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeApprovedbyClient?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticeApprovedbyClient/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeClientQueries?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticeClientQueries/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticeFiledwithRevenue?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticeFiledwithRevenue/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PracticePostFilingTasksComplete?></td>
                                    <td ><?php echo ($PracticeCount>0)?number_format(($PracticePostFilingTasksComplete/$PracticeCount)*100,2):0; ?></td>
                                </tr>
                            </tbody></table>
                        </div>
                    </div>
                    <div class="col-md-2 no-gutters">
                        <div class="pricing2 hover-effect pricingheight">
                            <div class="pricing-head2">
                                <h3>ALL </h3>
                            </div>
                            <table class="table table-striped table-bordered table-hover no-footer">
                                <tbody>
                                <tr height="42px">
                                        <td><b>Number</b></td>
                                        <td><b>%</b></td>
                                <tr height="42px">
                                    <td><?=$NoWorkCommenced?></td>
                                    <td><?php echo ($tatalCount>0)?number_format(($NoWorkCommenced/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$ChecklistOutstanding?></td>
                                    <td><?php echo ($tatalCount>0)?number_format(($ChecklistOutstanding/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$ChecklistReceived?></td>
                                    <td><?php echo ($tatalCount>0)?number_format(($ChecklistReceived/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$Preptaskcompleted?></td>
                                    <td><?php echo ($tatalCount>0)?number_format(($Preptaskcompleted/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$AwaitingReview?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($AwaitingReview/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$ReviewActionPoints?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($ReviewActionPoints/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$AwaitingClientApproval?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($AwaitingClientApproval/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$ApprovedbyClient?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($ApprovedbyClient/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$ClientQueries?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($ClientQueries/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$FiledwithRevenue?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($FiledwithRevenue/$tatalCount)*100,2):0; ?></td>
                                </tr>
                                <tr height="42px">
                                    <td><?=$PostFilingTasksComplete?></td>
                                    <td ><?php echo ($tatalCount>0)?number_format(($PostFilingTasksComplete/$tatalCount)*100,2):0; ?></td>
                                </tr>
                            </tbody></table>
                        </div>
                    </div>
                    </div>
                </div>
                    
            </div>
        </div>
    </div>    
    <!--end::Container-->
</div>
<script type="text/javascript">
    var RETURN_YEAR             =   '<?=session()->get('ReturnYear')?>';
</script>
<script src="<?=base_url('custom/js/pages/admin/dashboard.js')?>"></script>
<script src="<?=base_url('assets/js/pages/crud/forms/widgets/select2.js')?>"></script>
<script src="<?=base_url('custom/js/jquery.validate.min.js') ?>"></script>
<script src="<?=base_url('custom/js/pages/admin/review.js')?>"></script>
