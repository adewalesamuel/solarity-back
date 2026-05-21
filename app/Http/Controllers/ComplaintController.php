<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Complaint;
use App\Http\Auth;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;


class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$complaints = Complaint::with(['user'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $complaints = $complaints->get();
        } else {
            $complaints = $complaints->paginate();
        }

        $data = [
            'success' => true,
            'complaints' => $complaints
        ];

        return response()->json($data);
    }
    
    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$complaints = Complaint::where('user_id', $auth_user->id)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $complaints = $complaints->get();
        } else {
            $complaints = $complaints->paginate();
        }

        $data = [
            'success' => true,
            'complaints' => $complaints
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
    public function store(StoreComplaintRequest $request)
    {
        $validated = $request->validated();

        $complaint = new Complaint;

        $complaint->description = $validated['description'] ?? null;
		$complaint->attachment_file_url = $validated['attachment_file_url'] ?? null;
		$complaint->severity = $validated['severity'] ?? 'medium';
		$complaint->user_id = $validated['user_id'] ?? null;
		
        $complaint->save();

        $data = [
            'success'       => true,
            'complaint'   => $complaint
        ];
        
        return response()->json($data);
    }

    public function user_store(StoreComplaintRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $complaint = new Complaint;

        $complaint->description = $validated['description'] ?? null;
		$complaint->attachment_file_url = $validated['attachment_file_url'] ?? null;
		$complaint->severity = $validated['severity'] ?? 'medium';
		$complaint->user_id = $validated['user_id'] ?? null;
		
        $complaint->user_id = $auth_user->id;

        $complaint->save();

        $data = [
            'success'       => true,
            'complaint'   => $complaint
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function show(Complaint $complaint)
    {
        $data = [
            'success' => true,
            'complaint' => $complaint
        ];

        return response()->json($data);
    } 

    public function user_show(Request $request, Complaint $complaint)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'complaint' => Complaint::where('id', $complaint->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function edit(Complaint $complaint)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateComplaintRequest $request, Complaint $complaint)
    {
        $validated = $request->validated();

        $complaint->description = $validated['description'] ?? null;
		$complaint->attachment_file_url = $validated['attachment_file_url'] ?? null;
		$complaint->severity = $validated['severity'] ?? 'medium';
		$complaint->user_id = $validated['user_id'] ?? null;
		
        $complaint->save();

        $data = [
            'success'       => true,
            'complaint'   => $complaint
        ];
        
        return response()->json($data);
    }

    public function user_update(UpdateComplaintRequest $request, Complaint $complaint)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $complaint = Complaint::where('id', $complaint->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $complaint->description = $validated['description'] ?? null;
		$complaint->attachment_file_url = $validated['attachment_file_url'] ?? null;
		$complaint->severity = $validated['severity'] ?? 'medium';
		$complaint->user_id = $validated['user_id'] ?? null;
		
        $complaint->user_id = $auth_user->id;

        $complaint->save();

        $data = [
            'success'       => true,
            'complaint'   => $complaint
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function destroy(Complaint $complaint)
    {   
        $complaint->delete();

        $data = [
            'success' => true,
            'complaint' => $complaint
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Complaint $complaint)
    {      
        $auth_user =  Auth::getUser($request, Auth::USER);
        $complaint = Complaint::where('id', $complaint->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $complaint->delete();

        $data = [
            'success' => true,
            'complaint' => $complaint
        ];

        return response()->json($data);
    }
}