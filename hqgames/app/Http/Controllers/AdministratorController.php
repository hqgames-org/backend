<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use Illuminate\Http\Request;

class AdministratorController extends Controller
{
    public function index()
    {
        $administrators = Administrator::orderBy('name')->get();
        return view('administrators.index', compact('administrators'));
    }

    public function create()
    {
        return view('administrators.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:administrators,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        Administrator::create($validated);

        return redirect()->route('administrators.index')
            ->with('success', 'Administrator created successfully.');
    }

    public function show(Administrator $administrator)
    {
        $administrator->load(['reviewBombings', 'reviews']);

        return view('administrators.show', compact('administrator'));
    }

    public function edit(Administrator $administrator)
    {
        return view('administrators.edit', compact('administrator'));
    }

    public function update(Request $request, Administrator $administrator)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:administrators,email,'.$administrator->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $administrator->update($validated);

        return redirect()->route('administrators.index')
            ->with('success', 'Administrator updated successfully.');
    }

    public function destroy(Administrator $administrator)
    {
        if ($administrator->reviewBombings()->exists() || $administrator->reviews()->exists()) {
            return redirect()->route('administrators.index')
                ->with('error', 'This administrator cannot be deleted because it has associated review bombings or reviews.');
        }

        $administrator->delete();

        return redirect()->route('administrators.index')
            ->with('success', 'Administrator deleted successfully.');
    }
}