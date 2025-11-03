<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class ControlerStaff extends Controller
{
    public function getAllStaff($sid)
    {

        echo 'Stadd id '.$sid;
        // Using Eloquent to fetch all staff records
        // $staff = Staff::all();


        // $staff = Staff::find(1);

        //  $staff = Staff::where('email', 'john.mensah@example.com')->first();
        //  $staff = Staff::where('fname', 'John')->get();

        $staff = Staff::select('sid','email','tele')
        ->where('sid', $sid)
        ->get();

        //debugging quries
        // $staff = Staff::select('fname','email','tele')
        // ->where('fname', 'John')
        // ->orWhere('fname', 'Kwame')
        // ->toSql();


        // Return as JSON
        return response()->json($staff);


        
    }



    public function savestaff(Request $request)
    {

        //  $sid = $request->sid;
        $fname = $request->fname;
        //  $lname = $request->lname;
        //  $tele = $request->tele;
        //  $email = $request->email;

         $insert = new Staff();

        $insert->sid = $request->sid;
        $insert->fname = $fname;
        $insert->lname  = $request->lname;
        $insert->tele  = $request->tele;
        $insert->email  = $request->email;
        $insert->save();


        // return response()->json([
        //     "ok" => true,
        //     "msg"=>$insert->sid ."Staff successfully added"
        // ]);


        return response()->json([
            "ok" => true,
            "msg"=>"Staff successfully added"
        ]);
        
    }




    public function updateStaff(Request $request, $id)
{
    // Find staff by ID
    $update = Staff::find($request->$id);
    // $fields = User::find($request->id);

    // Check if found
    if (!$update) {
        return response()->json([
            'ok' => false,
            'msg' => 'Staff not found'
        ], 404);
    }

    // Update fields
    $update->fname = $request->fname;
    $update->lname = $request->lname;
    $update->tele = $request->tele;
    $update->email = $request->email;

    // Save changes
    $update->save();

    // Return response
    return response()->json([
        "ok" => true,
        "msg" => "Staff updated successfully"
    ]);
}



public function deletestaff($id)
{
   
    $fields = Staff::findOrFail($id);

    
    $fields->delete();
    // Return response
    return response()->json([
        "ok" => true,
        "msg" => "Staff Deleted successfully"
    ]);
}

}
