<?php

namespace App\Http\Controllers;

use App\Services\ClinicContentService;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function index(ClinicContentService $clinicContent): View
    {
        return view('landing', $clinicContent->landingData());
    }
}
