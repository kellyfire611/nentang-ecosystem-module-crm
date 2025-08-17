<?php

namespace Modules\Crm\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
  public function __construct()
  {
  }

  /**
   * Display a listing of the resource.
   * @return Response
   */
  public function index()
  {
    $pageConfigs = [
      // 'mainLayoutType' => 'horizontal',
      // 'sidebarCollapsed' => true,
    ];

    $breadcrumbs = [
      // ['link'=>"dashboard-analytics",'name'=>"Home"], 
      ['name' => "Trang chủ"]
    ];

    // $crm_practices = $this->crmPracticeService->getAllWithActivePaginated();
    // dd($crm_practices);

    return view('crm::frontend.index', [
      'pageConfigs'   => $pageConfigs,
      'breadcrumbs'   => $breadcrumbs,
    ]);
  }
}
