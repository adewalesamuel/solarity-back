<?php
namespace App\Http\Controllers;

use App\Brevo\Brevo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Contact;
use App\Http\Auth;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Jobs\AdminMailNotificationJob;
use App\Notifications\NewContactNotification;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$contacts = Contact::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $contacts = $contacts->get();
        } else {
            $contacts = $contacts->paginate();
        }

        $data = [
            'success' => true,
            'contacts' => $contacts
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
    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();

        $contact = new Contact;

        $contact->name = $validated['name'] ?? null;
		$contact->email = $validated['email'] ?? null;
		$contact->phone_number = $validated['phone_number'] ?? null;
		$contact->type = $validated['type'] ?? 'lead';
		$contact->address = $validated['address'] ?? null;
		$contact->city_id = $validated['city_id'] ?? null;

        $contact->save();

        if (isset($validated['message'])) {
            AdminMailNotificationJob::dispatchAfterResponse(
                new NewContactNotification($validated)
            );
        }

        try {
            $brevo = new Brevo();
            $brevo->createContact(
                $validated['email'],
                [
                    'NOM' => $validated['name'] ?? '',
                    'SMS' => $validated['phone_number'] ?? ''
                ],
                $validated['brevo_type']
            );
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
        }

        $data = [
            'success'       => true,
            'contact'   => $contact
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function show(Contact $contact)
    {
        $data = [
            'success' => true,
            'contact' => $contact
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $validated = $request->validated();

        $contact->name = $validated['name'] ?? null;
		$contact->email = $validated['email'] ?? null;
		$contact->phone_number = $validated['phone_number'] ?? null;
		$contact->type = $validated['type'] ?? 'lead';
		$contact->address = $validated['address'] ?? null;
		$contact->city_id = $validated['city_id'] ?? null;

        $contact->save();

        $data = [
            'success'       => true,
            'contact'   => $contact
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        $data = [
            'success' => true,
            'contact' => $contact
        ];

        return response()->json($data);
    }
}
