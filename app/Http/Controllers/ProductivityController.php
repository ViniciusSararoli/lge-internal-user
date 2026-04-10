<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Productivity;
use Illuminate\Support\Facades\DB;

class ProductivityController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('line');

        $query = Productivity::select('product_line', DB::raw('SUM(produced) as produced'), DB::raw('SUM(defects) as defects'))
            ->groupBy('product_line');

        if ($filter) {
            $query->where('product_line', $filter);
        }

        $rows = $query->get();

        $lines = Productivity::select('product_line')->distinct()->pluck('product_line');

        $data = $rows->map(function ($r) {
            $produced = (int) $r->produced;
            $defects = (int) $r->defects;
            $efficiency = $produced > 0 ? round((($produced - $defects) / $produced) * 100, 2) : 0;
            return [
                'product_line' => $r->product_line,
                'produced' => $produced,
                'defects' => $defects,
                'efficiency' => $efficiency,
            ];
        });

        return view('dashboard', [
            'data' => $data,
            'lines' => $lines,
            'selected' => $filter,
        ]);
    }
}
