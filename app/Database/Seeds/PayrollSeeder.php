<?php namespace App\Database\Seeds;

class PayrollSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
	{
        $data = 
        [
            [
                'PayrunId_FK'               =>  '1',
                'PayrollCompanyId_FK'       =>  '1',
                'PayrollDate'               =>  '2020-10-01',
                'PayrollEmployeeId_FK'      =>  '1',
                'PayrollGrossSalary'        =>  '2500',
                'PayrollPensionEE'          =>  '170',
                'PayrollPensionER'          =>  '310',
                'PayrollStatus'             =>  'processed',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ],[
                'PayrunId_FK'               =>  '1',
                'PayrollCompanyId_FK'       =>  '1',
                'PayrollDate'               =>  '2020-11-01',
                'PayrollEmployeeId_FK'      =>  '1',
                'PayrollGrossSalary'        =>  '2000',
                'PayrollPensionEE'          =>  '150',
                'PayrollPensionER'          =>  '300',
                'PayrollStatus'             =>  'in-progress',
                'CreatedBy'                 =>  1,
                'ModifiedBy'                =>  1
            ]
        ];
                
        $this->db->table('plc_payroll')->insertBatch($data);
    }
}