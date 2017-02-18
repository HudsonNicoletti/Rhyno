[database]
adapter   = Mysql
host      = {{{db_host}}}
username  = {{{db_user}}}
password  = {{{db_pass}}}
dbname    = {{{db_name}}}
charset   = utf8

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
baseUri          = {{{app_base}}}
logo             = {{{app_logo}}}
title            = {{{app_title}}}
token            = {{{app_token}}}
currency         = {{{app_currency}}}
date_format      = {{{app_date}}}
datetime_format  = {{{app_datetime}}}

[paypal]
active    = {{paypal}}
mode      = {{paypal_mode}}
clientID  = {{paypal_clientID}}
secret    = {{paypal_secret}}

[stripe]
active      = {{stripe}}
secret      = {{stripe_secret}}
publishable = {{stripe_publishable}}

[taxes]
active  = {{taxes}}
tax     = {{tax}}
type    = {{taxtype}}
taxtime = {{taxtime}}

[permissions]
client  = 1
team    = 2
admin   = 3

[debug]
installer  = {{{installer}}}
