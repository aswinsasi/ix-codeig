<?php namespace App\Database\Seeds;

class BookKeepingSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingCompanyId_FK'          =>  '1',
                'BookKeepingMonth'                 =>  '9',
                'BookKeepingYear'                  =>  '2020',
                'BookKeepingProcessedDate'         =>  '2020-10-1',
                'BookKeepingProcessedById_FK'      =>  '1',
                'BookKeepingStatus'                =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'BookKeepingCompanyId_FK'          =>  '1',
                'BookKeepingMonth'                 =>  '10',
                'BookKeepingYear'                  =>  '2020',
                'BookKeepingProcessedDate'         =>  '2020-11-1',
                'BookKeepingProcessedById_FK'      =>  '1',
                'BookKeepingStatus'                =>  'draft',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ]
        ];
                
        $this->db->table('plc_book_keeping')->insertBatch($data);
    }
}