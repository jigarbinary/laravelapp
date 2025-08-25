<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
class CustomerController extends Controller
{
    //
    public function create()
    {
        $title = "Create Customer";
        $url = url('/customer');
        $data = compact('url','title');
        return view('customer')->with($data);
    }

    public function index()
    {
        return view('index');
    }

    public function store(Request $request)
    {
    //   echo "<pre>";
    //   print_r($request->all());

      $customer = new Customer;
      $customer->name = $request['name'];
      $customer->email = $request['email'];
      $customer->gender = $request['gender'];
      $customer->address = $request['address'];
      $customer->dob = $request['dob'];
      $customer->password = $request['password'];
      $customer->save();
       
      return redirect('customer/view');
      
    }

    public function view()
    {
        $customers = Customer::all();
        // print_r($customers);
        // dd($customers);
        $data = compact('customers');
        return view('customer-view')->with($data);
    }

    public function delete($id)
    {
        // echo $id;
        // die;
        Customer::find($id)->delete();
        return redirect()->back();
    }

    public function edit($id)
    {
        $title = "Update Customer";
        $url = url('/customer/update') . "/" . $id;
        $customer = Customer::find($id);
    
        $data = compact('customer','url','title');
        return view('customer')->with($data);
    }

    public function update($id, Request $request){

      $customer = Customer::find($id);
         
      $customer->name = $request['name'];
      $customer->email = $request['email'];
      $customer->gender = $request['gender'];
      $customer->address = $request['address'];
      $customer->dob = $request['dob'];
      $customer->save();

      return redirect('customer/view');
    }
}
