<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class BaseAdmin extends BaseController
{
    protected function requireAdmin()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login')->send();
        }
    }
}
