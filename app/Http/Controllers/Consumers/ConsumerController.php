<?php

namespace App\Http\Controllers\Consumers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ConsumerController extends Controller
{
    public function table()
    {
        $title = 'Consumers';
        $consumers = User::where('role', 'consumer')->OrderBy('id', 'desc')->paginate(20);
        // return response()->json($consumers);
        return view('consumers.consumers', compact('title', 'consumers'));
    }
    public function store()
    {}
    public function show()
    {}
    public function edit($id)
    {
        $user = User::find($id);
        $title = $user->name;
        return view('consumers.consumer-edit', compact('title', 'user'));
    }
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'address' => 'required'
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator);
        }

        $user = User::find($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        if(isset($request->password)) $user->password = $request->password;
        $user->address = $request->address;
        $user->save();
        return back()->with(['success' => "Success"]);
    }
    public function delete(Request $request)
    {
        $user = User::find($request->id);
        $user->delete();
        return back()->with(['success' => "Success"]);
    }
}
