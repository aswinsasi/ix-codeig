<?php namespace App\Database\Seeds;

class CompanySeeder extends \CodeIgniter\Database\Seeder
{
	public function run()
	{
		$data = 
		[
			[
				'CrmCompanyId'  				=>  '1',
				'CrmOpportunityId' 				=> 	'1',
				'PlcSeniorManagerId_FK'			=>	'1',
				'PlcJuniorManagerId_FK'			=>	'2',
				'CreatedBy' 					=>  '1',
				'ModifiedBy'  					=>  '1'
			],[
				'CrmCompanyId'  				=>  '2',
				'CrmOpportunityId' 				=> 	'2',
				'PlcSeniorManagerId_FK'			=>	'1',
				'PlcJuniorManagerId_FK'			=>	'2',
				'CreatedBy' 					=>  '1',
				'ModifiedBy'  					=>  '1'
			],[
				'CrmCompanyId'  				=>  '3',
				'CrmOpportunityId' 				=> 	'3',
				'PlcSeniorManagerId_FK'			=>	'1',
				'PlcJuniorManagerId_FK'			=>	'2',
				'CreatedBy' 					=>  '1',
				'ModifiedBy'  					=>  '1'
			],
		];

		// Using Query Builder
		$this->db->table('plc_companies')->insertBatch($data);
	}
}