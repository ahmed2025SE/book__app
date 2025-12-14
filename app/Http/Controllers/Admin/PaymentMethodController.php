<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return PaymentMethod::all();
    }


    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $data = $request->validate([      
             'name' => 'required|string',     
        ]);
    
        $paymentMethod = PaymentMethod::create($data);
        return response()->json($paymentMethod, 201);
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $paymentMethod = PaymentMethod::find($id);
   
          return  $paymentMethod;
    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
             $paymentMethod = PaymentMethod::find($id);
         $data = $request->validate([    
            'name' => ['nullable'],      
        ]);

        $paymentMethod->update($data);

        return response()->json($paymentMethod);
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
               $paymentMethod = PaymentMethod::find($id);
               $paymentMethod->delete();

               return response()->json(['message' => 'paymentMethod deleted successfully']);
    }
}
