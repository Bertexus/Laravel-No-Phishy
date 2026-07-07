<?php
 
namespace App\Http\Controllers;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifyController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function verify(Request $request)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
        CURLOPT_URL => "https://exerra-phishing-check.p.rapidapi.com/?url=" . $request->url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => [
        "x-rapidapi-host: exerra-phishing-check.p.rapidapi.com",
        "x-rapidapi-key: dcb8875c4amsh5a8d6afc5ba940ap10b7edjsnf57d83c6a658"
            ],
        ]);

        $response = curl_exec($curl);
        dd($response);
        $err = curl_error($curl);
        curl_close($curl);

        $array = json_decode($response, true);

        $scam = "";
        if(isset($array['isScam']) && !empty($array['isScam'])){
            if($array['isScam'] == 0) {
                $scam = "False";
                $value = "0";
            } else {
                $scam = "True";
                $value = "1";
            } 
        } elseif($array['status'] == 400) {
            $scam = "Invalid";
            $value = "1";
        } else {
        	$scam = "False";
            $value = "0";
        }

        DB::insert('insert into table_url (domain, is_Scam) values (?, ?)', [$request->url, $value]);
        return view('index', ['scam' => $scam, 'url' => $request]);
    }

    public function about()
    {
        return view('about');
    }
}