<?php namespace App\Models;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Model;
use App\Models\BaseModel;
class AuditTrailModel extends BaseModel
{
	 
	public function __construct()
	{
		  
        $className = substr(get_class($this), strrpos(get_class($this), '\\') + 1);

		$this->table='audittrial';
		$this->primaryKey='Id';
		$this->allowedFields= db_connect()->getFieldNames($this->table);
	}
		
	public function create($data=null,$returnType=0)
	{
		$result = $this->insertBatch($data);
		if( $result )	
		{
			$this->returnArray['status']	=	1;
		}
		
		switch($returnType)
		{
			case 0:
			break;
			case 1:
				$id=$this->insertID();
				$this->returnArray['data']	=	$this->fetch($id)->data;			
			break;
		}
		return (object)$this->returnArray;
	}

 }

	