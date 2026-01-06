<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session; // Add this

class DashboardController extends Controller
{
    public function index()
    {
        // Check for reset success message
        $reset_success = Session::get('reset_success');
        Session::forget('reset_success');

        // Check if admin is logged in
        $is_admin = Session::get('admin_logged_in', false);

        // Get daily amount
        $daily_amount = 5;
        $daily_amount_record = DB::table('daily_amount')->latest()->first();
        if ($daily_amount_record) {
            $daily_amount = $daily_amount_record->amount;
        }

        // Check and perform daily reset
        $today = date('Y-m-d');

        // Try different possible column names
        $last_reset = DB::table('settings')->where('setting_key', 'last_reset_date')->value('value') ?? '';

        if ($today !== $last_reset) {
            // Reset all members' is_paid_today status
            DB::table('members')->update(['is_paid_today' => false]);
            
            // Update the last reset date
            DB::table('settings')->updateOrInsert(
                ['setting_key' => 'last_reset_date'],
                ['value' => $today]
            );
        }

        // Get all members
        $members = Member::orderBy('total_paid', 'desc')->get();

        // Calculate total collected balance
        $total_balance = $members->sum('total_paid');

        // Calculate total expected (members * daily amount)
        $total_expected = $members->count() * $daily_amount;

        return view('dashboard.index', compact(
            'is_admin', 
            'daily_amount', 
            'members', 
            'total_balance', 
            'total_expected',
            'reset_success'
        ));
    }

    public function about()
    {
        // Check if admin is logged in
        $is_admin = Session::get('admin_logged_in', false);
        return view('dashboard.about', compact('is_admin'));
    }
}