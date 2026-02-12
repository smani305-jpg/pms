<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParkingController extends Controller
{

    public static function getParkingStats()
    {
        // Bike Slots
        $total_bike_slots = ParkingSlot::where('vehicle_type', 'bike')->count();
        $occupied_bike_slots = ParkingSlot::where('vehicle_type', 'bike')->where('is_occupied', true)->count();

        // Car Slots
        $total_car_slots = ParkingSlot::where('vehicle_type', 'car')->count();
        $occupied_car_slots = ParkingSlot::where('vehicle_type', 'car')->where('is_occupied', true)->count();

        // Truck Slots
        $total_truck_slots = ParkingSlot::where('vehicle_type', 'truck')->count();
        $occupied_truck_slots = ParkingSlot::where('vehicle_type', 'truck')->where('is_occupied', true)->count();
        // Available slots
        $available_bike_slots = $total_bike_slots - $occupied_bike_slots;
        $available_car_slots = $total_car_slots - $occupied_car_slots;
        $available_truck_slots = $total_truck_slots - $occupied_truck_slots;

        return compact(
            'total_bike_slots',
            'total_car_slots',
            'total_truck_slots',
            'occupied_bike_slots',
            'occupied_car_slots',
            'occupied_truck_slots',
            'available_bike_slots',
            'available_car_slots',
            'available_truck_slots'
        );
    }

    public function statuss()
    {
        return view('layouts.statuss', self::getParkingStats());
    }       

////////////////////////////
public function report()
  {
    return view('report');
  }
  ///////////////////////////
   public function select_slot(Request $request)
   {
       $type = $request->query('type', 'bike'); // Default to bike
       
       // Valid types only
       if (!in_array($type, ['bike', 'car', 'truck'])) {
           $type = 'bike';
       }

       $slots = \App\Models\ParkingSlot::where('vehicle_type', $type)->paginate(50);
       
       return view('select_slot', compact('slots', 'type'));
   }

   public function addparking(Request $request)
  {
    $selected_slot = $request->query('slot');
    $selected_type = $request->query('type');
    return view('add_parking', compact('selected_slot', 'selected_type'));
  }
////////////////////////
public function add_parking_record(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'required',
            'vehicle_number' => 'required',
            'slot_number' => 'required'
        ]);     

        // Check if vehicle is already parked
        $existing = Parking::where('vehicle_number', $request->input('vehicle_number'))
                        ->whereNull('exit_time')
                        ->first();
        
        if ($existing) {
             return redirect()->back()->with('error', 'Vehicle ' . $request->input('vehicle_number') . ' is already parked at Slot: ' . $existing->slot_number);
        }

        // Find the specific slot selected
        $slot = \App\Models\ParkingSlot::where('slot_number', $request->input('slot_number'))
                    ->first();

        if (!$slot) {
             return redirect()->back()->with('error', 'Invalid slot selected.');
        }

        if ($slot->is_occupied) {
            return redirect()->back()->with('error', 'Slot ' . $slot->slot_number . ' has just been occupied. Please select another.');
        }

        // Mark slot as occupied
        $slot->is_occupied = true;
        $slot->save();

        $add_parking = new Parking();
        $add_parking->vehicle_type = $request->input('vehicle_type');
        $add_parking->vehicle_number = $request->input('vehicle_number');
        $add_parking->slot_number = $slot->slot_number;
        $add_parking->entry_time = now();
        $add_parking->save();

        // Redirect to dashboard or parking list to avoid resubmission issues
        return redirect()->route('employee.dashboard')->with('status', 'Vehicle parked successfully! Slot: ' . $slot->slot_number);
    }
////////////////////////

public function parking_list()
  {
    $parkings = Parking::whereNull('exit_time')->orderBy('entry_time', 'desc')->paginate(10);
    return view('current_parking', compact('parkings'));
  }
  ////////////////////////
    public function exit_parking(Request $request)
    {
        if ($request->has('vehicle_number')) {
            $vehicle_number = $request->input('vehicle_number');
            $parking = Parking::where('vehicle_number', $vehicle_number)
                            ->whereNull('exit_time')
                            ->first();

            if ($parking) {
                // Calculate Fee Preview
                $exit_time = now();
                $entry_time = \Carbon\Carbon::parse($parking->entry_time);
                $duration_in_hours = $entry_time->floatDiffInHours($exit_time);
                
                // Format for display (2 decimal places)
                $total_hours = number_format($duration_in_hours, 2);
                
                // Fee Calculation (Round up to next hour, Minimum 1 hour)
                $billable_hours = ceil($duration_in_hours) ?: 1;

                $rate = match($parking->vehicle_type) {
                    'bike' => 10,
                    'car' => 50,
                    'truck' => 100,
                    default => 10,
                };
                $fee = $billable_hours * $rate;

                return view('exit_parking', compact('parking', 'total_hours', 'fee'));
            } else {
                return redirect()->route('exit_parking')->with('error', 'Vehicle not found or already exited.');
            }
        }
        return view('exit_parking');
    }
  ////////////////////////////////
    public function search_vehicle(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required',
        ]);

        $parking = Parking::where('vehicle_number', $request->input('vehicle_number'))
                        ->whereNull('exit_time')
                        ->first();

        if (!$parking) {
            return redirect()->back()->with('error', 'Vehicle not found or already exited.');
        }

        // Calculate Fee Preview
        $exit_time = now();
        $entry_time = \Carbon\Carbon::parse($parking->entry_time);
        $duration_in_hours = $entry_time->floatDiffInHours($exit_time);
        
        // Format for display (2 decimal places)
        $total_hours = number_format($duration_in_hours, 2);
        
        // Fee Calculation (Round up to next hour, Minimum 1 hour)
        $billable_hours = ceil($duration_in_hours) ?: 1;
        
        $rate = match($parking->vehicle_type) {
            'bike' => 10,
            'car' => 50,
            'truck' => 100,
            default => 10,
        };
        $fee = $billable_hours * $rate;

        return view('exit_parking', compact('parking', 'total_hours', 'fee'));
    }

    public function exit_parking_record(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required',
        ]);

        $parking = Parking::where('vehicle_number', $request->input('vehicle_number'))
                        ->whereNull('exit_time')
                        ->first();

        if (!$parking) {
            return redirect()->back()->with('error', 'Vehicle not found or already exited.');
        }

        // Calculate Fee
        $exit_time = now();
        $entry_time = \Carbon\Carbon::parse($parking->entry_time);
        $duration_in_hours = $entry_time->floatDiffInHours($exit_time);
        $total_hours = $duration_in_hours; // Save precise float to DB
        
        // Fee Calculation (Round up to next hour, Minimum 1 hour)
        $billable_hours = ceil($duration_in_hours) ?: 1;

        // Fee structure: Bike 10/hr, Car 50/hr, Truck 100/hr
        $rate = match($parking->vehicle_type) {
            'bike' => 10,
            'car' => 50,
            'truck' => 100,
            default => 10,
        };
        $fee = $billable_hours * $rate;

        // Update Parking Record
        $parking->exit_time = $exit_time;
        $parking->total_hours = $total_hours;
        $parking->fee = $fee;
        $parking->save();

        // Release Slot
        if ($parking->slot_number) {
            \App\Models\ParkingSlot::where('slot_number', $parking->slot_number)
                ->update(['is_occupied' => false]);
        }

        return redirect()->route('employee.dashboard')->with('status', 'Vehicle exited successfully. Fee: ₹ ' . $fee);
    }

    public function report_filter(Request $request) 
    {
        $query = Parking::query();

        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type', $request->input('vehicle_type'));
        }

        if ($request->filled('slot_number')) {
            $query->where('slot_number', 'like', '%' . $request->input('slot_number') . '%');
        }

        if ($request->filled('from_date')) {
            $query->whereDate('entry_time', '>=', $request->input('from_date'));
        }

        if ($request->filled('vehicle_number')) {
            $query->where('vehicle_number', 'like', '%' . $request->input('vehicle_number') . '%');
        }

        if ($request->filled('status')) {
            if ($request->input('status') == 'in') {
                $query->whereNull('exit_time');
            } elseif ($request->input('status') == 'out') {
                $query->whereNotNull('exit_time');
            }
        }

        if ($request->filled('to_date')) {
            $query->whereDate('entry_time', '<=', $request->input('to_date'));
        }

        // Clone query for total sum calculation before pagination
        $total_fee = (clone $query)->sum('fee');

        $reports = $query->orderBy('entry_time', 'desc')->paginate(10); // Pagination 10

        return view('report', compact('reports', 'total_fee'));
    }














    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Parking $parking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parking $parking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Parking $parking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parking $parking)
    {
        //
    }
}
