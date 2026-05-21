<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Document;
use App\Http\Auth;
use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Jobs\MailNotificationJob;
use App\Notifications\DocumentAddNotification;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$documents = Document::with(['document_type', 'user'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $documents = $documents->get();
        } else {
            $documents = $documents->paginate();
        }

        $data = [
            'success' => true,
            'documents' => $documents
        ];

        return response()->json($data);
    }

    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$documents = Document::where('user_id', $auth_user->id)
        ->with(['document_type'])->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $documents = $documents->get();
        } else {
            $documents = $documents->paginate();
        }

        $data = [
            'success' => true,
            'documents' => $documents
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
    public function store(StoreDocumentRequest $request)
    {
        $validated = $request->validated();

        $document = new Document;

        $document->user_id = $validated['user_id'] ?? null;
		$document->document_type_id = $validated['document_type_id'] ?? null;
		$document->file_url = $validated['file_url'] ?? null;

        $document->save();

        MailNotificationJob::dispatchAfterResponse(
            $document->user,
            new DocumentAddNotification($document)
        );

        $data = [
            'success'       => true,
            'document'   => $document
        ];

        return response()->json($data);
    }

    public function user_store(StoreDocumentRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $document = new Document;

        $document->user_id = $validated['user_id'] ?? null;
		$document->document_type_id = $validated['document_type_id'] ?? null;
		$document->file_url = $validated['file_url'] ?? null;

        $document->user_id = $auth_user->id;

        $document->save();

        $data = [
            'success'       => true,
            'document'   => $document
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function show(Document $document)
    {
        $data = [
            'success' => true,
            'document' => $document
        ];

        return response()->json($data);
    }

    public function user_show(Request $request, Document $document)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'document' => Document::where('id', $document->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function edit(Document $document)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $validated = $request->validated();

        $document->user_id = $validated['user_id'] ?? null;
		$document->document_type_id = $validated['document_type_id'] ?? null;
		$document->file_url = $validated['file_url'] ?? null;

        $document->save();

        $data = [
            'success'       => true,
            'document'   => $document
        ];

        return response()->json($data);
    }

    public function user_update(UpdateDocumentRequest $request, Document $document)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $document = Document::where('id', $document->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $document->user_id = $validated['user_id'] ?? null;
		$document->document_type_id = $validated['document_type_id'] ?? null;
		$document->file_url = $validated['file_url'] ?? null;

        $document->user_id = $auth_user->id;

        $document->save();

        $data = [
            'success'       => true,
            'document'   => $document
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function destroy(Document $document)
    {
        $document->delete();

        $data = [
            'success' => true,
            'document' => $document
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Document $document)
    {
        $auth_user =  Auth::getUser($request, Auth::USER);
        $document = Document::where('id', $document->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $document->delete();

        $data = [
            'success' => true,
            'document' => $document
        ];

        return response()->json($data);
    }
}
