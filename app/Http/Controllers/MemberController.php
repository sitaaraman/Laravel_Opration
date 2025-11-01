<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
// use App\Models\Phone;

class MemberController extends Controller
{
    // public function index(){
        
    // }

    public function create()
    {
        return view('hasone.create');
    }

    // public function store(Request $request)
    // {
    //     $memberData = Member::create($request->all());
    //     // $memberData->phone()->create($request->all());
    //     $memberData->phone()->create(phone_number);


    //     if($request->expectsJson() || $request->is('api/*')){
    //         // $memberData = Member::create($request->all());
    //         return response()->json($memberData, 201);
    //     }

    //     return redirect()->route('member.create')->with('success', 'Created successfully!');
    // }

    public function store(Request $request)
    {
        // Validate first
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone_number' => 'required|string|max:15', // adjust column name
        ]);

        // Create member
        $member = Member::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Create phone (assuming hasOne relation in Member model)
        $member->phone()->create([
            'phone_number' => $validated['phone_number'],
        ]);

        // If API call
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($member->load('phone'), 201);
        }

        return redirect()->route('member.create')->with('success', 'Created successfully!');
    }

}
