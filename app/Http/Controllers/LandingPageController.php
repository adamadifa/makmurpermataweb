<?php

namespace App\Http\Controllers;

use App\Services\PacificV4Service;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;

class LandingPageController extends Controller
{
    protected PacificV4Service $pacificService;

    public function __construct(PacificV4Service $pacificService)
    {
        $this->pacificService = $pacificService;
    }

    public function index()
    {
        $products = $this->pacificService->getProducts();
        $branches = $this->pacificService->getCabang();

        $agent = new Agent();
        if ($agent->isMobile() && !$agent->isTablet()) {
            return view('landing_mobile', compact('products', 'branches'));
        }

        return view('landing', compact('products', 'branches'));
    }
}
