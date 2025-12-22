<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuranController extends Controller
{
    function getSurahs() {
        $data = Http::get("http://api.alquran.cloud/v1/meta");
        return View("Surahs", ["mySurahs" => $data["data"]["surahs"]["references"]]);
    }

    function getSurahDetails($index) {
        $data = Http::get("http://api.alquran.cloud/v1/surah/$index/ar.abdulbasitmurattal");
        $trans = Http::get("http://api.alquran.cloud/v1/surah/$index/en.asad");
        return View(
            "ReadSurah", 
            ["surahDetails" => $data["data"]],
            ["surahTrans" => $trans]            
    );
    }
}
