<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Exception;

class ImageController extends Controller
{
    public function index()
    {
        $url = "https://cataas.com/api/cats?tags=cute&skip=0&limit=18";

        $response = Http::get($url);

        if(!$response->successful()){
            throw new Exception('Failed to retrieve image data');
        }

        $images = $response->json();

        $imgarray = [];

        foreach ($images as $img) {
            $imgarray[] = [
                'id' => $img['id'],
                'imgUrl' => 'https://cataas.com/cat/' . $img['id'],
            ];
        }
        return view('home', ['images' => $imgarray]);
    }
}
