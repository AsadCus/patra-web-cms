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
    /* ------------------------------- permission ------------------------------- */
    public function __construct(){
        $this->middleware('auth')->only(['index', 'create', 'show', 'edit', 'delete']);
        $this->middleware('permission:vehicle-index')->only('index');
        $this->middleware('permission:vehicle-create')->only('create');
        $this->middleware('permission:vehicle-show')->only('show');
        $this->middleware('permission:vehicle-edit')->only('edit');
        $this->middleware('permission:vehicle-delete')->only('delete');
    }

    /* ---------------------------------- index --------------------------------- */
    public function index(){
        $vehicles = Vehicle::where('status', 1)->latest()->get();
        return view('admin.pages.vehicles.index', compact(
            'vehicles',
        ));
    }

    /* --------------------------------- create --------------------------------- */
    public function create(){
        $vehicleTypes = Vehicle::select('vehicle_type')->groupBy('vehicle_type')->get();
        $models = Vehicle::select('model')->groupBy('model')->get();
        $brands = Vehicle::select('brand')->groupBy('brand')->get();
        return view('admin.pages.vehicles.create', compact(
            'vehicleTypes',
            'models',
            'brands',
        ));
    }

    /* ---------------------------------- store --------------------------------- */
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
            ]);

            /* ------------------------------- file upload ------------------------------ */
            $fileUpload = null;

            if ($request->hasFile('attachment')) {
                $fileUpload = FileUpload::create([
                    'name' => 'vehicle',
                    'table_ref' => 'vehicles',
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
    
            $array2 = [
                'name' => $request['name'],
                'vehicle_type' => $request['vehicle_type'],
                'production_year' => $request['production_year'],
                'model' => $request['model'],
                'brand' => $request['brand'],
                'number_plate' => $request['number_plate'],
                'file_upload_id' => optional($fileUpload)->id,
            ];
    
            Vehicle::create($array2);

            DB::commit();
    
            return redirect()->route('admin.vehicle.index')->with('success', 'The data has been successfully created. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* ---------------------------------- show ---------------------------------- */
    public function show($id){
        $vehicle = Vehicle::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.vehicles.show', compact(
            'vehicle',
        ));
    }

    /* ---------------------------------- edit ---------------------------------- */
    public function edit($id){
        $vehicleTypes = Vehicle::select('vehicle_type')->groupBy('vehicle_type')->get();
        $models = Vehicle::select('model')->groupBy('model')->get();
        $brands = Vehicle::select('brand')->groupBy('brand')->get();
        $vehicle = Vehicle::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
            $query->where('status', 1);
        }])->find($id);
        return view('admin.pages.vehicles.edit', compact(
            'vehicleTypes',
            'models',
            'brands',
            'vehicle',
        ));
    }

    /* --------------------------------- update --------------------------------- */
    public function update(Request $request, $id){
        try {
            DB::beginTransaction();
            $vehicle = Vehicle::with(['fileUpload', 'fileUpload.attachments' => function ($query) {
                $query->where('status', 1);
            }])->find($id);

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

            /* ------------------------------- file upload ------------------------------ */
            if ($vehicle->file_upload_id == null) {

                /* ---------------------------------- null ---------------------------------- */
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
                            'file_name' => $fileNameWithoutExtension . '.' . $fileExtension,
                            'file_path' => $filePath,
                            'file_hash' => $fileName,
                        ]);
                    }
                }

                $array = [
                    'file_upload_id' => optional($fileUpload)->id,
                ];

                $vehicle->update($array);

            } else {
                /* -------------------------------- not null -------------------------------- */
                $existFile = $vehicle->fileUpload->attachments->pluck('file_name')->toArray();
                $tmpNewFile = collect($request->file('attachment'));
                $newFile = $tmpNewFile->map(function ($el) {
                    return $el->getClientOriginalName();
                })->toArray();
                
                dd($existFile, $newFile);
                $hapusFile = array_diff($existFile,$newFile);
                $tambahFile = array_diff($newFile,$existFile);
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

                    /* ---------- compare preload attachment dengan request attachment ---------- */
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
                            'file_name' => $fileNameWithoutExtension . '.' . $fileExtension,
                            'file_path' => $filePath,
                            'file_hash' => $fileHash . '.' . $fileExtension,
                        ]);
                    }
                }

                $vehicle->update($array);
            }


            DB::commit();

            return redirect()->route('admin.vehicle.index')->with('success', 'The data has been successfully edited. This action was completed at ' . now());
        } catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        }
    }

    /* --------------------------------- destroy -------------------------------- */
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
