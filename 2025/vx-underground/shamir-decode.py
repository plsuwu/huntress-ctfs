#!/usr/bin/env python

import os
from typing import List

import exiftool
from Crypto.Util.number import inverse

DIRECTORY = "Cat Archive"
P = 0x010000000000000000000000000000000000000000000000000000000000000129


# def _divmod(num: int, den: int, prime: int) -> int:
#     return (num * inverse(den, prime)) % prime


def _array_product(array: List[int]) -> int:
    product = 1
    for p in array:
        product *= p

    return product


def int_to_bytes(n: int) -> bytes:
    if n == 0:
        return b"\x00"
    byte_len = (n.bit_length() + 7) // 8

    return n.to_bytes(byte_len, byteorder="big")


def read_exif_data(dir: str):
    output = {}

    raw_filenames = os.popen(f"ls '{dir}'").readlines()

    filenames = [f"{dir}/{f.strip()}" for f in raw_filenames]
    print(filenames)

    with exiftool.ExifToolHelper() as et:
        metadata = et.get_metadata(filenames)
        for meta in metadata:
            user_comment = meta["EXIF:UserComment"]
            parts = user_comment.split("-")
            (key, val) = (int(parts[0]), int(parts[1], 16))

            output[key] = val

    return output


class Recover:
    def __init__(self, prime: int, file_dir: str):
        self.points = read_exif_data(file_dir)
        self.prime = prime

        self.nums = {}
        self.dens = {}

    def _divmod(self, num: int, den: int) -> int:
        return (num * inverse(den, self.prime)) % self.prime

    def recover(self) -> int:
        keys = list(self.points.keys())

        for i, px in enumerate(keys):
            others = keys[:i] + keys[i + 1 :]

            self.nums[px] = _array_product([-o for o in others])
            self.dens[px] = _array_product([px - o for o in others])

        den = _array_product(self.dens)
        num = 0

        for px, py in self.points.items():
            inv_arg = self.nums[px] * den * py
            divmod_res = self._divmod(inv_arg % self.prime, self.dens[px])
            num = (num + divmod_res) % self.prime

        secret = self._divmod(num, den)
        return (secret + self.prime) % self.prime


if __name__ == "__main__":
    decryptor = Recover(P, DIRECTORY)

    a = decryptor.recover()
    a = int_to_bytes(a)
    print(a)
