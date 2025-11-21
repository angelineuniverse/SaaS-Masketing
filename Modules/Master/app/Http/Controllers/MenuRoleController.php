<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Master\Models\MMenuRoleTabs;
use Modules\Master\Models\MMenuTabs;
use Modules\Master\Models\MRolePermissionTabs;
use Modules\Master\Models\MRoleTabs;

class MenuRoleController extends Controller
{
    protected $mMenuTabs;
    protected $mRolePermissionTabs;
    protected $mRoleTabs;
    public function __construct(
        MMenuTabs $mMenuTabs,
        MRolePermissionTabs $mRolePermissionTabs,
        MRoleTabs $mRoleTabs,
    ) {
        $this->mMenuTabs = $mMenuTabs;
        $this->mRolePermissionTabs = $mRolePermissionTabs;
        $this->mRoleTabs = $mRoleTabs;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = $this->mRoleTabs->where('t_company_tabs_id', Auth::user()->t_company_tabs_id)->get();
        return $this->resMessage($roles, 'ALL DATA');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $this->formValidation($request, [
            'name' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $request['t_company_tabs_id'] = Auth::user()->t_company_tabs_id;
            $roles = $this->mRoleTabs->create($request->all());
            DB::commit();
            return $this->resMessage($roles, 'CREATED SUCCESS');
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('master::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('master::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
