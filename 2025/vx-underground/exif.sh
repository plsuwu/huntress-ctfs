#!/usr/bin/env bash

DIRECTORY='./Cat Archive'
files=$(ls "$DIRECTORY")

for file in $files; do 
    exiftool "$DIRECTORY/$file"| grep -i 'user comment'
done
