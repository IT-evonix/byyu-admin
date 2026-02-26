<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Session;
use App\Models\Admin;
use Auth;
class FlavoursController extends Controller
{

  public function flavourslist(Request $request)
  {
      $title = "Flavours List";
      $admin_email=Auth::guard('admin')->user()->email;
      $admin= DB::table('admin')
               ->leftJoin('roles','admin.role_id','=','roles.role_id')
               ->where('admin.email',$admin_email)
                 ->first();
      $logo = DB::table('tbl_web_setting')
              ->where('set_id', '1')
              ->first();




      $flavours = DB::table('flavours')
      ->orderBy('id','DESC')
      ->get();



      return view('admin.flavours.list', compact('title', "admin", "logo", "flavours"));
  }
  public function flavoursadd()
  {
    $title = "Flavours List";
    $admin_email=Auth::guard('admin')->user()->email;
    $admin= DB::table('admin')
             ->leftJoin('roles','admin.role_id','=','roles.role_id')
             ->where('admin.email',$admin_email)
               ->first();
    $logo = DB::table('tbl_web_setting')
            ->where('set_id', '1')
            ->first();
    return view('admin.flavours.add', compact('title', "admin", "logo"));


  }

   public function saveflavours(Request $request)
   {

       $this->validate(
           $request,
           [
           'flavour_name' => 'required'
           ],
           [
           'flavour_name.required' => 'Enter flavours name.',
           ]
       );

           $insertCategory = DB::table('flavours')
           ->insert([
               'name'=>$request->flavour_name,
               'status'=>"active"
           ]);

       if ($insertCategory) {
        return redirect()->route('flavours')->withSuccess(trans('keywords.Added Successfully'));
       } else {
           return redirect()->back()->withErrors(trans('keywords.Something Wents Wrong'));
       }
   }
   public function editflavours($id)
   {
    $title = "Edit Flavours";
    $admin_email=Auth::guard('admin')->user()->email;;
    $admin= DB::table('admin')
             ->leftJoin('roles','admin.role_id','=','roles.role_id')
              ->where('admin.email',$admin_email)
                ->first();
    $logo = DB::table('tbl_web_setting')
            ->where('set_id', '1')
            ->first();

    $flavours=  DB::table('flavours')
        ->where('id', $id)
        ->first();

     return view('admin.flavours.edit', compact('title', "admin", "logo", "flavours"));

   }
   public function updateflavours(Request $request, $id)
{
    $this->validate(
        $request,
        [
            'flavour_name' => 'required'
        ],
        [
            'flavour_name.required' => 'Enter flavour name.'
        ]
    );

    $updateflavours = DB::table('flavours')
        ->where('id', $id)
        ->update([
            'name' => $request->flavour_name,
        ]);

    if ($updateflavours) {
        return redirect()->route('flavours')->withSuccess(trans('keywords.Updated Successfully'));
    } else {
        return redirect()->back()->withErrors(trans('keywords.Something Went Wrong'));
    }
  }
  public function deleteflavours($id)
{
    // Attempt to delete the flavour
    $deleteflavour = DB::table('flavours')
        ->where('id', $id)
        ->delete();

    // Check if the delete was successful and return the appropriate response
    if ($deleteflavour) {
        return redirect()->route('flavours')->withSuccess(trans('keywords.Deleted Successfully'));
    } else {
        return redirect()->back()->withErrors(trans('keywords.Something Went Wrong'));
    }
}



}
