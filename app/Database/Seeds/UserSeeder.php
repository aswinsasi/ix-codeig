<?php namespace App\Database\Seeds;

class UserSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'UserFirstName'     =>  'Nijil',
                'UserLastName'      =>  'Nandanam',
                'UserEmail'         =>  'nijil@eolastech.com',
                'UserPassword'      =>  '$2y$12$D1WtcEnEyaSbmbsZJyGsVOTmVfVKw0/8Qyup4AuYf50a6eXTImIN2',
                'UserCompanyId_FK'      =>  1,
                'CreatedBy'         =>  1,
                'ModifiedBy'        =>  1
            ],[
                'UserFirstName'     =>  'Pratheesh',
                'UserLastName'      =>  'Kumar',
                'UserEmail'         =>  'pratheesh@eolastech.com',
                'UserPassword'      =>  '$2y$12$D1WtcEnEyaSbmbsZJyGsVOTmVfVKw0/8Qyup4AuYf50a6eXTImIN2',
                'UserCompanyId_FK'      =>  1,
                'CreatedBy'         =>  1,
                'ModifiedBy'        =>  1
            ],[
                'UserFirstName'     =>  'Philip',
                'UserLastName'      =>  'Lyons',
                'UserEmail'         =>  'philiplyons81@gmail.com',
                'UserPassword'      =>  '$2y$12$D1WtcEnEyaSbmbsZJyGsVOTmVfVKw0/8Qyup4AuYf50a6eXTImIN2',
                'UserCompanyId_FK'      =>  1,
                'CreatedBy'         =>  1,
                'ModifiedBy'        =>  1
            ],[
                'UserFirstName'     =>  'Richard',
                'UserLastName'      =>  'Barry',
                'UserEmail'         =>  'richard.fenero@gmail.com',
                'UserPassword'      =>  '$2y$12$D1WtcEnEyaSbmbsZJyGsVOTmVfVKw0/8Qyup4AuYf50a6eXTImIN2',
                'UserCompanyId_FK'      =>  1,
                'CreatedBy'         =>  1,
                'ModifiedBy'        =>  1
            ]
        ];
                
        $this->db->table('plc_users')->insertBatch($data);
    }
}