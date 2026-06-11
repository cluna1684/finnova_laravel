<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class documentController extends Controller
{
    public function index()
    {
        $documents = Document::all();

        if ($documents->isEmpty()) {
            $data = [
                'message' => 'No Documents Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        return response()->json($documents, 200);
    }

    public function show($id)
    {
        $document = Document::find($id);

        if (!$document) {
            $data = [
                'message' => 'Document Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $data = [
            'message' => 'Document Found',
            'status' => 200,
            'document' => $document
        ];
        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'file_name' => 'required|string',
            'file_path' => 'required|string',
            'file_type' => 'required|string',
            'file_size' => 'required|string',
            'client_type' => 'required|string',
            'client_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Validation Failed',
                'errors' => $validator->errors(),
                'status' => 422
            ];
            return response()->json($data, 422);
        }

        $document = Document::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'file_name' => $request->input('file_name'),
            'file_path' => $request->input('file_path'),
            'file_type' => $request->input('file_type'),
            'file_size' => $request->input('file_size'),
            'client_type' => $request->input('client_type'),
            'client_id' => $request->input('client_id'),
        ]);

        if (!$document) {
            $data = [
                'message' => 'Document Not Created',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'message' => 'Document Created',
            'status' => 201,
            'document' => $document
        ];
        return response()->json($data, 201);
    }

    public function update(Request $request, $id)
    {
        $document = Document::find($id);

        if (!$document) {
            $data = [
                'message' => 'Document Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'file_name' => 'required|string',
            'file_path' => 'required|string',
            'file_type' => 'required|string',
            'file_size' => 'required|string',
            'client_type' => 'required|string',
            'client_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Validation Failed',
                'errors' => $validator->errors(),
                'status' => 422
            ];
            return response()->json($data, 422);
        }

        $document->name = $request->input('name');
        $document->description = $request->input('description');
        $document->file_name = $request->input('file_name');
        $document->file_path = $request->input('file_path');
        $document->file_type = $request->input('file_type');
        $document->file_size = $request->input('file_size');
        $document->client_type = $request->input('client_type');
        $document->client_id = $request->input('client_id');

        $document->save();

        $data = [
            'message' => 'Document Updated',
            'document' => $document,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function updatePartial(Request $request, $id)
    {
        $document = Document::find($id);

        if (!$document) {
            $data = [
                'message' => 'Document Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'string',
            'file_name' => 'string',
            'file_path' => 'string',
            'file_type' => 'string',
            'file_size' => 'string',
            'client_type' => 'string',
            'client_id' => 'integer',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Validation Failed',
                'errors' => $validator->errors(),
                'status' => 422
            ];
            return response()->json($data, 422);
        }

        if ($request->has('name')) {
            $document->name = $request->input('name');
        }
        if ($request->has('description')) {
            $document->description = $request->input('description');
        }
        if ($request->has('file_name')) {
            $document->file_name = $request->input('file_name');
        }
        if ($request->has('file_path')) {
            $document->file_path = $request->input('file_path');
        }
        if ($request->has('file_type')) {
            $document->file_type = $request->input('file_type');
        }
        if ($request->has('file_size')) {
            $document->file_size = $request->input('file_size');
        }
        if ($request->has('client_type')) {
            $document->client_type = $request->input('client_type');
        }
        if ($request->has('client_id')) {
            $document->client_id = $request->input('client_id');
        }

        $document->save();

        $data = [
            'message' => 'Document Updated',
            'document' => $document,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    public function destroy($id)
    {
        $document = Document::find($id);

        if (!$document) {
            $data = [
                'message' => 'Document Not Found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $document->delete();

        $data = [
            'message' => 'Document Deleted',
            'status' => 200
        ];

        return response()->json($data, 200);
    }
}
