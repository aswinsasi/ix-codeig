<?php namespace App\Database\Seeds;

class AccountSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'AccountCompanyId_FK'       =>  '1',
                'AccountPeriodMonth'        =>  '5',
                'AccountPeriodYear'         =>  '2018',
                'AccountPreparedDate'       =>  '2018-07-15 11:30:00',
                'AccountApprovedDate'       =>  '2018-07-20 13:30:00',
                'AccountFiledDate'          =>  '2018-07-24 10:30:00',
                'AccountStatus'             =>  'filed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'AccountCompanyId_FK'       =>  '1',
                'AccountPeriodMonth'        =>  '5',
                'AccountPeriodYear'         =>  '2019',
                'AccountPreparedDate'       =>  '2019-07-15 11:30:00',
                'AccountApprovedDate'       =>  '2019-07-17 11:30:00',
                'AccountFiledDate'          =>  '2019-07-15 11:30:00',
                'AccountStatus'             =>  'filed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'AccountCompanyId_FK'       =>  '1',
                'AccountPeriodMonth'        =>  '5',
                'AccountPeriodYear'         =>  '2020',
                'AccountPreparedDate'       =>  '2019-07-15 11:30:00',
                'AccountApprovedDate'       =>  null,
                'AccountFiledDate'          =>  null,
                'AccountStatus'             =>  'pending',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ]
        ];
                
        $this->db->table('plc_accounts')->insertBatch($data);
    }
}