<?php

namespace App\Policies;

use App\Models\Admin;

class AdminPolicy
{

    public function modify(Admin $admin)
    {
        return $admin->email === config('app.super_admin_email');
    }
}
