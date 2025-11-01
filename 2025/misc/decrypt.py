#!/usr/bin/env python3

encrypted_data = [
    0xc2c4c9c3,
    0x9196c1de,
    0xc19dc794,
    0x939cc697,
    0xc6c69cc0,
    0x939c939c,
    0xc7c3c490,
    0x929390c3,
    0x97c6c390,
    0x8484d893
]

xor_key = 0xa5a5a5a5

decrypted_bytes = bytearray()
for dword in encrypted_data:
    decrypted_dword = dword ^ xor_key

    decrypted_bytes.extend(decrypted_dword.to_bytes(4, byteorder='little'))

decoded_string = decrypted_bytes[:0x26].decode('ascii', errors='ignore')

print(decoded_string)

