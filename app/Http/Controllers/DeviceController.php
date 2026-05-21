<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Device;
use App\Http\Auth;
use App\Http\Requests\StoreDeviceRequest;
use App\Http\Requests\UpdateDeviceRequest;


class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$devices = Device::where('id', '>', -1)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $devices = $devices->get();
        } else {
            $devices = $devices->paginate();
        }

        $data = [
            'success' => true,
            'devices' => $devices
        ];

        return response()->json($data);
    }
    
    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$devices = Device::where('user_id', $auth_user->id)
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null || 
            $request->input('page') == '') {
            $devices = $devices->get();
        } else {
            $devices = $devices->paginate();
        }

        $data = [
            'success' => true,
            'devices' => $devices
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
    public function store(StoreDeviceRequest $request)
    {
        $validated = $request->validated();

        $device = new Device;

        $device->name = $validated['name'] ?? null;
		$device->device_id = $validated['device_id'] ?? null;
		$device->user_id = $validated['user_id'] ?? null;
		
        $device->save();

        $data = [
            'success'       => true,
            'device'   => $device
        ];
        
        return response()->json($data);
    }

    public function user_store(StoreDeviceRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $device = new Device;

        $device->name = $validated['name'] ?? null;
		$device->device_id = $validated['device_id'] ?? null;
		$device->user_id = $validated['user_id'] ?? null;
		
        $device->user_id = $auth_user->id;

        $device->save();

        $data = [
            'success'       => true,
            'device'   => $device
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Device  $device
     * @return \Illuminate\Http\Response
     */
    public function show(Device $device)
    {
        $data = [
            'success' => true,
            'device' => $device
        ];

        return response()->json($data);
    } 

    public function user_show(Request $request, Device $device)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'device' => Device::where('id', $device->id)
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Device  $device
     * @return \Illuminate\Http\Response
     */
    public function edit(Device $device)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Device  $device
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDeviceRequest $request, Device $device)
    {
        $validated = $request->validated();

        $device->name = $validated['name'] ?? null;
		$device->device_id = $validated['device_id'] ?? null;
		$device->user_id = $validated['user_id'] ?? null;
		
        $device->save();

        $data = [
            'success'       => true,
            'device'   => $device
        ];
        
        return response()->json($data);
    }

    public function user_update(UpdateDeviceRequest $request, Device $device)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $device = Device::where('id', $device->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $device->name = $validated['name'] ?? null;
		$device->device_id = $validated['device_id'] ?? null;
		$device->user_id = $validated['user_id'] ?? null;
		
        $device->user_id = $auth_user->id;

        $device->save();

        $data = [
            'success'       => true,
            'device'   => $device
        ];
        
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Device  $device
     * @return \Illuminate\Http\Response
     */
    public function destroy(Device $device)
    {   
        $device->delete();

        $data = [
            'success' => true,
            'device' => $device
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Device $device)
    {      
        $auth_user =  Auth::getUser($request, Auth::USER);
        $device = Device::where('id', $device->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $device->delete();

        $data = [
            'success' => true,
            'device' => $device
        ];

        return response()->json($data);
    }
}