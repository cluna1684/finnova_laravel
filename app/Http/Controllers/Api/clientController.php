<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;


class clientController extends Controller
{
    public function index(){

        $clients = Client::all();

        if($clients->isEmpty()){
            $data = [
                'message' => 'No Clients Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }


        return response()->json($clients, 200);
    }
    
    public function show($id){

        $client = Client::find($id);

        if(!$client){
            $data = [
                'message' => 'Client Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $data = [
            'message' => 'Client Found',
            'status' => 200,
            'client' => $client
        ];
        return response()->json($data, 200);

    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients',
            'phone' => 'required|string|digits:10',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip' => 'required|string',
            'country' => 'required|in:MX,US,CA,GB',
        ]);

        if($validator->fails()){
            $data = [
                'message' => 'Validation Failed',
                'errors' => $validator->errors(),
                'status' => 422
            ];
            return response()->json($data, 422);
        }

        $client = Client::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'state' => $request->input('state'),
            'zip' => $request->input('zip'),
            'country' => $request->input('country'),
        ]);

        if(!$client){
            $data = [
                'message' => 'Client Not Created',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'message' => 'Client Created',
            'status' => 201
        ];
        return response()->json($data, 201);

    }

    public function update(Request $request, $id){

        $client = Client::find($id);

        if(!$client){
            $data = [
                'message' => 'Client Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients',
            'phone' => 'required|string|digits:10',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip' => 'required|string',
            'country' => 'required|in:MX,US,CA,GB',
        ]);

        if($validator->fails()){
            $data = [
                'message' => 'Validation Failed',
                'errors' => $validator->errors(),
                'status' => 422
            ];
            return response()->json($data, 422);
        }

        $client->name = $request->input('name');
        $client->email = $request->input('email');
        $client->phone = $request->input('phone');
        $client->address = $request->input('address');
        $client->city = $request->input('city');
        $client->state = $request->input('state');
        $client->zip = $request->input('zip');
        $client->country = $request->input('country');

        $client->save();

        $data = [
            'message' => 'Client Updated',
            'client' => $client,
            'status' => 200
        ];
        return response()->json($data, 200);

    }

    public function updatePartial(Request $request, $id){

        $client = Client::find($id);

        if(!$client){
            $data = [
                'message' => 'Client Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'email' => 'email|unique:clients',
            'phone' => 'string|digits:10',
            'address' => 'string',
            'city' => 'string',
            'state' => 'string',
            'zip' => 'string',
            'country' => 'in:MX,US,CA,GB',
        ]);

        if($validator->fails()){
            $data = [
                'message' => 'Validation Failed',
                'errors' => $validator->errors(),
                'status' => 422
            ];
            return response()->json($data, 422);
        }

        if($request->has('name')){
            $client->name = $request->input('name');
        }
        if($request->has('email')){
            $client->email = $request->input('email');
        }
        if($request->has('phone')){
            $client->phone = $request->input('phone');
        }
        if($request->has('address')){
            $client->address = $request->input('address');
        }
        if($request->has('city')){
            $client->city = $request->input('city');
        }
        if($request->has('state')){
            $client->state = $request->input('state');
        }
        if($request->has('zip')){
            $client->zip = $request->input('zip');
        }
        if($request->has('country')){
            $client->country = $request->input('country');
        }

        $client->save();

        $data = [
            'message' => 'Client Updated',
            'client' => $client,
            'status' => 200
        ];

        return response()->json($data, 200);

    }

    public function destroy($id){

        $client = Client::find($id);

        if(!$client){
            $data = [
                'message' => 'Client Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $client->delete();

        $data = [
            'message' => 'Client Deleted',
            'status' => 200
        ];
        
        return response()->json($data, 200);
    
    }
}