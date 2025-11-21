<?php

namespace Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Modules\Master\Models\MRoleTabs;
use Modules\Users\Emails\SendVerificationEmail;
use Modules\Users\Models\UserTabs;

class UsersController extends Controller
{
    protected $userTabs;
    protected $mRoleTabs;
    public function __construct(
        UserTabs $userTabs,
        MRoleTabs $mRoleTabs
    ) {
        $this->userTabs = $userTabs;
        $this->mRoleTabs = $mRoleTabs;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->resMessage(Auth::user(), 'USER DETAIL');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users::create');
    }

    /**
     * Show the form for login.
     */
    public function login(Request $request)
    {
        $this->formValidation($request, [
            'email' => 'required',
            'password' => 'required',
        ]);

        try {
            $credential = [
                'email' => $request->email,
                'password' => $request->password
            ];

            if (!$userToken = Auth::attempt($credential)) {
                return abort(400, "Your Email or Password wrong !");
            }
            $user = Auth::user($userToken);
            Mail::to($request->email)->send(new SendVerificationEmail($user));
            return $this->resMessage([
                'token' => $user->createToken($request->email)->plainTextToken
            ], 'LOGIN SUCCESS');
        } catch (\Throwable $th) {
            abort(400, $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->formValidation($request, [
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            't_company_tabs_id' => 'required',
        ]);

        try {
            DB::beginTransaction();
            // Check Owner First Create
            if (!$this->userTabs->where('t_company_tabs_id', $request->t_company_tabs_id)->first()) {
                $role = $this->mRoleTabs->where('t_company_tabs_id', $request->t_company_tabs_id)->where('owner', 1)->first();
                $request['m_role_tabs_id'] = $role->id;
            }
            $request['password'] = Hash::make($request->password);
            $user = $this->userTabs->create($request->all());
            Mail::to($request->email)->send(new SendVerificationEmail($user));
            DB::commit();
            return $this->resMessage($user, 'CREATED SUCCESS');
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
        return view('users::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('users::edit');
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
            $user = $this->userTabs->where('id', $id)->first();
            if ($request->has('password')) $request['password'] = Hash::make($request->password);
            $user->update($request->all());
            DB::commit();
            return $this->resMessage($user, 'CREATED SUCCESS');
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
