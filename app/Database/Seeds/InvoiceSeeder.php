<?php namespace App\Database\Seeds;

class InvoiceSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'BookKeepingId_FK'                 =>  '1',
                'InvoiceCompanyId_FK'       =>  '1',
                'InvoiceFile'            =>  '',
                'InvoiceStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'BookKeepingId_FK'                 =>  '1',
                'InvoiceCompanyId_FK'       =>  '1',
                'InvoiceFile'            =>  '',
                'InvoiceStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ]
        ];
                
        $this->db->table('plc_invoices')->insertBatch($data);
    }
}