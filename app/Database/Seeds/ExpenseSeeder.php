<?php namespace App\Database\Seeds;

class ExpenseSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingId_FK'                 =>  '1',
                'ExpenseCompanyId_FK'       =>  '1',
                'ExpenseFile'            =>  '',
                'ExpenseStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'BookKeepingId_FK'                 =>  '1',
                'ExpenseCompanyId_FK'       =>  '1',
                'ExpenseFile'            =>  '',
                'ExpenseStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ]
        ];
                
        $this->db->table('plc_expenses')->insertBatch($data);
    }
}