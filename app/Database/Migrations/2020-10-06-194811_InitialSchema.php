<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialSchema extends Migration
{
	public $attributes = ['ENGINE' => 'InnoDB'];
	
	public function up()
	{
		/*-- Start plc_users --*/
		$this->forge->addField([
			'UserId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			 'UserFirstName'            	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '255'
			],
			'UserLastName'              	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '200',
					'null'                  =>      true
			],      
			'UserEmail'                 	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '255',
					'null'                  =>      false
			],
			'UserPassword'                 	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '255',
					'null'                  =>      true
			],
			'UserCompanyId_FK'                  =>      [
					'type'                  =>      'INT',
					'constraint'            =>      11,
					'null'                  =>      false
			],
			'UserImage'                 	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '255',
					'null'                  =>      true
			], 
			'Active'                        =>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      1,
					'default'               =>      1
			], 
			'FailedAttempts'                  =>      [
					'type'                  =>      'INT',
					'constraint'            =>      2,
					'null'                  =>      true
			],     
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('UserId', true);
		$this->forge->createTable('plc_users',true, $this->attributes);
		/*End plc_users*/

		/*Start Companies*/
		$this->forge->addField([
			'CompanyId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'CrmCompanyId'                  =>      [
				'type'                  	=>      'INT',
				'constraint'            	=>      '11',
				'unsigned'              	=>      true,
			],
			'CrmOpportunityId'             	=>      [
				'type'                  	=>      'INT',
				'constraint'            	=>      '11',
				'unsigned'              	=>      true,
			],
			'PlcSeniorManagerId_FK'   =>      [
				'type'                  	=>      'INT',
				'constraint'            	=>      '11',
				'null'              		=>      true,
			],
			'PlcJuniorManagerId_FK'   =>      [
				'type'                  	=>      'INT',
				'constraint'            	=>      '11',
				'null'              		=>      true,
			],
			'Active'                        =>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      1,
					'default'               =>      1
			],      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('CompanyId', true);
		$this->forge->createTable('plc_companies',true, $this->attributes);
		/*End Company*/

		/* plc_employees */
		$this->forge->addField([
			'EmployeeId'              		=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'EmployeeTitle'           		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      20,
					'null'                  =>      true
			],
			'EmployeeFirstName'       		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100',
					'null'                  =>      true
			],
			'EmployeeLastName'        		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100',
					'null'                  =>      true
			],      
			'EmployeeCompanyId_FK'           =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'null'                  =>      true
			],
			'EmployeePPS'             		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'           	=>      '100',
					'null'                  =>      true
			],
			'EmployeeNationality'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'           	=>      '100',
					'null'                  =>      true
			],
			'EmployeeEmail'           		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50',
					'null'                  =>      true
			],
			'EmployeeEmail2'          		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50',
					'null'                  =>      true
			],
			'EmployeePhone'           		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '20',
					'null'                  =>      true
			],
			'EmployeeMobilePhone'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '20',
					'null'                  =>      true
			],
			'EmployeeAddress1'               =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100',
					'null'                  =>      true
			],
			'EmployeeAddress2'               =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100',
					'null'                  =>      true
			],      
			'EmployeeCountryId_FK'           =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'null'                  =>      true
			],
			'EmployeeCountryName'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50',
					'null'                  =>      true
			],
			'EmployeeCountyId_FK'            =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'null'                  =>      true
			],
			'EmployeeCountyName'             =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50',
					'null'                  =>      true
			],      
			'EmployeeCityId_FK'              =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'null'                  =>      true
			],      
			'EmployeeCityName'               =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50',
					'null'                  =>      true
			],
			'EmployeePostCode'               =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '20',
					'null'                  =>      true
			],
			'EmployeeDOB'                    =>      [
					'type'                  =>      'DATE',
					'null'                  =>      true
			],      
			'EmployeeGender'                 =>      [
					'type'                  =>      'ENUM',
					'constraint'            =>      ['MALE', 'FEMALE', 'OTHER'],
					'null'                  =>      true
			],      
			'EmployeeIsEmployee'       		=>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      '1',
					'unsigned'              =>      true,
					'null'                  =>      true,
					'default'				=>		'1',
			],      
			'EmployeeStartDate'       		=>      [
					'type'                  =>      'DATE',
					'null'                  =>      true,
			],      
			'EmployeeFinishDate'       		=>      [
					'type'                  =>      'DATE',
					'null'                  =>      true,
			],      
			'EmployeeIsDirector'       		=>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      '1',
					'unsigned'              =>      true,
					'null'                  =>      true,
					'default'				=>		'0',
			],      
			'EmployeeDirectorAppointedDate' =>      [
					'type'                  =>      'DATE',
					'null'              	=>      true,
			],      
			'EmployeeDirectorResignedDate'  =>      [
					'type'                  =>      'DATE',
					'null'              	=>      true,
			],      
			'EmployeeIsShareHolder'       	=>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      '1',
					'unsigned'              =>      true,
					'null'                  =>      true,
					'default'				=>		'0',
			],      
			'EmployeeShares'       			=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],      
			'EmployeeSharePercent'       	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],      
			'EmployeeSharesAllocatedDate'   =>      [
					'type'                  =>      'DATE',
					'null'                  =>      true,
			],      
			'EmployeeSharesRemovedDate'     =>      [
					'type'                  =>      'DATE',
					'null'                  =>      true,
			],
			'Active'                        =>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      1,
					'default'               =>      1
			],      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('EmployeeId', true);
		$this->forge->createTable('plc_employees',true, $this->attributes);
		/* End plc_contacts */
		
		
		/*Start Customers*/
		$this->forge->addField([
			'CustomerId'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			 'CustomerFirstName'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100'
			],
			'CustomerLastName'             	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100',
					'null'                  =>      true
			], 
			'CustomerType'            		=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50'
			],      
			'CustomerCompanyId_FK'          =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'CustomerEmail'             	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '100',
					'null'                  =>      true
			],
			'Active'                        =>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      1,
					'default'               =>      1
			],      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('CustomerId', true);
		$this->forge->createTable('plc_customers',true, $this->attributes);
		/*End Customers*/

		/*Start BookKeeping*/
		$this->forge->addField([
			'BookKeepingId'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'BookKeepingCompanyId_FK'   =>      [
				'type'                  	=>      'INT',
				'constraint'            	=>      '11',
				'unsigned'              	=>      true
			],
			'BookKeepingMonth'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '20',
					'null'                  =>      true
			],
			'BookKeepingYear'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '20',
					'null'                  =>      true
			],
			'BookKeepingProcessedDate'      =>      [
					'type'                  =>      'DATETIME',
					'null'                  =>      true
			],
			'BookKeepingProcessedById_FK'   =>      [
				'type'                  	=>      'INT',
				'constraint'            	=>      '11',
				'unsigned'              	=>      true
			], 
			'BookKeepingStatus'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],
			'Active'                        =>      [
					'type'                  =>      'TINYINT',
					'constraint'            =>      1,
					'default'               =>      1
			],      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('BookKeepingId', true);
		$this->forge->createTable('plc_book_keeping',true, $this->attributes);
		/*End BookKeeping*/

		/*Start Invoice*/
		$this->forge->addField([
			'InvoiceId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'InvoiceCompanyId_FK'           =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BookKeepingId_FK'              		=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'InvoiceDate'            		=>      [
					'type'                  =>      'date',					
			],
			'InvoiceFile'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			], 
			'InvoiceStatus'            		=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],
			'InvoiceNumber'              	=>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '50',
					'null'                  =>      true
			], 
			'InvoiceDescription'            =>      [
					'type'                  =>      'VARCHAR',
					'constraint'            =>      '250',
					'null'                  =>      true
			],      
			'InvoiceAmount'           		=>      [
					'type'                  =>      'decimal',
					'constraint'            =>      '12,4',
					'null'                  =>      true
			],
			'InvoiceVATAmount'				=>      [
				'type'                 		=>      'decimal',
				'constraint'            	=>      '12,4',
				'null'                  	=>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('InvoiceId', true);
		$this->forge->createTable('plc_invoices',true, $this->attributes);
		/*End Invoice*/

		/*Start Purchases*/
		$this->forge->addField([
			'PurchaseId'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'PurchaseCompanyId_FK'          =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BookKeepingId_FK'              		=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'PurchaseFile'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			], 
			'PurchaseStatus'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('PurchaseId', true);
		$this->forge->createTable('plc_purchases',true, $this->attributes);
		/*End Purchases*/

		/*Start Expenses*/
		$this->forge->addField([
			'ExpenseId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'ExpenseCompanyId_FK'          	=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BookKeepingId_FK'              		=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'ExpenseFile'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			], 
			'ExpenseStatus'            		=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('ExpenseId', true);
		$this->forge->createTable('plc_expenses',true, $this->attributes);
		/*End Expenses*/

		/*Start BankStatements*/
		$this->forge->addField([
			'BankStatementId'               =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'BankStatementCompanyId_FK'     =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BookKeepingId_FK'              		=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BankStatementFile'          =>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			], 
			'BankStatementStatus'           =>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('BankStatementId', true);
		$this->forge->createTable('plc_bank_statements',true, $this->attributes);
		/*End BankStatements*/

		/*Start CCStatements*/
		$this->forge->addField([
			'CCStatementId'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'CCStatementCompanyId_FK'          =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BookKeepingId_FK'              		=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'CCStatementFile'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			], 
			'CCStatementStatus'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('CCStatementId', true);
		$this->forge->createTable('plc_cc_statements',true, $this->attributes);
		/*End CCStatements*/

		/*Start VatReclaims*/
		$this->forge->addField([
			'VatReclaimId'                  =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'VatReclaimCompanyId_FK'        =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'BookKeepingId_FK'              		=>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'VatReclaimFile'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			], 
			'VatReclaimStatus'            	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config',
					'null'                  =>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('VatReclaimId', true);
		$this->forge->createTable('plc_vat_reclaims',true, $this->attributes);
		/*End VatReclaims*/

		/*Start Payruns*/
		$this->forge->addField([
			'PayrunId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'PayrunCompanyId_FK'            =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'PayrunYear'            		=>      [
					'type'                  =>      'year',
			], 
			'PayrunMonth'           		=>      [
					'type'                 	=>      'int',
					'constraint'           	=>      '2'
			],
			'PayrunStatus'           		=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'from config options for payroll'
			],
			'PayrunAssignedId_FK'			=>      [
					'type'                 	=>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'PayrunProcessedDate'			=>      [
					'type'                 	=>      'DATETIME',
					'null'                  =>      true
			],
			'PayrunIsNull'			=>      [
					'type'                 	=>      'INT',
					'constraint'            =>      '1',
					'default'               =>      0
			],		
			'PayrunSummaryFile'           	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'null'                  =>      true
			],			      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('PayrunId', true);
		$this->forge->createTable('plc_payruns',true, $this->attributes);
		/*End Payrun*/

		/*Start Payroll*/
		$this->forge->addField([
			'PayrollId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'PayrunId_FK'                   =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'PayrollCompanyId_FK'            =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'PayrollDate'            		=>      [
					'type'                  =>      'date',
			],    
			'PayrollEmployeeId_FK'          =>      [
					'type'                  =>      'int',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'PayrollIsNull'			=>      [
					'type'                 	=>      'INT',
					'constraint'            =>      '1',
					'default'               =>      0,
					'null'                  =>      true
			],
			'PayrollGrossSalary'			=>      [
					'type'                 	=>      'decimal',
					'constraint'            =>      '12,4',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'PayrollPensionEE'				=>      [
					'type'                 	=>      'decimal',
					'constraint'            =>      '12,4',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'PayrollPensionER'				=>      [
					'type'                 	=>      'decimal',
					'constraint'            =>      '12,4',
					'unsigned'              =>      true,
					'null'                  =>      true
			],		
			'PayrollStatus'           		=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config. Same as payrun'
			],		
			'PayrollPayslipFile'           	=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'comment'				=>		'uploaded payslip',
					'null'					=>		true,
			],	      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('PayrollId', true);
		$this->forge->createTable('plc_payroll',true, $this->attributes);
		/*End Payroll */

		/*Start Accounts*/
		$this->forge->addField([
			'AccountId'                    	=>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'auto_increment'        =>      true,
			],
			'AccountCompanyId_FK'           =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
			],
			'AccountPeriodMonth'            =>      [
					'type'            		=>      'TINYINT',
					'null'					=>		true,
			],    
			'AccountPeriodYear'            	=>      [
				'type'						=>		'SMALLINT',
				'null'						=>		true,
			],
			'AccountPreparedDate'			=>      [
					'type'                 	=>      'DATETIME',
					'null'                  =>      true
			],
			'AccountApprovedDate'			=>      [
					'type'                 	=>      'DATETIME',
					'null'                  =>      true
			],
			'AccountFiledDate'				=>      [
					'type'                 	=>      'DATETIME',
					'null'                  =>      true
			],		
			'AccountStatus'           		=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '20',
					'comment'				=>		'options stored in config. Same as payrun'
			],		
			'AccountFile'           		=>      [
					'type'                  =>      'varchar',
					'constraint'            =>      '250',
					'comment'				=>		'uploaded payslip'
			],	      
			'CreatedBy'                     =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'CreatedAt DATETIME default CURRENT_TIMESTAMP',
			'ModifiedBy'                    =>      [
					'type'                  =>      'INT',
					'constraint'            =>      '11',
					'unsigned'              =>      true,
					'null'                  =>      true
			],
			'ModifiedAt  DATETIME default CURRENT_TIMESTAMP  on update CURRENT_TIMESTAMP',
			'RecordStatus'                  =>      [    
					'type'                  =>      'TINYINT',
					'default'               =>      1,
			]
		]);
		$this->forge->addPrimaryKey('AccountId', true);
		$this->forge->createTable('plc_accounts',true, $this->attributes);
		/*End Accounts */
		

		/* Start rules */
		$this->forge->addField([
             'id' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'ptype' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'v0' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
			],
			'v1' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
			],
			'v2' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
			],
			'v3' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
			],
			'v4' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
			],
			'v5' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);

		$this->forge->createTable('plc_rules',true, $this->attributes);
        /* end rules */
	}

	public function down()
	{
		if(getenv('CI_ENVIRONMENT')=='development'){
			
		}
		$this->forge->dropTable('plc_users',true);
		$this->forge->dropTable('plc_companies',true);
		$this->forge->dropTable('plc_customers',true);
		$this->forge->dropTable('plc_employees',true);
		$this->forge->dropTable('plc_book_keeping',true);
		$this->forge->dropTable('plc_invoices',true);
		$this->forge->dropTable('plc_purchases',true);
		$this->forge->dropTable('plc_expenses',true);
		$this->forge->dropTable('plc_bank_statements',true);
		$this->forge->dropTable('plc_cc_statements',true);
		$this->forge->dropTable('plc_vat_reclaims',true);
		$this->forge->dropTable('plc_payruns',true);
		$this->forge->dropTable('plc_payroll',true);
		$this->forge->dropTable('plc_accounts',true);
		$this->forge->dropTable('plc_rules',true);
	}
}
