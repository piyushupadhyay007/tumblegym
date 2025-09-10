<?php

namespace App\Http\Controllers;

use App\Models\RoleAccess;
use Illuminate\Http\Request;

class RoleAccessController extends Controller
{
    public function index()
    {
        $roles = ['admin', 'franchise', 'lead', 'executive', 'staff'];
        $allMenus = [
            'dashboard','members','staff','invoice','leads','packages',
            'franchise','birthdays','collection_report','balance_report',
            'balance_sheet_report','sales_report','settings','package_type','days','time','payment_modes',
        ];

        $roleAccess = RoleAccess::all()->keyBy('role');

        return view('role_access.index', compact('roles', 'allMenus', 'roleAccess'));
    }

    public function store(Request $request)
    {
        foreach ($request->roles as $role => $menus) {
            RoleAccess::updateOrCreate(
                ['role' => $role],
                ['menus' => $menus]
            );
        }

        return redirect()->back()->with('success', 'Access updated successfully!');
    }
}
