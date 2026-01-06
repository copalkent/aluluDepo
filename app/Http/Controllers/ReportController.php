<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session; // Add this

class ReportController extends Controller
{
    public function index()
    {
        // Check if admin is logged in
        $is_admin = Session::get('admin_logged_in', false);

        // Get daily amount
        $daily_amount = 5;
        $daily_amount_record = DB::table('daily_amount')->latest()->first();
        if ($daily_amount_record) {
            $daily_amount = $daily_amount_record->amount;
        }

        // Get all members
        $members = Member::orderBy('total_paid', 'desc')->get();

        // Calculate statistics
        $total_members = $members->count();
        $paid_today = $members->where('is_paid_today', true)->count();
        $unpaid_today = $total_members - $paid_today;
        $total_collected = $members->sum('total_paid');

        $total_expected = $total_members * $daily_amount;
        $collection_rate = $total_members > 0 ? ($paid_today / $total_members) * 100 : 0;

        // Get top 5 contributors
        $top_contributors = $members->take(5);

        // Get members who haven't paid today
        $unpaid_members = $members->where('is_paid_today', false);

        return view('dashboard.reports', compact(
            'is_admin',
            'total_members',
            'paid_today',
            'unpaid_today',
            'total_collected',
            'total_expected',
            'collection_rate',
            'top_contributors',
            'unpaid_members',
            'daily_amount'
        ));
    }
}