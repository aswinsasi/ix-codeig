<?php namespace App\Database\Seeds;

class BankStatementSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingId_FK'                         =>  '1',
                'BankStatementCompanyId_FK'         =>  '1',
                'BankStatementFile'              =>  '',
                'BankStatementStatus'               =>  'processed',
                'CreatedBy'                         =>  1,
                'ModifiedBy'                        =>  1
            ],[
                'BookKeepingId_FK'                         =>  '1',
                'BankStatementCompanyId_FK'         =>  '1',
                'BankStatementFile'              =>  '',
                'BankStatementStatus'               =>  'pending',
                'CreatedBy'                         =>  1,
                'ModifiedBy'                        =>  1
            ]
        ];
                
        $this->db->table('plc_bank_statements')->insertBatch($data);
    }
}