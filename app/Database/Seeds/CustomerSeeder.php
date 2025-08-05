<?php namespace App\Database\Seeds;

class CustomerSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'CustomerFirstName'     =>  'Bruce',
                'CustomerLastName'      =>  'Willis',
                'CustomerEmail'         =>  'bruce@hollywood.com',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ],[
                'CustomerFirstName'     =>  'Janet',
                'CustomerLastName'      =>  'Jackson',
                'CustomerEmail'         =>  'janet@hollywood.com',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ],[
                'CustomerFirstName'     =>  'Tom',
                'CustomerLastName'      =>  'Cruise',
                'CustomerEmail'         =>  'tommy@hollywood.com',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ],[
                'CustomerFirstName'     =>  'Pierce',
                'CustomerLastName'      =>  'Brosnan',
                'CustomerEmail'         =>  'pierce@hollywood.com',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ],[
                'CustomerFirstName'     =>  'Phil',
                'CustomerLastName'      =>  'Harrison',
                'CustomerEmail'         =>  'phil@ford.com',
                'CreatedBy'             =>  1,
                'ModifiedBy'            =>  1
            ]
        ];
                
        $this->db->table('plc_customers')->insertBatch($data);
    }
}