# REQUIREMENTS  
  - LAMP | WAMP | MAMP
    - Apache
    - Mysql
    - PHP ^5.5.*
  - [PhalconPHP](http://phalconphp.com/pt/download)
  - Apache AllowOverride ( Enables .htaccess )


# INSTALLATION
  Rhyno requires [PhalconPHP](http://phalconphp.com/pt/download) v3.0+ to run.

  1. Extract files to server
  2. Go to `www.yourdomainname.com/installer`
  3. Folllow 3 step instructions and you're done!  

-- OR --

  1. install rhyno.sql

```sh
    cd libraries/ && composer install
```

```sh
    cd config && nano config.ini
```
     under [mail] and [database] config as you need
