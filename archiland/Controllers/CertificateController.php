<?php
namespace App\Themes\archiland\Controllers;
use App\Models\ContactUs;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CertificateController extends Controller
{

    public function index($locale)
    {
       $certificate= DB::table("post")
            ->where("post_type","=","certificate")
            ->where("language","=","$locale")
            ->where("status","=",1)
           ->orderBy("created_at","desc")
            ->get();
        return view("home::certificate.index",compact("certificate"));
    }
}
