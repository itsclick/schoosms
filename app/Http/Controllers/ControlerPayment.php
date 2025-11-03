<?php

namespace App\Http\Controllers;

use App\Models\payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControlerPayment extends Controller
{

    //the function below is to safe data
    public function addpayment(Request $request){

       $insert = new payment();
       $insert ->sid=  $request->sid;
       $insert ->payid= $request->payid;
       $insert -> amt = $request -> amt;
       $insert ->save();

       return response()-> json([
        "okay"=>true,
        "msg"=> "Payment Record Added Successfully"
       ]);


      

    }
// the function below is to fetch all data
    public function getallpayments(){
        $payemnt = payment:: all();

        return response()->json($payemnt);
    }


    // the function below is to edit data
    public function updatepayment(Request $request,$id){
        $updatepayment = Payment::find($id);


        $updatepayment -> sid= $request-> sid;
        $updatepayment -> payid = $request -> payid;
        $updatepayment->amt = $request->amt;
        $updatepayment->save();

        return response()->json([
            "okay"=>true,
            "message"=>"Payment updated successfully"
        ]);
        
    }

    //the function to delete from payment table
    public function deletepay($id){

        $deletepay= payment:: find($id);
        $deletepay->delete();

        return response()->json([
            "oka"=>true,
            "message"=>"Payment deleted successfully"
        ]);


    }

  


    public function getspecificpayment($id)
    {
        $getapayment = Payment::find($id);
    
        if (!$getapayment) {
            return response()->json([
                'okay' => false,
                'message' => "Payment with ID {$id} not found"
            ], 404);
        }
    
        return response()->json([
            'okay' => true,
            'message' => "Payment record with ID {$id} fetched successfully",
            'data' => $getapayment

            
        ]);
        
    }


    public function getwhere($pid)
    {
        $getwhere = Payment::where('payid', $pid)->get();
    
        return response()->json([
            'okay' => true,
            'data' => $getwhere
        ]);
    }


    
    public function getwherewithfiled($pid,$id)
    {
        $getwhere = Payment::select('sid','payid', 'amt')
        -> where('payid',$pid)
        -> orwhere('id',$id)
        ->get();
    
        return response()->json([
            'okay' => true,
            'data' => $getwhere
        ]);
    }


    public function joindata()
    {
        $joindata = DB::table('payment')
            ->join('statff', 'statff.sid', '=', 'payment.sid')
            ->select('payment.*', 'statff.sid', 'statff.fname', 'statff.lname')
            ->get();
    
        return response()->json([
            'okay' => true,
            'data' => $joindata
        ]);
    }
    
    
    public function searchdata(Request $request)
{
    // Get the search word from the request (example: ?search=john)
    $search = $request->input('search');

    // Start building the query: join staff and payment tables
    $query = DB::table('payment')
        ->leftJoin('statff', 'statff.sid', '=', 'payment.sid')
        ->select(
            'payment.payid',
            'payment.sid',
            'payment.amt',
            'payment.cdate',
            'statff.fname',
            'statff.lname',
            'statff.tele',
            'statff.email'
          
        );

    //  If user typed something in search box, filter the results
    if ($search) {
        $query->where('statff.fname', 'like', '%' . $search . '%')
              ->orWhere('statff.lname', 'like', '%' . $search . '%')
              ->orWhere('statff.tele', 'like', '%' . $search . '%')
              ->orWhere('statff.email', 'like', '%' . $search . '%')
              ->orWhere('payment.payid', 'like', '%' . $search . '%');
    }

    // Finally, get all the results
    $data = $query->get();

    // Send the data back as JSON
    return response()->json([
        'okay' => true,
        'data' => $data
    ]);
}




    

}
