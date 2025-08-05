# Income Tax 

## Background

Fenero IncomeTax portal project to manage all activities related to IncomeTax. The portal will have two login , Client and the Backend staff.  
## Installation & updates

$ cd root directory (itax)
$ composer update

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Server Requirements

PHP version 7.2 or higher is required, with the following extensions installed: 

- [intl](http://php.net/manual/en/intl.requirements.php)
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php)
- xml (enabled by default - don't turn it off)

## Database
- run migration : php spark migrate

- Edit $table value in config/migrations.php and add project level table prefix if required.
- create new file : php spark migrate:create <filename>
- refresh:  php spark migrate:refresh
- rollback: php spark migrate:rollback
$ php spark migrate  
$ php spark db:seed DatabaseSeeder

For Local development copy mentis **users** table to your database
