<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class DemoArtifactWebController extends Controller
{
    public function index()
    {
        $demoPath = public_path('cargotrace_web_demo.html');
        if (File::exists($demoPath)) {
            return response(File::get($demoPath))->header('Content-Type', 'text/html');
        }

        return response('Interactive demo artifact is being loaded.', 200);
    }
}
