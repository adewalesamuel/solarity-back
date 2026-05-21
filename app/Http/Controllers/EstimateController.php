<?php
namespace App\Http\Controllers;

use App\Http\Requests\SendEstimateRequest;
use Illuminate\Http\Request;
use App\Models\Estimate;
use App\Http\Requests\StoreEstimateRequest;
use App\Http\Requests\UpdateEstimateRequest;
use App\Jobs\MailNotificationJob;
use App\Notifications\NewEstimateNotification;
use App\Solarity\EstimateStatus;

class EstimateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$estimates = Estimate::with(['user'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $estimates = $estimates->get();
        } else {
            $estimates = $estimates->paginate();
        }

        $data = [
            'success' => true,
            'estimates' => $estimates
        ];

        return response()->json($data);
    }

    public function user_index(Request $request)
    {
        $auth_user = $request->user();
    	$estimates = Estimate::where('user_id', $auth_user->id)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $estimates = $estimates->get();
        } else {
            $estimates = $estimates->paginate();
        }

        $data = [
            'success' => true,
            'estimates' => $estimates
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
    public function store(StoreEstimateRequest $request)
    {
        $validated = $request->validated();

        $estimate = new Estimate;

        $estimate->number = $validated['number'] ?? null;
		$estimate->subject = $validated['subject'] ?? null;
		$estimate->date = $validated['date'] ?? null;
		$estimate->footer = $validated['footer'] ?? null;
		$estimate->amount = $validated['amount'] ?? null;
		$estimate->description = $validated['description'] ?? null;
		$estimate->status = $validated['status'] ?? EstimateStatus::DRAFT;
		$estimate->user_id = $validated['user_id'] ?? null;
		$estimate->admin_id = $validated['admin_id'] ?? null;

        $estimate->save();

        $data = [
            'success'       => true,
            'estimate'   => $estimate
        ];

        return response()->json($data);
    }

    public function user_store(StoreEstimateRequest $request)
    {
        $auth_user = $request->user();
        $validated = $request->validated();

        $estimate = new Estimate;

        $estimate->number = $validated['number'] ?? null;
		$estimate->subject = $validated['subject'] ?? null;
		$estimate->date = $validated['date'] ?? null;
		$estimate->footer = $validated['footer'] ?? null;
		$estimate->amount = $validated['amount'] ?? null;
		$estimate->description = $validated['description'] ?? null;
		$estimate->status = $validated['status'] ?? EstimateStatus::DRAFT;
		$estimate->user_id = $validated['user_id'] ?? null;
		$estimate->admin_id = $validated['admin_id'] ?? null;

        $estimate->user_id = $auth_user->id;

        $estimate->save();

        $data = [
            'success'       => true,
            'estimate'   => $estimate
        ];

        return response()->json($data);
    }

    public function mail_send(SendEstimateRequest $request) {
        $validated = $request->validated();
        $estimate = Estimate::findOrFail($validated['estimate_id']);
        $user = $estimate->user;

        $estimate->status = EstimateStatus::SENT;
        $estimate->save();

        MailNotificationJob::dispatchAfterResponse(
            $user,
            new NewEstimateNotification($user, $estimate),
        );

        $data = ['success' => true];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Estimate  $estimate
     * @return \Illuminate\Http\Response
     */
    public function show(Estimate $estimate)
    {
        $data = [
            'success' => true,
            'estimate' => $estimate
        ];

        return response()->json($data);
    }

    public function preview(Estimate  $estimate) {
        $user = $estimate->user;
        return (new NewEstimateNotification($user, $estimate))->toMail($user);
    }

    public function user_show(Request $request, Estimate $estimate)
    {
        $auth_user = $request->user();

        $data = [
            'success' => true,
            'estimate' => Estimate::where('id', $estimate->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Estimate  $estimate
     * @return \Illuminate\Http\Response
     */
    public function edit(Estimate $estimate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Estimate  $estimate
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEstimateRequest $request, Estimate $estimate)
    {
        $validated = $request->validated();

        $estimate->number = $validated['number'] ?? null;
		$estimate->subject = $validated['subject'] ?? null;
		$estimate->date = $validated['date'] ?? null;
		$estimate->footer = $validated['footer'] ?? null;
		$estimate->amount = $validated['amount'] ?? null;
		$estimate->description = $validated['description'] ?? null;
		$estimate->status = $validated['status'] ?? EstimateStatus::DRAFT;
		$estimate->user_id = $validated['user_id'] ?? null;
		$estimate->admin_id = $validated['admin_id'] ?? null;

        $estimate->save();

        $data = [
            'success'       => true,
            'estimate'   => $estimate
        ];

        return response()->json($data);
    }

    public function user_update(UpdateEstimateRequest $request, Estimate $estimate)
    {
        $auth_user = $request->user();
        $validated = $request->validated();
        $estimate = Estimate::where('id', $estimate->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $estimate->number = $validated['number'] ?? null;
		$estimate->subject = $validated['subject'] ?? null;
		$estimate->date = $validated['date'] ?? null;
		$estimate->footer = $validated['footer'] ?? null;
		$estimate->amount = $validated['amount'] ?? null;
		$estimate->description = $validated['description'] ?? null;
		$estimate->status = $validated['status'] ?? EstimateStatus::DRAFT;
		$estimate->user_id = $validated['user_id'] ?? null;
		$estimate->admin_id = $validated['admin_id'] ?? null;

        $estimate->user_id = $auth_user->id;

        $estimate->save();

        $data = [
            'success'       => true,
            'estimate'   => $estimate
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Estimate  $estimate
     * @return \Illuminate\Http\Response
     */
    public function destroy(Estimate $estimate)
    {
        $estimate->delete();

        $data = [
            'success' => true,
            'estimate' => $estimate
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Estimate $estimate)
    {
        $auth_user =  $request->user();
        $estimate = Estimate::where('id', $estimate->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $estimate->delete();

        $data = [
            'success' => true,
            'estimate' => $estimate
        ];

        return response()->json($data);
    }
}
