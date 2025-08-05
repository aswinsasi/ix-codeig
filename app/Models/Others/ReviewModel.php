<?php namespace App\Models;
use CodeIgniter\Model;
use \Mpdf\Mpdf;
 
class ReviewModel extends BaseModel
{
	public function __construct()
	{
		$this->table			=	'plc_company_reviews';
		
		$col_prefix				= 	'Review';
		$this->primaryKey		=	$col_prefix.'Id';
		$this->companyKey		=	$col_prefix.'CompanyId_FK';
		$this->allowedFields	= 	db_connect()->getFieldNames($this->table);
		
	}
	public function create($data,$returnType=0){
		$where                  			=   array('ReviewCompanyId_FK' => $data['ReviewCompanyId_FK'],'ReviewPeriod' => $data['ReviewPeriod'],'RecordStatus' => 1);
        $reviewData  						=   parent::customFetch('plc_company_reviews','',$where)->getResult();

        if(count($reviewData) == 0){
        	$review 						=	parent::create($data,$returnType=0);

        	if($review->status == 1){
			 	$data['ReviewId']			=	$review->data->insertID;
			 	$reviewDetail				=	(new \App\Models\ReviewDetailModel())->create($data,$returnType=0);

			}
		}

        else{
        	if($data['ReviewQualityStatus'] == 1){
        		$updateData					=	array('ReviewQualityStatus' =>1);
        		$update						=	parent::updateData($reviewData[0]->ReviewId,$updateData);
        	}
			$data['ReviewId']				=	$reviewData[0]->ReviewId;
			$reviewDetail					=	(new \App\Models\ReviewDetailModel())->create($data);
        }  
        $where                  			=   array('ReviewCompanyId_FK' => $data['ReviewCompanyId_FK'],'ReviewPeriod' => $data['ReviewPeriod'],'RecordStatus' => 1);
        $reviewData  						=   parent::customFetch('plc_company_reviews','ReviewQualityStatus,ReviewCustomerStatus',$where)->getResult();
        $reviewData[0]->status				=	1;
        $reviewData[0]->data				=	$data;
        return $reviewData;
	}

	public function issueReviewLetterPdf($data){

        $mpdf 			=	new \Mpdf\Mpdf();
        $mpdf->simpleTables = true;
        $where			=	array('CompanyId' => $data['ReviewCompanyId_FK'],'EmployeeIsDirector' => 1,
    								'crm_companies.RecordStatus' =>1,'plc_employees.RecordStatus' =>1);
        $join			=	[[
                                    'table'     => 'plc_employees',
                                    'condition' => 'plc_employees.EmployeeCompanyId_FK = crm_companies.CompanyId ',
                                    'jointype'  => 'left'
                            ]];
        $companyData	=	parent::customFetch('crm_companies','CompanyName,CompanyId,CONCAT(EmployeeFirstName," ",EmployeeLastName) as directorName',$where,$join,'EmployeeIsDirector ASC')->getResult();
		$data['data']			=	$data;
		$data['companyData']	=	$companyData;
		$content		= view('admin/review/pdfview',$data);
        $mpdf->WriteHTML($content);
        $fileName	=	$data['ReviewYear'].'_'.$data['ReviewPeriod'].'monthReview.pdf';
        // return redirect()->to($mpdf->Output('abc.pdf','I'));
        $mpdf->Output('uploads/'.$fileName,'F');
        return $this->UploadFile($fileName,$companyData,$data);
    }
    public function UploadFile($fileName,$companyData,$data){
        
        $s3=new \App\Libraries\S3();
            try 
            { 
            	$fullFileName	=	'review/'.$companyData[0]->CompanyId.'/'.$fileName;
                $upload			=	$s3->uploadFile($fullFileName,'uploads/'.$fileName);    
                $statusCode		=	(int)$upload['@metadata']['statusCode'];
                $data['ReviewLetterPath']	=	 $fullFileName;    

            }
            catch (\Exception $e) {
                $error[]		= 	$e->getMessage();
        	}
        	if($upload && $statusCode == 200){
        		$updateData                     =      array('ReviewLetterPath' => $data['ReviewLetterPath'],'ReviewCustomerStatus' => 1);
            	return parent::updateData($data['ReviewId'],$updateData,1);
        	}
        	
        	
    }
 }

	