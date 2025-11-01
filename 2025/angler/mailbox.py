#!/usr/bin/env python
import getpass

from exchangelib import DELEGATE, Account, Configuration, Credentials

server = "outlook.office365.com"
email = "phisher@4rhdc6.onmicrosoft.com"
username = email
password = getpass.getpass("passwd: ")

creds = Credentials(username=username, password=password)
config = Configuration(server=server, credentials=creds)
account = Account(
    primary_smtp_address=email, autodiscover=False, config=config, access_type=DELEGATE
)

account.inbox
print(account)
