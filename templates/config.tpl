[database]
adapter   = Mysql
host      = {{db_host}}
username  = {{db_username}}
password  = {{db_password}}
dbname    = {{db_name}}
charset   = utf8

[mail]
host      = {{mail_host}}
username  = {{mail_username}}
password  = {{mail_password}}
security  = {{mail_security}}
port      = {{mail_post}}
charset   = UTF-8
email     = {{mail_sender}}
name      = {{mail_name}}

[application]
token            = {{app_token}}
currency         = {{app_currency}}
date_format      = {{app_date}}
datetime_format  = {{app_datetime}}

[payments]
paypal  = {{paypal}}
stripe  = {{stripe}}
cash    = {{cash}}

;; (apikey | client_id) :?: (secret|token)
[credentials]
paypal  = {{client_id}}:?:{{secret}}
stripe  = {{apikey}}:?:{{token}}

[permissions]
active  = true
user    = 0
client  = 1
team    = 2
admin   = 3
dev     = 4

[logs]
create  = 1
update  = 2
delete  = 3
info    = 4

[debug]
active  = {{debug}}
