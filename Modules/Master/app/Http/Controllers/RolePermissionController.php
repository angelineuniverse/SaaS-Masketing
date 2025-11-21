<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Master\Models\MMenuRoleTabs;
use Modules\Master\Models\MRolePermissionTabs;
use Modules\Master\Models\TPermissionDetailTabs;

class RolePermissionController extends Controller
{
    protected $mRolePermissionTabs;
    protected $tPermissionDetailTabs;
    public function __construct(
        MRolePermissionTabs $mRolePermissionTabs,
        TPermissionDetailTabs $tPermissionDetailTabs
    ) {
        $this->tPermissionDetailTabs = $tPermissionDetailTabs;
        $this->mRolePermissionTabs = $mRolePermissionTabs;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master::index');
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
            'm_menu_id' => 'required',
            'm_role_id' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $permission = $this->mRolePermissionTabs->create($request->all());
            $this->tPermissionDetailTabs->create([
                'm_role_permission_tabs_id' => $permission->id
            ]);
            DB::commit();
            return $this->resMessage($permission, 'CREATED SUCCESS');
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
    public function update(Request $request, $id) {
        $this->formValidation($request, [
            'm_menu_id' => 'required',
            'm_role_id' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $permission = $this->mRolePermissionTabs
                ->where('id',$id)
                ->update($request->all());
            $this->tPermissionDetailTabs->create([
                'm_role_permission_tabs_id' => $permission->id
            ]);
            DB::commit();
            return $this->resMessage($permission, 'UPDATED SUCCESS');
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {

        try {
            DB::beginTransaction();
            $permission = $this->mRolePermissionTabs->where('id',$id)->delete();
            DB::commit();
            return $this->resMessage($permission, 'DELETED SUCCESS');
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }
    }
}
