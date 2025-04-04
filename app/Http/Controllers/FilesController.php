<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FilesController extends Controller
{
    //
    public static function getLogo($filename) {

        $path = './myfiles/uploads/logo/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getIcon($filename) {

        $path = './myfiles/uploads/icons/' .$filename;
        //dd($path);

        readfile($path);

    }
}
