[database]
adapter   = Mysql
host      = {{{db_host}}}
username  = {{{db_user}}}
password  = {{{db_pass}}}
dbname    = {{{db_name}}}
charset   = UTF-8

[mail]
host      = {{{mail_host}}}
username  = {{{mail_user}}}
password  = {{{mail_pass}}}
security  = {{{mail_secu}}}
port      = {{{mail_port}}}
charset   = UTF-8
email     = {{{mail_mail}}}
name      = {{{mail_name}}}

[application]
title            = {{{app_title}}}
token            = {{{app_token}}}
currency         = {{{app_currency}}}
date_format      = {{{app_date}}}
datetime_format  = {{{app_datetime}}}

[payments]
paypal  = {{{pay_paypal}}}
stripe  = {{{pay_stripe}}}
cash    = {{{pay_cash}}}
taxes   = {{{pay_taxes}}}
tax     = {{{pay_tax}}}
taxtime = {{{pay_time}}}

[credentials]
paypal  = {{{cred_paypal1}}}:?:{{{cred_paypal2}}}
stripe  = {{{cred_stripe1}}}:?:{{{cred_stripe2}}}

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
active  = {{{debug}}}
