<?php

namespace Modules\Crm\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
  /**
   * Display a listing of the resource.
   * @return Response
   */
  public function index()
  {
    return view('crm::backend.dashboard');
  }

  public function react()
  {
    return view('crm::backend.react');
  }
}
