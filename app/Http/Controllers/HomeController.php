<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        // Data grafik 1: jumlah karyawan per posisi
        $positions = Position::withCount('employees')->get();

        // Data grafik 2: jumlah karyawan per kelompok umur
        $ageLabels = ['20-29', '30-39', '40-50'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => $ageLabels,
            'ageCounts' => $ageCounts,
        ]);
    }
}
