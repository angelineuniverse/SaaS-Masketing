<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\Master\Emails\SendConfirmationEmail;
use Modules\Master\Models\MCodeTabs;
use Modules\Master\Models\MRoleTabs;
use Modules\Master\Models\TCompanyTabs;

class CompanyController extends Controller
{
    protected $tCompanyTabs;
    protected $mRoleTabs;
    public function __construct(
        TCompanyTabs $tCompanyTabs,
        MRoleTabs $mRoleTabs
    ) {
        $this->tCompanyTabs = $tCompanyTabs;
        $this->mRoleTabs = $mRoleTabs;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $company = $this->tCompanyTabs
            ->where('m_status_tabs_id', 2)
            ->where('expired_date', '>', Carbon::now())
            ->get();
        return $this->resMessage($company,'ALL DATA');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->formValidation($request, [
            'name' => 'required',
            'email' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $request['code'] = MCodeTabs::generateCode('CMP');
            $request['expired_date'] = Carbon::now();
            $request['m_status_tabs_id'] = 3;
            $company = $this->tCompanyTabs->create($request->all());
            $this->mRoleTabs->create([
                't_company_tabs_id' => $company->id,
                'name' => 'Owner',
                'owner' => 1
            ]);
            Mail::to($request->email)->send(new SendConfirmationEmail($company));
            DB::commit();
            return $this->resMessage($company,'CREATED SUCCESS');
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
        $company = $this->tCompanyTabs->where('id', $id)->first();
        return $this->resMessage($company, 'DETAIL COMPANY');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->formValidation($request, [
            'name' => 'required',
            'email' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $company = $this->tCompanyTabs->where('id', $id)->update($request->all());
            DB::commit();
            return $this->resMessage($company, 'UPDATED SUCCESS');
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //

        return response()->json([]);
    }
}
