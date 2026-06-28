<?php
use App\Models\User;
use Session;

/**
 * Get User Role.
 * @param $table
 * @param $field
 * @return string unique_string
 */
if (! function_exists('getUserRole')) {
    function getUserRole()
    {
        $id = Session::get('user_id');
        if (! empty($id) && $id) {
            return User::where('id', $id)->value('role_id');
        }
    }
}

if (! function_exists('getCompanyId')) {
    function getCompanyId()
    {
        $id = Session::get('user_id');
        if (! empty($id) && $id) {
            return User::where('id', $id)->value('created_by');
        }
    }
}

if (! function_exists('getUserId')) {
    function getUserId()
    {
        $id = Session::get('user_id');
        if (! empty($id) && $id) {
            return $id;
        }
    }
}
