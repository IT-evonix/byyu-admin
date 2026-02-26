<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;

class CodController extends Controller
{
    public function index()
    {
        $title = "COD Settings";
        $admin_email = \Auth::guard('admin')->user()->email;
        $admin= DB::table('admin')
    	         ->leftJoin('roles','admin.role_id','=','roles.role_id')
    	 		 ->where('admin.email',$admin_email)
    	 		   ->first();
        $logo = DB::table('tbl_web_setting')->first();
        
        $settings = DB::table('cod_settings')->first();
        return view('admin.cod.index', compact('settings', 'title', 'logo', 'admin'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'cod_status' => 'required|in:Yes,No',
        ]);

        DB::table('cod_settings')->update([
            'cod_status' => $request->cod_status,
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->back()->withSuccess(trans('keywords.Updated Successfully'));
    }
}
