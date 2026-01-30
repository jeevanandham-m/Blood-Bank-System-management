<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AssignAdminController extends Controller
{
    /**
     * Disply a form to create a new resource
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a new resource
     */
    public function store(StoreAdminRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::transaction(function () use ($validated) {
                $admin = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ]);

                $admin->assignRole('admin');
            });

            return back()->with('success', 'Admin created successfully.');
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Admin Not Created, try again.');
        }
    }
}
