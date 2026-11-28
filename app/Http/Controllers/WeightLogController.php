<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\WeightLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeightLogController extends Controller
{
    public function index(Request $request)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();

        $selectedPetId = $request->pet_id ?? $pets->first()?->id;
        $selectedPet = $pets->firstWhere('id', $selectedPetId);

        $logs = collect();
        $chartLabels = [];
        $chartData = [];

        if ($selectedPet) {
            $chronologicalLogs = WeightLog::where('pet_id', $selectedPet->id)
                ->orderBy('recorded_date', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            foreach ($chronologicalLogs as $item) {
                $chartLabels[] = $item->recorded_date->translatedFormat('d M Y');
                $chartData[] = (float) $item->weight;
            }

            $logs = $chronologicalLogs->sortByDesc(function ($item) {
                return $item->recorded_date->format('Y-m-d') . '-' . str_pad($item->id, 6, '0', STR_PAD_LEFT);
            })->values();
        }

        return view('weight_logs.index', compact(
            'pets',
            'selectedPet',
            'logs',
            'chartLabels',
            'chartData'
        ));
    }

    public function create(Request $request)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();

        if ($pets->isEmpty()) {
            return redirect()->route('pets.create')
                ->with('success', 'Tambahkan hewan peliharaan terlebih dahulu sebelum mencatat berat badan.');
        }

        return view('weight_logs.create', compact('pets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'weight' => 'required|numeric|min:0.01|max:500',
            'recorded_date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $pet = Pet::where('user_id', Auth::id())->findOrFail($validated['pet_id']);

        WeightLog::create($validated);

        return redirect()->route('weight-logs.index', ['pet_id' => $pet->id])
            ->with('success', 'Log berat badan berhasil ditambahkan.');
    }

    public function edit(WeightLog $weightLog)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();

        abort_unless($pets->contains('id', $weightLog->pet_id), 403);

        return view('weight_logs.edit', compact('weightLog', 'pets'));
    }

    public function update(Request $request, WeightLog $weightLog)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();
        abort_unless($pets->contains('id', $weightLog->pet_id), 403);

        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'weight' => 'required|numeric|min:0.01|max:500',
            'recorded_date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $newPet = Pet::where('user_id', Auth::id())->findOrFail($validated['pet_id']);

        $weightLog->update($validated);

        return redirect()->route('weight-logs.index', ['pet_id' => $newPet->id])
            ->with('success', 'Log berat badan berhasil diperbarui.');
    }

    public function destroy(WeightLog $weightLog)
    {
        $pet = Pet::where('user_id', Auth::id())->findOrFail($weightLog->pet_id);

        $weightLog->delete();

        return redirect()->route('weight-logs.index', ['pet_id' => $pet->id])
            ->with('success', 'Log berat badan berhasil dihapus.');
    }
}