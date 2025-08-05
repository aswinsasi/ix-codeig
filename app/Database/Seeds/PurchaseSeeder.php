<?php namespace App\Database\Seeds;

class PurchaseSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingId_FK'                 =>  '1',
                'PurchaseCompanyId_FK'       =>  '1',
                'PurchaseFile'            =>  '',
                'PurchaseStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'BookKeepingId_FK'                 =>  '1',
                'PurchaseCompanyId_FK'       =>  '1',
                'PurchaseFile'            =>  '',
                'PurchaseStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ]
        ];
                
        $this->db->table('plc_purchases')->insertBatch($data);
    }
}