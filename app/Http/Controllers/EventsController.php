<?php

namespace App\Http\Controllers;

use App\Models\Events;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Psy\Readline\Hoa\Event;

class EventsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Events::get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $validator =  Validator::make($data, [
            'title' => 'required',
            'description' => 'required',
            'user_id' => 'required',
            'event_date' => 'required',
        ]);


        if ($validator->fails()) {

            return response()->json($validator->errors(), 422);
        }

        $user_id=Auth::user()->id;
        // create events
        $data = $request->all();
        $data['user_id']=$user_id;
        $create_event = Events::create($data);
        if ($create_event) {
            return response()->json([
            'success' => true,
            'message' => 'Event created successfully.',
            'data' => $create_event,
        ], 200);
        } else {
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
