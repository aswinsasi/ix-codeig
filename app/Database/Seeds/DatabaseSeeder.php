<?php namespace App\Database\Seeds;

class DatabaseSeeder extends \CodeIgniter\Database\Seeder
{
	public function run()
	{
		if(getenv('CI_ENVIRONMENT')=='development'){
				//$this->call('UserSeeder');				
		}
		$this->call('UserSeeder');
		$this->call('CompanySeeder');
		$this->call('CustomerSeeder');
		$this->call('EmployeeSeeder');
		$this->call('PayrunSeeder');
		$this->call('PayrollSeeder');
		$this->call('BookKeepingSeeder');
		$this->call('InvoiceSeeder');
		$this->call('PurchaseSeeder');
		$this->call('ExpenseSeeder');
		$this->call('BankStatementSeeder');
		$this->call('CCStatementSeeder');
		$this->call('VATReclaimSeeder');	
		$this->call('AccountSeeder');
	}
}