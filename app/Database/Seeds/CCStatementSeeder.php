<?php namespace App\Database\Seeds;

class CCStatementSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingId_FK'                     =>  '1',
                'CCStatementCompanyId_FK'       =>  '1',
                'CCStatementFile'            =>  '',
                'CCStatementStatus'             =>  'processed',
                'CreatedBy'                     =>  1,
                'ModifiedBy'                    =>  1
            ],[
                'BookKeepingId_FK'                     =>  '1',
                'CCStatementCompanyId_FK'       =>  '1',
                'CCStatementFile'            =>  '',
                'CCStatementStatus'             =>  'processed',
                'CreatedBy'                     =>  1,
                'ModifiedBy'                    =>  1
            ]
        ];
                
        $this->db->table('plc_cc_statements')->insertBatch($data);
    }
}