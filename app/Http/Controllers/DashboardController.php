<?php

namespace App\Http\Controllers;


class DashboardController extends Controller
{
    private $title;
    private $generalUri;

    public function __construct()
    {
        $this->title = 'Dashboard';
        $this->generalUri = 'dashboard';
    }


    public function index()
    {
        $data['title'] = $this->title;

        $layout = (request('from_ajax') && request('from_ajax') == true) ? 'backend.idev.dashboard_ajax' : 'backend.idev.dashboard';

        return view($layout, $data);
    }

}