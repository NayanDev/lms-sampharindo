<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class Sidebar
{

  public function generate()
  {
    $permission = (new Constant())->permissions();
    
    $menus = $this->menus();

    $arrMenu = [];
    foreach ($menus as $key => $menu) {
      // $menu['visibility'] = in_array($menu['key'].".index", $permission['list_access']);
      $menu['url'] = (Route::has($menu['key'].".index")) ? route($menu['key'].".index") : "#";
      $menu['base_key'] = $menu['key'];
      $menu['key'] = $menu['key'].".index";

      $arrMenu[] = $menu;
    }
    return $arrMenu;
  }


  public function menus(){
    $role = Auth::user()->role->name;
    return
      [
        [
          'name' => 'Dashboard',
          'icon' => 'ti ti-dashboard',
          'key' => 'dashboard',
          'base_key' => 'dashboard',
          'visibility' => true,
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Event',
          'icon' => 'ti ti-layout-grid',
          'key' => 'event',
          'base_key' => 'event',
          'visibility' => in_array($role, ['admin','manager','penyelenggara']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Participant',
          'icon' => 'ti ti-users',
          'key' => 'participant',
          'base_key' => 'participant',
          'visibility' => in_array($role, ['admin','manager','penyelenggara','peserta']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Question',
          'icon' => 'ti ti-clock',
          'key' => 'question',
          'base_key' => 'question',
          'visibility' => in_array($role, ['admin','manager','penyelenggara']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Answer',
          'icon' => 'ti ti-clock',
          'key' => 'answer',
          'base_key' => 'answer',
          'visibility' => false,
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Assesment',
          'icon' => 'ti ti-medal',
          'key' => 'assesment',
          'base_key' => 'assesment',
          'visibility' => true,
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Reports',
          'icon' => 'ti ti-file',
          'key' => 'report-evaluation',
          'base_key' => 'report-evaluation',
          'visibility' => in_array($role, ['admin','manager','penyelenggara']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Report Participant',
          'icon' => 'ti ti-printer',
          'key' => 'report-participant',
          'base_key' => 'report-participant',
          'visibility' => in_array($role, ['admin','manager','penyelenggara', 'pembicara']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Feedback',
          'icon' => 'ti ti-clipboard',
          'key' => 'master-feedback',
          'base_key' => 'master-feedback',
          'visibility' => in_array($role, ['admin','manager','penyelenggara', 'pembicara', 'peserta']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Master Evaluation',
          'icon' => 'ti ti-pencil',
          'key' => 'master-event-evaluation',
          'base_key' => 'master-event-evaluation',
          'visibility' => in_array($role, ['admin','manager','penyelenggara']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'SummaryAssesments',
          'icon' => 'ti ti-clock',
          'key' => 'summary-assesment',
          'base_key' => 'summary-assesment',
          'visibility' => in_array($role, ['admin','manager','penyelenggara']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'Role',
          'icon' => 'ti ti-key',
          'key' => 'role',
          'base_key' => 'role',
          'visibility' => in_array($role, ['admin']),
          'ajax_load' => false,
          'childrens' => []
        ],
        [
          'name' => 'User',
          'icon' => 'ti ti-users',
          'key' => 'user',
          'base_key' => 'user',
          'visibility' => in_array($role, ['admin']),
          'ajax_load' => false,
          'childrens' => []
        ],
      ];
  }


  public function defaultAllAccess($exclude = []) {
    return ['index', 'create','store', 'show', 'edit', 'update', 'destroy', 'listapi', 'import-excel-default', 'export-excel-default', 'export-excel-custom', 'export-pdf-default'];
  }

}
