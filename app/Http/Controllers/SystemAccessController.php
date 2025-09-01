<?php

namespace App\Http\Controllers;

use App\Models\EmployeeAuthorizedAirline;
use App\Models\EmployeeAuthorizedAirport;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SystemAccessController extends Controller
{

    public function saveAuthAirport(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'airport_id' => 'required',
            'employee_id' => 'required',
        ], [
            'airport_id.required' => 'The Airport  field is required.',
            'employee_id.required' => 'The Employee  is required.',
        ]);

        if ($validation->fails()) {
            $firstErrorMessage = $validation->errors()->first();
            Flasher::addError($firstErrorMessage);
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $validation->errors(),
            ]);
        }

        foreach ($request->airport_id as $id) {

            EmployeeAuthorizedAirport::updateOrCreate([
                'employee_id' => $request->employee_id,
                'airport_id' => $id,
            ]);
        }

        Flasher::addSuccess('Airport Authorized');
        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'errors' => $validation->errors(),
        ]);
    }

    public function EmployeeAuthAirportData(Request $request)
    {

        $records = EmployeeAuthorizedAirport::where('employee_id', $request->employee_id)->get();

        $data = $records->map(function ($item) {
            return [
                'iata' => $item->airport?->iata_code ?? '-',
                'icao' => $item->airport?->icao_code ?? '-',
                'action' => auth()->user()->can('Permissions System Access Authorized Airports Delete') ? '<button class="deleteBtn AuthAirportDeleteBtn rounded w-45px" data-id="' . $item->id . '">Delete</button>' : ''
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()

            ->rawColumns(['action'])
            ->make(true);
    }

    public function DeleteEmployeeAuthAirport(Request $request)
    {

        $data = EmployeeAuthorizedAirport::find($request->id);

        if ($data == null) {
            Flasher::addError("Record Not Found");
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
            ]);
        }

        $data->delete();

        Flasher::addSuccess("Airport Deleted");
        return response()->json([
            'status' => false,
            'flasher' => Flasher::render(),
        ]);
    }

    public function saveAuthAirline(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'airline_id' => 'required',
            'employee_id' => 'required',
        ], [
            'airline_id.required' => 'The Airline field is required.',
            'employee_id.required' => 'The Employee  is required.',
        ]);

        if ($validation->fails()) {
            $firstErrorMessage = $validation->errors()->first();
            Flasher::addError($firstErrorMessage);
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
                'errors' => $validation->errors(),
            ]);
        }

        foreach ($request->airline_id as $id) {

            EmployeeAuthorizedAirline::updateOrCreate([
                'employee_id' => $request->employee_id,
                'airline_id' => $id,
            ]);
        }

        Flasher::addSuccess('Airline Authorized');
        return response()->json([
            'status' => true,
            'flasher' => Flasher::render(),
            'errors' => $validation->errors(),
        ]);
    }

    public function EmployeeAuthAirlineData(Request $request)
    {

        $records = EmployeeAuthorizedAirline::where('employee_id', $request->employee_id)->get();

        $data = $records->map(function ($item) {
            return [
                'name' => $item->airline?->name ?? '-',
                'iata' => $item->airline?->iata ?? '-',
                'icao' => $item->airline?->icao ?? '-',
                'action' => auth()->user()->can('Permissions System Access Authorized Airlines Delete') ? '<button class="deleteBtn AuthAirlineDeleteBtn rounded w-45px" data-id="' . $item->id . '">Delete</button>' : ''
            ];
        });

        return datatables()->of($data)
            ->addIndexColumn()
            ->rawColumns(['action'])
            ->make(true);
    }

    public function DeleteEmployeeAuthAirline(Request $request)
    {

        $data = EmployeeAuthorizedAirline::find($request->id);

        if ($data == null) {
            Flasher::addError("Record Not Found");
            return response()->json([
                'status' => false,
                'flasher' => Flasher::render(),
            ]);
        }

        $data->delete();

        Flasher::addSuccess("Airline Deleted");
        return response()->json([
            'status' => false,
            'flasher' => Flasher::render(),
        ]);
    }
}
