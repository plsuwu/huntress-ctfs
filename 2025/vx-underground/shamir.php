<?php
/*
     _______ __           __   __                       __   _______                         __         
    |     __|  |--.---.-.|  |_|  |_.-----.----.-----.--|  | |     __|.-----.----.----.-----.|  |_.-----.
    |__     |     |  _  ||   _|   _|  -__|   _|  -__|  _  | |__     ||  -__|  __|   _|  -__||   _|__ --|
    |_______|__|__|___._||____|____|_____|__| |_____|_____| |_______||_____|____|__| |_____||____|_____|
    Shamir's Secret Sharing Scheme v1.0

    This code defines a PHP script that implements the Shamir's Secret Sharing Scheme (SSSS) algorithm,
    which is a method for dividing a secret into multiple shares that can be distributed among
    different people. The script uses the GMP (GNU Multiple Precision) library for arithmetic
    operations.

    The script starts by defining a constant "FORMAT" which is used to check the format of the input
    data. It also checks that the version of PHP being used is at least 8.2.0, and exits if it is not.

    The script defines several functions:

        _divmod(): which takes three arguments (num, den, prime) and returns the result of the division of
        num by den modulo prime.

        _gmp_array_product(): which takes an array as an argument and returns the product of all elements in
        the array using GMP library.

        recover_secret(): which takes two arguments (points, prime) and returns the original secret.

        gmp_unchunk(): which takes a data as an argument and returns an array that contains the binary and
        the remainder of the data.

        gmp_unserialize(): which takes a data as an argument and returns an array of the data using
        gmp_unchunk() function.

        check_ssss_format(): which takes a data as an argument and returns false if the input data is not in
        the correct format, otherwise it returns true.

        check_json_format(): which takes data as an argument and returns false if the input data is not in
        the correct format, otherwise it returns true.

        correlate_shares(): which takes an array of shares as an argument and checks if the shares are
        compatible with each other.

        plaintext(): which returns the input data without modification.

        compression_algos which is an array containing different compression algorithms.

    The main function starts by checking if the script has been called with the correct number of
    arguments, if not it exits and displays an error message with the correct usage. It then assigns
    the first argument as the hash and the second argument as the directory. The script then scans the
    directory for files containing the hash and loads the shares from the files found and checks the
    file format, if the files format is not correct, it exits with an error message. If the shares are
    compatible, it then attempts to reconstruct the secret from the shares. If the secret is
    successfully reconstructed, it decompresses the secret and verifies the integrity of the secret
    using a hash. If the secret is not verified, it exits with an error message. Finally, it saves the
    reconstructed secret to a file.

*/


define("FORMAT", "Shattered Secrets"); //header ID-tag definition for the ssss-file format

if(version_compare(PHP_VERSION, "8.2.0") < 0) die("Please upgrade to minumum PHP v8.2\n");

function _divmod($num, $den, $prime) {
    $a = $den;
    $b = $prime;

    $x = gmp_init(0);    
    $last_x = gmp_init(1);
    while($b != 0) {
        $quot = gmp_div($a, $b);
        [$a, $b] = [$b, gmp_mod($a, $b)];
        [$x, $last_x] = [gmp_sub($last_x, gmp_mul($quot, $x)), $x];
    }

    return(gmp_mul($num, $last_x));
}

function _gmp_array_product($array) {
    $product = gmp_init(1);
    foreach($array as $p) $product = gmp_mul($product, $p);
    return($product);
}


function recover_secret($points, $prime) {
    $nums = array();
    $dens = array();

    $keys = array_keys($points);
    foreach($keys as $i => $p_x) {
        $others = $keys;
        unset($others[$i]);

        $nums[$p_x] = _gmp_array_product(array_map(fn($o) => gmp_sub(0, $o), $others));
        $dens[$p_x] = _gmp_array_product(array_map(fn($o) => gmp_sub($p_x, $o), $others));
    }

    $den = _gmp_array_product($dens);

    $num = gmp_intval(0);
    foreach($points as $p_x => $p_y) {
        $divmod = _divmod(gmp_mod(_gmp_array_product([$nums[$p_x], $den, $p_y]), $prime), $dens[$p_x], $prime);
        $num = gmp_add($num, $divmod);
    }

    $divmod = _divmod($num, $den, $prime);
    $divmod = gmp_add($divmod, $prime);
    $divmod = gmp_mod($divmod, $prime);

    return($divmod);
}



function gmp_unchunk($data) {
    if(strlen($data) == 0) return(false);
    $gmp_length = ord($data[0]);
    if(strlen($data)  < $gmp_length + 1) return(false);
    $gmp_bin = substr($data, 1, $gmp_length + 1);
    $binary_length = gmp_intval(gmp_import($gmp_bin));
    if(strlen($data) < $gmp_length + 2 + $binary_length) return(false);
    $binary = substr($data, $gmp_length + 2, $binary_length);
    $remainder = substr($data, $gmp_length + 2 + $binary_length);
    return([$binary, $remainder]);
}

function gmp_unserialize($data) {
    $array = [];
    while(strlen($data) > 0) {
        [$array[], $data] = gmp_unchunk($data);
        if(end($array) === false) return(false);
    }
    return($array);
}


function check_ssss_format($data) {
    if($data[0] != FORMAT) return(false);
    $version = gmp_import($data[1]);

    if($version == 1) {
        //scheme version 1
        $labels = ["format", "version", "index", "secret_share", "prime", "threshold", "shares", "compression_algo", "cipher_algo", "ciphertext", "hash_algo", "hash_hmac"];
        $gmp_decode_labels = ["version", "index", "secret_share", "prime", "threshold", "shares"];
        $gmp_intval_labels = ["version", "index", "threshold", "shares"];

        if(count($data) != 12) return(false);
        $data = array_combine($labels, $data);

        if($data["format"] != FORMAT) return(false);

        foreach($gmp_decode_labels as $label) $data[$label] = gmp_import($data[$label]);
        foreach($gmp_intval_labels as $label) $data[$label] = gmp_intval($data[$label]);

        if($data["version"] != 1) return(false);
        if($data["index"] > $data["shares"]) return(false);
        if($data["shares"] < $data["threshold"]) return(false);
        if($data["secret_share"] > $data["prime"]) return(false);

        return($data);
    }

    return(false);
}

function check_json_format($data) {
    if(!isset($data["format"])) return(false);
    if(!isset($data["version"])) return(false);

    if($data["format"] != FORMAT) return(false);
    $version = $data["version"];

    if($version == 1) {
        //scheme version 1
        if($data["version"] != 1) return(false);

        $labels = ["format", "version", "index", "secret_share", "prime", "threshold", "shares", "compression_algo", "cipher_algo", "ciphertext", "hash_algo", "hash_hmac"];
        $gmp_decode_labels = ["secret_share", "prime"];
        $base64_decode_labels = ["secret_share", "prime", "ciphertext", "hash_hmac"];

        if(array_keys($data) != $labels) return(false);

        foreach($base64_decode_labels as $label) $data[$label] = base64_decode($data[$label]);
        foreach($gmp_decode_labels as $label) $data[$label] = gmp_import($data[$label]);

        if($data["index"] > $data["shares"]) return(false);
        if($data["shares"] < $data["threshold"]) return(false);
        if($data["secret_share"] > $data["prime"]) return(false);

        return($data);
    }

    return(false);
}

function correlate_shares($shares) {
    $labels = ["format", "version", "prime", "threshold", "shares", "compression_algo", "cipher_algo", "ciphertext", "hash_algo", "hash_hmac"];
    foreach($labels as $label)
        if(count(array_unique(array_column($shares, $label))) != 1) return(false);

    if(count(array_unique(array_column($shares, "index"))) != count($shares)) return(false);

    $share = reset($shares);
    if($share["threshold"] > count($shares)) return(false);

    return($share);
}

function plaintext($data) { return($data); }

$compression_algos = [
    "plaintext" => "plaintext",
    "zlib" => "gzinflate",
    "bzip2" => "bzdecompress",
    "brotli" => "brotli_uncompress"
];


// --- MAIN


if($argc <= 1) die(
<<<EOT
Usage: php {$argv[0]} <file hash> [folder]

file hash   Identifying hash in hexidecimal of the shares
folder      Location of the shares, default: current folder

Example: php {$argv[0]} d8c7b74c0588a1c45e0c6deb43048937bf6974f769254355a40e342e5286a6ae

EOT);

$hash = $argv[1];
$directory = $argv[2] ?? ".";

// find files
$files = scandir($directory);
$files = array_filter($files, fn($filename) => str_contains($filename, $hash));

if(count($files) == 0) die("No matching files found\n");

//load shares and check file format
$shares = [];
foreach($files as $file) {
    $file_binary = file_get_contents($file);
    $ext = substr($file, -5);

    if($ext == ".ssss") {
        if(!$share = gmp_unserialize($file_binary)) die("File {$file} chunk corruption\n");
        if(!$share = check_ssss_format($share)) die("File {$file} format corruption\n");
        $shares[$share["index"]] = $share;
    }

    if($ext == ".json") {
        if(!$share = json_decode($file_binary, true)) die("File {$file} json corruption\n");
        if(!$share = check_json_format($share)) die("File {$file} format corruption\n");
        $shares[$share["index"]] = $share;
    }
}

// check if the shares match up
if(!$share = correlate_shares($shares)) die("Shares mismatch or not threshold too low\n");

// recover secret key from shares
$points = array_column($shares, "secret_share", "index");

foreach(["prime", "compression_algo", "cipher_algo", "ciphertext", "hash_algo", "hash_hmac"] as $label)
    $$label = $share[$label];

$secret = recover_secret($points, $prime);
$secret = gmp_export($secret);
// -> check key length after PHP 8.2

// decrypt and decompress
if(!$plaintext = @openssl_decrypt($ciphertext, $cipher_algo, $secret, OPENSSL_RAW_DATA)) die("Decryption failure\n");
if(!function_exists($compression_algos[$compression_algo])) die("Compression {$compression_algo} not supported\n");
$plaintext = $compression_algos[$compression_algo]($plaintext);
if($hash_hmac != hash_hmac($hash_algo, $plaintext, $secret, true)) die("Data integerty corrupted\n");

// output and exit
echo $plaintext;
?>
