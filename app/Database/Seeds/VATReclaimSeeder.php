<?php namespace App\Database\Seeds;

class VatReclaimSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingId_FK'                     =>  '1',
                'VatReclaimCompanyId_FK'        =>  '1',
                'VatReclaimFile'             =>  '',
                'VatReclaimStatus'              =>  'processed',
                'CreatedBy'                     =>  1,
                'ModifiedBy'                    =>  1
            ],[
                'BookKeepingId_FK'                     =>  '1',
                'VatReclaimCompanyId_FK'        =>  '1',
                'VatReclaimFile'             =>  '',
                'VatReclaimStatus'              =>  'in-progress',
                'CreatedBy'                     =>  1,
                'ModifiedBy'                    =>  1
            ]
        ];
                
        $this->db->table('plc_vat_reclaims')->insertBatch($data);
    }
}