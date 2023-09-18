<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Attachment;
use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VehicleController extends Controller
{
    public function index(){
        $vehicles = Vehicle::where('status', 1)->latest()->paginate(10);
        return view('admin.pages.vehicles.index', compact(
            'vehicles',
        ));
    }

    public function create(){
        return view('admin.pages.vehicles.create');
    }

    public function store(Request $request){
        try {
            $request->validate([
                'name' => 'required',
                'vehicle_type' => 'required',
                'production_year' => 'required',
                'model' => 'required',
                'brand' => 'required',
                'number_plate' => 'required',
            ]);

            $array = [
                'name' => 'vehicle',
                'table_ref' => 'vehicles',
                'pk_ref' => 'id',
            ];
    
            $fileUpload = FileUpload::create($array);

            if ($request->has('attachment')) {
                $attachments = $request->file('attachment');
            
                foreach ($attachments as $attachment) {
                    $attachmentName = date('YmdHis') . '-' . $attachment->getClientOriginalName();
                    $attachmentPath = 'attachments/vehicles/';
            
                    $attachment->move(public_path($attachmentPath), $attachmentName);
                    $filePath = env('APP_URL') . '/' . $attachmentPath . $attachmentName;
            
                    if (file_exists(public_path($attachmentPath . $attachmentName))) {
                        Attachment::create([
                            'file_upload_id' => $fileUpload->id,
                            'file_name' => $attachmentName,
                            'file_path' => $filePath,
                            'file_hash' => hash_file('sha256', public_path($attachmentPath . $attachmentName)),
                        ]);
                    }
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
    
            return redirect()->route('admin.vehicle.index')->with('success', 'Data has been created successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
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
            $vehicle = Vehicle::find($id);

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

            $vehicle->update($array);

            return redirect()->route('admin.vehicle.index')->with('success', 'Data has been edited successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }

    public function destroy($id){
        try {
            $vehicle = Vehicle::find($id);
    
            $vehicle->update([
                'status' => 0,
            ]);
    
            return redirect()->route('admin.vehicle.index')->with('error', 'Data has been deleted successfully at ' . now());
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
