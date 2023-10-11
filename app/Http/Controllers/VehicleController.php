<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Attachment;
use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VehicleController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:vehicle-index')->only('index');
        $this->middleware('permission:vehicle-create')->only('create');
        $this->middleware('permission:vehicle-show')->only('show');
        $this->middleware('permission:vehicle-edit')->only('edit');
        $this->middleware('permission:vehicle-delete')->only('delete');
    }

    public function index(){
        $vehicles = Vehicle::where('status', 1)->latest()->get();
        return view('admin.pages.vehicles.index', compact(
            'vehicles',
        ));
    }

    public function create(){
        return view('admin.pages.vehicles.create');
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();

            $request->validate([
                'name' => 'required',
                'vehicle_type' => 'required',
                'production_year' => 'required',
                'model' => 'required',
                'brand' => 'required',
                'number_plate' => 'required',
                'attachment' => 'required',
            ]);

            if ($request->has('attachment')) {
                $array = [
                    'name' => 'vehicle',
                    'table_ref' => 'vehicles',
                    'pk_ref' => 'id',
                ];
            
                $fileUpload = FileUpload::create($array);
            
                foreach ($request->file('attachment') as $attachment) {
                    $originalFileName = $attachment->getClientOriginalName();
                    
                    $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
                    
                    $fileName = date('YmdHis') . '-' . $originalFileName;
                    $publicPath = public_path('attachments/vehicles/');
                    $filePath = url('/attachments/vehicles/');
                    
                    $fileHash = hash('sha256', $fileNameWithoutExtension);
                    $fileExtension = $attachment->getClientOriginalExtension();
                    $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                    Attachment::create([
                        'file_upload_id' => $fileUpload->id,
                        'file_name' => $fileName,
                        'file_path' => $filePath,
                        'file_hash' => $fileHash . '.' . $fileExtension,
                    ]);
                }
            }
    
            $array2 = [
                'name' => $request['name'],
                'vehicle_type' => $request['vehicle_type'],
                'production_year' => $request['production_year'],
                'model' => $request['model'],
                'brand' => $request['brand'],
                'number_plate' => $request['number_plate'],
                'file_upload_id' => $fileUpload->id,
            ];
    
            Vehicle::create($array2);

            DB::commit();
    
            return redirect()->route('admin.vehicle.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function show($id){
        $vehicle = Vehicle::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.vehicles.show', compact(
            'vehicle',
        ));
    }

    public function edit($id){
        $vehicle = Vehicle::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.vehicles.edit', compact(
            'vehicle',
        ));
    }

    public function update(Request $request, $id){
        try {
            DB::beginTransaction();
            $vehicle = Vehicle::with('fileUpload', 'fileUpload.attachments')->find($id);

            $request->validate([
                'name' => 'required',
                'vehicle_type' => 'required',
                'production_year' => 'required',
                'model' => 'required',
                'brand' => 'required',
                'number_plate' => 'required',
            ]);

            $array = [
                'name' => $request['name'],
                'vehicle_type' => $request['vehicle_type'],
                'production_year' => $request['production_year'],
                'model' => $request['model'],
                'brand' => $request['brand'],
                'number_plate' => $request['number_plate'],
            ];

            if ($vehicle->file_upload_id == null) {
                $fileUpload = null;

                if ($request->hasFile('attachment')) {
                    $fileUpload = FileUpload::create([
                        'name' => 'vehicle',
                        'table_ref' => 'users',
                        'pk_ref' => 'id',
                    ]);
            
                    foreach ($request->file('attachment') as $attachment) {
                        $fileNameWithoutExtension = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                        $fileExtension = $attachment->getClientOriginalExtension();
                        $fileHash = hash('sha256', $fileNameWithoutExtension);
                        $fileName = date('YmdHis') . '-' . $fileHash . '.' . $fileExtension;
                        $publicPath = public_path('attachments/vehicles/');
                        $filePath = url('/attachments/vehicles/');
                        $attachment->move($publicPath, $fileName);
            
                        Attachment::create([
                            'file_upload_id' => $fileUpload->id,
                            'file_name' => $fileName,
                            'file_path' => $filePath,
                            'file_hash' => $fileName,
                        ]);
                    }
                }

                $array = [
                    'file_upload_id' => optional($fileUpload)->id,
                ];

            } else {
                if ($request->has('preloaded')) {
                    $preloadedArray = $request->input('preloaded');
                
                    $vehiclePreloadedArray = $vehicle->fileUpload->attachments->pluck('id')->toArray();
                
                    $divArrays = array_diff($vehiclePreloadedArray, $preloadedArray);
                    foreach($divArrays as $divArray){
                        Attachment::find($divArray)->update([
                            'status' => 0,
                        ]);
                    }
                }
    
                if($request->has('attachment')){
                    foreach ($request->file('attachment') as $attachment) {
                        $originalFileName = $attachment->getClientOriginalName();
                        
                        $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME);
                        
                        $fileName = date('YmdHis') . '-' . $originalFileName;
                        $publicPath = public_path('attachments/vehicles/');
                        $filePath = url('/attachments/vehicles/');
                        
                        $fileHash = hash('sha256', $fileNameWithoutExtension);
                        $fileExtension = $attachment->getClientOriginalExtension();
                        $attachment->move($publicPath, $fileHash . '.' . $fileExtension);
                        Attachment::create([
                            'file_upload_id' => $vehicle->fileUpload->id,
                            'file_name' => $fileName,
                            'file_path' => $filePath,
                            'file_hash' => $fileHash . '.' . $fileExtension,
                        ]);
                    }
                }
            }

            $vehicle->update($array);

            DB::commit();

            return redirect()->route('admin.vehicle.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    public function destroy($id){
        try {
            $vehicle = Vehicle::find($id);
    
            $vehicle->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.vehicle.index')->with('success', 'The data has been successfully deleted. This action was completed at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
