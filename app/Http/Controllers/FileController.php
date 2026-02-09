<?php

namespace App\Http\Controllers;

use Ercsctt\FileEncryption\Facades\FileEncrypter;

class FileController extends Controller 
{
    public function process()
    {
        $name = '房屋稅稅率';
        $filename = 'files/' . $name . '.csv';
        FileEncrypter::encryptFile(storage_path($filename));
        $lines = explode(PHP_EOL, FileEncrypter::decryptedContents(storage_path($filename . '.enc')));
        $row = collect($lines)[1];
        echo __('The first line of the house tax rates comma-separated values (csv) file contains the following information: ') . $row . PHP_EOL;
    }
}
