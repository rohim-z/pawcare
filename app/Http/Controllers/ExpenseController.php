<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();
        $petIds = $pets->pluck('id');

        $selectedPetId = $request->pet_id;
        $selectedCategory = $request->category;

        $baseQuery = Expense::with('pet')->whereIn('pet_id', $petIds);

        if ($selectedPetId) {
            $baseQuery->where('pet_id', $selectedPetId);
        }

        // statistik & kategori
        $allFilteredByPet = (clone $baseQuery)->get();
        $totalExpense = $allFilteredByPet->sum('amount');
        $thisMonthExpense = $allFilteredByPet
            ->filter(fn ($item) => $item->expense_date->isCurrentMonth() && $item->expense_date->isCurrentYear())
            ->sum('amount');

        $categories = ['Pakan', 'Medis & Vaksin', 'Grooming', 'Perlengkapan', 'Lainnya'];

        $categoryColors = [
            'Pakan'          => '#051F20',
            'Medis & Vaksin' => '#163832',
            'Grooming'       => '#235347',
            'Perlengkapan'   => '#4D7C6F',
            'Lainnya'        => '#8EB69B',
        ];

        $categoryBreakdown = collect($categories)
            ->map(function ($cat) use ($allFilteredByPet, $totalExpense, $categoryColors) {
                $sum = $allFilteredByPet->where('category', $cat)->sum('amount');
                $percentage = $totalExpense > 0 ? round(($sum / $totalExpense) * 100) : 0;

                return [
                    'category'   => $cat,
                    'amount'     => $sum,
                    'percentage' => $percentage,
                    'color'      => $categoryColors[$cat] ?? '#163832',
                ];
            })
            ->filter(fn ($item) => $item['amount'] > 0)
            ->sortByDesc('amount')
            ->values();

        // filter kategori
        if ($selectedCategory) {
            $baseQuery->where('category', $selectedCategory);
        }

        $expenses = $baseQuery
            ->orderBy('expense_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $groupedExpenses = $expenses->groupBy(function ($item) {
            return $item->expense_date->translatedFormat('F Y');
        });

        return view('expenses.index', compact(
            'pets',
            'expenses',
            'groupedExpenses',
            'selectedPetId',
            'selectedCategory',
            'categories',
            'totalExpense',
            'thisMonthExpense',
            'categoryBreakdown'
        ));
    }

    public function create(Request $request)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();

        if ($pets->isEmpty()) {
            return redirect()->route('pets.create')
                ->with('success', 'Tambahkan hewan peliharaan terlebih dahulu sebelum mencatat pengeluaran.');
        }

        $categories = ['Pakan', 'Medis & Vaksin', 'Grooming', 'Perlengkapan', 'Lainnya'];

        return view('expenses.create', compact('pets', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        Pet::where('user_id', Auth::id())->findOrFail($validated['pet_id']);

        $validated['user_id'] = Auth::id();

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Catatan pengeluaran berhasil ditambahkan.');
    }

    public function edit(Expense $expense)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();
        abort_unless($pets->contains('id', $expense->pet_id), 403);

        $categories = ['Pakan', 'Medis & Vaksin', 'Grooming', 'Perlengkapan', 'Lainnya'];

        return view('expenses.edit', compact('expense', 'pets', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $pets = Pet::where('user_id', Auth::id())->orderBy('name')->get();
        abort_unless($pets->contains('id', $expense->pet_id), 403);

        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        Pet::where('user_id', Auth::id())->findOrFail($validated['pet_id']);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Catatan pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        $pets = Pet::where('user_id', Auth::id())->pluck('id');
        abort_unless($pets->contains($expense->pet_id), 403);

        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Catatan pengeluaran berhasil dihapus.');
    }
}