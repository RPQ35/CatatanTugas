<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Symfony\Component\VarDumper\VarDumper;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        return view('welcome');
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
    public function show(Note $note)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // return $request->all();
        // 1. Validate the data

        if ($request->Id == null) {
            Note::create([
                'Title' => $request->Title,
                'Text' => $request->Text,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data updated successfully!'
            ], 200);
        }

        $request->validate([
            'Id'    => 'required|integer',
            'Title' => 'required|string|max:255',
            'Text'  => 'required|string',
        ]);

        // 2. Find the record
        $item = Note::findorfail($request->Id);

        if (!$item) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        // 3. Update and Save
        $item->Title = $request->Title;
        $item->Text = $request->Text;

        if ($item->save()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data updated successfully!'
            ], 200);
        } else {
            return response()->json(['message' => 'Update failed'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        //
    }
}
