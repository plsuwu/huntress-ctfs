function Convert-BinaryToSid {
    param([byte[]]$Bytes)

    $revision = $Bytes[0]
    $subAuthCount = $Bytes[1]
    $authority = [BitConverter]::ToInt64(@($Bytes[7..2] + 0, 0), 0)

    $sid = "S-$revision-$authority"

    for ($i = 0; $i -lt $subAuthCount; $i++) {
        $offset = 8 + ($i * 4)
        $subAuth = [BitConverter]::ToUInt32($Bytes, $offset)
        $sid += "-$subAuth"
    }

    return $sid
}


[byte[]]$rawSid = @(1, 5, 0, 0, 0, 0, 0, 5, 21, 0, 0, 0, 18, 239, 154, 226, 242, 155, 126, 245, 147, 116, 180, 120, 244, 1, 0, 0)

$converted = Convert-BinaryToSid $rawSid
Write-Host $converted
