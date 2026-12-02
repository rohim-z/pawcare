<?php

namespace App\Http\Controllers;

use App\Models\CareSchedule;
use App\Models\Expense;
use App\Models\Pet;
use App\Models\WeightLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $pets = Pet::where('user_id',$userId)->orderBy('name')->get();
        $petIds =$pets->pluck('id');

        // Berat terbaru tiap hewan
        $latestWeights = [];
        foreach ($pets as$pet) {
            $latestLog = WeightLog::where('pet_id',$pet->id)
                ->orderBy('recorded_date', 'desc')
                ->orderBy('id', 'desc')
                ->first();
            $latestWeights[$pet->id] =$latestLog ? $latestLog->weight :$pet->weight;
        }

        // Jadwal mendatang (belum selesai)
        $upcomingSchedules = CareSchedule::with('pet')
            ->whereIn('pet_id', $petIds)
            ->where('status', '!=', 'completed')
            ->whereDate('scheduled_date', '>=', today())
            ->orderBy('scheduled_date', 'asc')
            ->get();

        $nextVaccine = $upcomingSchedules->first(function ($item) {
            $cat = strtolower($item->category ?? '');
            $title = strtolower($item->title ?? '');
            return str_contains($cat, 'vaksin') || str_contains($title, 'vaksin');
        });

        $nextGrooming = $upcomingSchedules->first(function ($item) {
            $cat = strtolower($item->category ?? '');
            $title = strtolower($item->title ?? '');
            return str_contains($cat, 'grooming') || str_contains($title, 'grooming');
        });

        // Jadwal minggu ini
        $startOfWeek = now()->startOfWeek();$endOfWeek = now()->endOfWeek();

        $thisWeekSchedules = CareSchedule::whereIn('pet_id',$petIds)
            ->whereBetween('scheduled_date', [$startOfWeek->toDateString(),$endOfWeek->toDateString()])
            ->get();

        $thisWeekCompletedCount =$thisWeekSchedules->where('status', 'completed')->count();

        // Pengingat & jadwal terdekat
        $reminderSchedules = CareSchedule::with('pet')
            ->whereIn('pet_id', $petIds)
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END ASC")
            ->orderBy('scheduled_date', 'asc')
            ->take(5)
            ->get();

        // Kalender bulan ini
        $thisMonthSchedules = CareSchedule::whereIn('pet_id',$petIds)
            ->whereYear('scheduled_date', now()->year)
            ->whereMonth('scheduled_date', now()->month)
            ->get();

        $scheduledDays =$thisMonthSchedules
            ->map(fn ($item) => (int)$item->scheduled_date->day)
            ->unique()
            ->values()
            ->toArray();

        // Data grafik berat badan semua hewan (bertumpuk gaya Growth)
        $allWeightLogs = WeightLog::whereIn('pet_id',$petIds)
            ->orderBy('recorded_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $allDates =$allWeightLogs
            ->map(fn ($log) =>$log->recorded_date->format('Y-m-d'))
            ->unique()
            ->values();

        $weightLabels =$allDates
            ->map(fn ($dateStr) => Carbon::parse($dateStr)->translatedFormat('d M Y'))
            ->toArray();

        $palette = [
            ['border' => '#163832', 'fill' => 'rgba(142, 182, 155, 0.30)'],
            ['border' => '#2E6F5E', 'fill' => 'rgba(46, 111, 94, 0.18)'],
            ['border' => '#051F20', 'fill' => 'rgba(5, 31, 32, 0.14)'],
            ['border' => '#5C8D76', 'fill' => 'rgba(92, 141, 118, 0.22)'],
            ['border' => '#8EB69B', 'fill' => 'rgba(142, 182, 155, 0.25)'],
        ];

        $weightDatasets = [];
        foreach ($pets as$index => $pet) {$petLogs = $allWeightLogs->where('pet_id',$pet->id)->values();

            if ($petLogs->isNotEmpty()) {
                $logsByDate =$petLogs->keyBy(fn ($log) =>$log->recorded_date->format('Y-m-d'));
                $series =$allDates->map(function ($dateStr) use ($logsByDate) {
                    return isset($logsByDate[$dateStr]) ? (float) $logsByDate[$dateStr]->weight : null;
                })->toArray();

                $style = $palette[$index % count($palette)];$weightDatasets[] = [
                    'label' => $pet->name,
                    'data' => $series,
                    'borderColor' => $style['border'],
                    'backgroundColor' => $style['fill'],
                    'borderWidth' => 3,
                    'pointBackgroundColor' => $style['border'],
                    'pointBorderColor' => '#FFFFFF',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 5,
                    'pointHoverRadius' => 7,
                    'fill' => true,
                    'tension' => 0.35,
                    'spanGaps' => true,
                ];
            }
        }

        // Pengeluaran bulan ini
        $monthExpenses = Expense::whereIn('pet_id', $petIds)
            ->whereYear('expense_date', now()->year)
            ->whereMonth('expense_date', now()->month)
            ->get();

        $monthlyExpense = $monthExpenses->sum('amount');
        $monthlyExpenseCount = $monthExpenses->count();

        $defaultCategories = ['Pakan', 'Medis & Vaksin', 'Grooming', 'Mainan & Aksesoris', 'Lainnya'];
        $allCategories = collect($defaultCategories)
            ->merge($monthExpenses->pluck('category')->filter())
            ->unique()
            ->values();

        $expenseByCategory = $allCategories->map(function ($cat) use ($monthExpenses, $monthlyExpense) {
            $amount = $monthExpenses->where('category', $cat)->sum('amount');
            return [
                'category' => $cat,
                'amount' => $amount,
                'percentage' => $monthlyExpense > 0 ? round(($amount / $monthlyExpense) * 100) : 0,
            ];
        });

        return view('dashboard', compact(
            'pets',
            'latestWeights',
            'nextVaccine',
            'nextGrooming',
            'thisWeekSchedules',
            'thisWeekCompletedCount',
            'reminderSchedules',
            'thisMonthSchedules',
            'scheduledDays',
            'weightLabels',
            'weightDatasets',
            'monthlyExpense',
            'monthlyExpenseCount',
            'expenseByCategory'
        ));
    }
}