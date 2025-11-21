<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Master\Models\TPermissionDetailTabs;

class RolePermissionDetailController extends Controller
{
    protected $tPermissionDetailTabs;
    public function __construct(
        TPermissionDetailTabs $tPermissionDetailTabs
    ) {
        $this->tPermissionDetailTabs = $tPermissionDetailTabs;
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
    public function store(Request $request) {}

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
            'm_role_permission_tabs_id' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $permission = $this->tPermissionDetailTabs
                ->where('id', $id)
                ->update($request->except('m_role_permission_tabs_id'));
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
    public function destroy($id) {}
}
