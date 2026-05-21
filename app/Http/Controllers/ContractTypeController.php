<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ContractType;
use App\Http\Auth;
use App\Http\Requests\StoreContractTypeRequest;
use App\Http\Requests\UpdateContractTypeRequest;


class ContractTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$contract_types = ContractType::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $contract_types = $contract_types->get();
        } else {
            $contract_types = $contract_types->paginate();
        }

        $data = [
            'success' => true,
            'contract_types' => $contract_types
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
    public function store(StoreContractTypeRequest $request)
    {
        $validated = $request->validated();

        $contract_type = new ContractType;

        $contract_type->name = $validated['name'] ?? null;
		$contract_type->description = $validated['description'] ?? null;
		$contract_type->template_file_url = $validated['template_file_url'] ?? null;
		$contract_type->signature_img_url = $validated['signature_img_url'] ?? null;
		
        $contract_type->save();

        $data = [
            'success'       => true,
            'contract_type'   => $contract_type
        ];
        
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ContractType  $contract_type
     * @return \Illuminate\Http\Response
     */
    public function show(ContractType $contract_type)
    {
        $data = [
            'success' => true,
            'contract_type' => $contract_type
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ContractType  $contract_type
     * @return \Illuminate\Http\Response
     */
    public function edit(ContractType $contract_type)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ContractType  $contract_type
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateContractTypeRequest $request, ContractType $contract_type)
    {
        $validated = $request->validated();

        $contract_type->name = $validated['name'] ?? null;
		$contract_type->description = $validated['description'] ?? null;
		$contract_type->template_file_url = $validated['template_file_url'] ?? null;
		$contract_type->signature_img_url = $validated['signature_img_url'] ?? null;
		
        $contract_type->save();

        $data = [
            'success'       => true,
            'contract_type'   => $contract_type
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ContractType  $contract_type
     * @return \Illuminate\Http\Response
     */
    public function destroy(ContractType $contract_type)
    {   
        $contract_type->delete();

        $data = [
            'success' => true,
            'contract_type' => $contract_type
        ];

        return response()->json($data);
    }
}