<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Contract;
use App\Http\Auth;
use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\ContractType;
use App\Repository\ContractRepostory;
use App\Solarity\Solarity;
use Illuminate\Support\Facades\DB;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$contracts = Contract::with(['contract_type', 'signature', 'user'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $contracts = $contracts->get();
        } else {
            $contracts = $contracts->paginate();
        }

        $data = [
            'success' => true,
            'contracts' => $contracts
        ];

        return response()->json($data);
    }

    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$contracts = Contract::where('user_id', $auth_user->id)
        ->with(['contract_type', 'signature'])->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $contracts = $contracts->get();
        } else {
            $contracts = $contracts->paginate();
        }

        $data = [
            'success' => true,
            'contracts' => $contracts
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
    public function store(StoreContractRequest $request)
    {
        $validated = $request->validated();

        $contract = ContractRepostory::store($validated);

        $data = [
            'success'       => true,
            'contract'   => $contract
        ];

        return response()->json($data);
    }

    public function user_store(StoreContractRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        try {
            $validated = $request->validated();
            $validated['user_id'] = $auth_user->id;

            $contract_type = ContractType::where('name',
            Solarity::SOLARITY_PLUS_CONTRACT_NAME)->firstOrFail();

            $validated['contract_type_id'] = $contract_type->id;

            $contract = ContractRepostory::store($validated, $request);
        } catch (\Throwable $th) {
            throw $th;
        }

        $data = [
            'success'       => true,
            'contract'   => $contract
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function show(Contract $contract)
    {
        $contract->contract_type;
        $contract->signing;

        $data = [
            'success' => true,
            'contract' => $contract
        ];

        return response()->json($data);
    }

    public function user_show(Request $request, Contract $contract)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'contract' => Contract::where('id', $contract->id)
            ->with(['contract_type', 'signature'])
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function edit(Contract $contract)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateContractRequest $request, Contract $contract)
    {
        $validated = $request->validated();

        $contract->contract_type_id = $validated['contract_type_id'] ?? null;
		$contract->user_id = $validated['user_id'] ?? null;
		$contract->file_url = $validated['file_url'] ?? null;
		$contract->is_signed = $validated['is_signed'] ?? false;

        $contract->save();

        $data = [
            'success'       => true,
            'contract'   => $contract
        ];

        return response()->json($data);
    }

    public function user_update(UpdateContractRequest $request, Contract $contract)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $contract = Contract::where('id', $contract->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $contract->contract_type_id = $validated['contract_type_id'] ?? null;
		$contract->user_id = $validated['user_id'] ?? null;
		$contract->file_url = $validated['file_url'] ?? null;
		$contract->is_signed = $validated['is_signed'] ?? false;

        $contract->user_id = $auth_user->id;

        $contract->save();

        $data = [
            'success'       => true,
            'contract'   => $contract
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contract $contract)
    {
        $contract->delete();

        $data = [
            'success' => true,
            'contract' => $contract
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Contract $contract)
    {
        $auth_user =  Auth::getUser($request, Auth::USER);
        $contract = Contract::where('id', $contract->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $contract->delete();

        $data = [
            'success' => true,
            'contract' => $contract
        ];

        return response()->json($data);
    }
}
