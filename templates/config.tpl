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
logo             = {{{app_logo}}}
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
stripe  = {{{cred_stripe}}}

[permissions]
user    = 0
client  = 1
team    = 2
admin   = 3

[team_crud]
members_page    = {{members_page}}
members_create  = {{members_create}}
members_update  = {{members_update}}
members_delete  = {{members_delete}}

tickets_page    = {{tickets_page}}
tickets_update  = {{tickets_update}}
tickets_delete  = {{tickets_delete}}

clients_page    = {{clients_page}}
clients_create  = {{clients_create}}
clients_update  = {{clients_update}}
clients_delete  = {{clients_delete}}

projects_page   = {{projects_page}}
projects_create = {{projects_create}}
projects_update = {{projects_update}}
projects_delete = {{projects_delete}}

projecttasks_page   = {{projecttasks_page}}
projecttasks_create = {{projecttasks_create}}
projecttasks_update = {{projecttasks_update}}
projecttasks_delete = {{projecttasks_delete}}

projectfiles_page   = {{projectfiles_page}}
projectfiles_create = {{projectfiles_create}}
projectfiles_delete = {{projectfiles_delete}}

projectrequests_page   = {{projectrequests_page}}
projectrequests_delete = {{projectrequests_delete}}

projectestimates_page   = {{projectestimates_page}}
projectestimates_send   = {{projectestimates_send}}
projectestimates_create = {{projectestimates_create}}
projectestimates_update = {{projectestimates_update}}
projectestimates_delete = {{projectestimates_delete}}

projectinvoices_page   = {{projectinvoices_page}}
projectinvoices_create = {{projectinvoices_create}}
projectinvoices_update = {{projectinvoices_update}}
projectinvoices_delete = {{projectinvoices_delete}}

projectpayments_page   = {{projectpayments_page}}
projectpayments_create = {{projectpayments_create}}
projectpayments_delete = {{projectpayments_delete}}

[client_crud]
tickets_page    = {{clienttickets_page}}
tickets_create  = {{clienttickets_create}}
tickets_reopen  = {{clienttickets_reopen}}
tickets_delete  = {{clienttickets_delete}}

projectfiles_page    = {{clientprojectfiles_page}}
projectfiles_create  = {{clientprojectfiles_create}}
projectfiles_delete  = {{clientprojectfiles_delete}}

projectrequests_page    = {{clientprojectrequests_page}}
projectrequests_create  = {{clientprojectrequests_create}}
projectrequests_delete  = {{clientprojectrequests_delete}}

[logs]
create  = 1
update  = 2
delete  = 3
info    = 4

[debug]
active  = {{{debug}}}
