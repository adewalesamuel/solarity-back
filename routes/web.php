<?php

use App\Http\Controllers\EstimateController;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);
    if (!File::exists($path)) abort(404);
    return response()->file($path);
});

Route::get('/storage/signed_documents/{filename}', function ($filename) {
    $path = storage_path('app/public/signed_documents/' . $filename);
    if (!File::exists($path)) abort(404);
    return response()->file($path);
});

Route::get('contracts/{contract}/signature', function(Request $request, Contract $contract) {
    $data = [
        'contract' => $contract,
        'clearName' => 'Effacer',
        'submitName' => 'Valider'
    ];

    return view('signature', $data);
});

Route::get('signature/success', function(Request $request) {
    $signature = DB::table('signatures')->where('uuid', $request->uuid)->first();

    if (!$signature) abort(404, 'signature not found');

    $contract = Contract::findOrFail($signature->model_id);
    $contract->sign();

    return 'Signature effectuée avec success';
})->name('signature:success');

Route::any('estimates/{estimate}/preview', [EstimateController::class, 'preview']);

$base_domain = config('app.base_domain');
$front_domain = config('app.front_domain') . ".$base_domain";
$back_domain = config('app.back_domain') . ".$base_domain";

Route::domain($back_domain)->group(function() {
    Route::get('{any}', function() {
        return view('admin');
    })->where('any', '(.*)?');
});

Route::domain($front_domain)->group(function() {
    Route::get('{any}', function() {
        return view('user');
    })->where('any', '(.*)?');
});


Route::get('{any}', function() {
    return view('site');
})->where('any', '(.*)?');
