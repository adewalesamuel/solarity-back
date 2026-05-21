<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\DocumentType;
use App\Http\Auth;
use App\Http\Requests\StoreDocumentTypeRequest;
use App\Http\Requests\UpdateDocumentTypeRequest;


class DocumentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$document_types = DocumentType::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $document_types = $document_types->get();
        } else {
            $document_types = $document_types->paginate();
        }

        $data = [
            'success' => true,
            'document_types' => $document_types
        ];

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDocumentTypeRequest $request)
    {
        $validated = $request->validated();

        $document_type = new DocumentType;

        $document_type->img_url = $validated['img_url'] ?? null;
		$document_type->description = $validated['description'] ?? null;
		$document_type->name = $validated['name'] ?? null;
		
        $document_type->save();

        $data = [
            'success'       => true,
            'document_type'   => $document_type
        ];
        
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DocumentType  $document_type
     * @return \Illuminate\Http\Response
     */
    public function show(DocumentType $document_type)
    {
        $data = [
            'success' => true,
            'document_type' => $document_type
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DocumentType  $document_type
     * @return \Illuminate\Http\Response
     */
    public function edit(DocumentType $document_type)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DocumentType  $document_type
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocumentTypeRequest $request, DocumentType $document_type)
    {
        $validated = $request->validated();

        $document_type->img_url = $validated['img_url'] ?? null;
		$document_type->description = $validated['description'] ?? null;
		$document_type->name = $validated['name'] ?? null;
		
        $document_type->save();

        $data = [
            'success'       => true,
            'document_type'   => $document_type
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DocumentType  $document_type
     * @return \Illuminate\Http\Response
     */
    public function destroy(DocumentType $document_type)
    {   
        $document_type->delete();

        $data = [
            'success' => true,
            'document_type' => $document_type
        ];

        return response()->json($data);
    }
}