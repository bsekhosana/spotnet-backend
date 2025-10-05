<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordRequest;
use App\Http\Requests\Admin\ProfileRequest;

class ProfileController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function account()
    {
        $admin = self::user('admin');

        return view('admin.profile.account')->with(compact('admin'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAccount(ProfileRequest $request)
    {
        $updated = self::user('admin')->update($request->validated());

        \Alert::crud($updated, \Alert::Updated, 'profile');

        return redirect()->back();
    }

    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function security()
    {
        $admin = self::user('admin');

        return view('admin.profile.security')->with(compact('admin'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateSecurity(PasswordRequest $request)
    {
        $updated = self::user('admin')->update($request->validated());

        \Alert::crud($updated, \Alert::Updated, 'security settings');

        return redirect()->back();
    }
}
