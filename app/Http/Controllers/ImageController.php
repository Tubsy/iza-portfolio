<?php

namespace App\Http\Controllers;

use Cloudinary\Api\Admin\AdminApi;
use Illuminate\Support\Facades\Http;
use Exception;
use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Tag\ImageTag;

class ImageController extends Controller
{
    public function index()
    {

        $config = new Configuration($_ENV['CLOUDINARY_URL']);
        $cld = new Cloudinary($config);

        $api = new AdminApi($config);


        // when run command add images (php artisan serve)
        $assets = $cld->searchApi()
            ->expression('asset_folder="test"')
            ->maxResults(10)
            ->execute();

        $images = [];


        // Look at asset name & after that the key for viewing
        foreach ($assets['resources'] as $asset) {
            $images[] = (string) $cld
                ->image($asset['public_id'])
                ->deliveryType($asset['type']);
        }

        return view('home', ['images' => $images]);
    }
}
