<?php namespace App\Database\Seeds;

class PayrunSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'PayrunCompanyId_FK'    =>  '1',
                'PayrunYear'            =>  '2020',
                'PayrunMonth'           =>  '10',
                'PayrunStatus'          =>  'processed',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ],[
                'PayrunCompanyId_FK'    =>  '1',
                'PayrunYear'            =>  '2020',
                'PayrunMonth'           =>  '11',
                'PayrunStatus'          =>  'pending',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ]
        ];
                
        $this->db->table('plc_payruns')->insertBatch($data);
    }
}