<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;



class RoleHelper
{
    public static function getRoleName()
{
    $user = Auth::user();

    if ($user) {
        $role = $user->roles->first();
        if ($role) {
            return $role->name;
        }
    }

    return null;
}

public static function getPermissions()
{
    $user = Auth::user();

    if ($user) {
        $role = $user->roles->first();
        if ($role) {
            return $role->permissions;
        }
    }

    return null;
}



}

