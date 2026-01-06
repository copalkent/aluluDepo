<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SettingsController extends Controller
{
    public function index()
    {
        $is_admin = Session::get('admin_logged_in', false);

        // Get daily amount
        $daily_amount = 5;
        $daily_amount_record = DB::table('daily_amount')->latest()->first();
        if ($daily_amount_record) {
            $daily_amount = $daily_amount_record->amount;
        }

        $total_members = Member::count();

        return view('dashboard.settings', compact(
            'is_admin',
            'daily_amount',
            'total_members'
        ));
    }

    public function update(Request $request)
    {
        // Only validate daily_amount when updating the daily amount
        if ($request->has('update_daily_amount')) {
            $request->validate([
                'daily_amount' => 'required|numeric|min:0.01',
            ]);
        }

        // Handle daily amount update
        if ($request->has('update_daily_amount')) {
            DB::table('daily_amount')->insert(['amount' => $request->daily_amount]);
            return redirect()->back()->with('success', "Daily amount updated successfully to ₱" . number_format($request->daily_amount, 2));
        }

        // Handle manual daily reset
        if ($request->has('manual_reset')) {
            DB::table('members')->update(['is_paid_today' => false]);
            
            $today = date('Y-m-d');
            DB::table('settings')->updateOrInsert(
                ['setting_key' => 'last_reset_date'],
                ['value' => $today]
            );

            return redirect()->back()->with('success', "Daily reset completed successfully. All payment statuses have been cleared.");
        }

        // Handle delete all members
        if ($request->has('delete_all_members')) {
            $confirmation = $request->confirm_delete;
            
            if ($confirmation === 'DELETE ALL') {
                DB::table('members')->truncate();
                return redirect()->back()->with('success', "All members have been deleted successfully");
            } else {
                return redirect()->back()->withErrors(['confirm_delete' => "Confirmation text did not match. Members were not deleted."]);
            }
        }

        return redirect()->back();
    }
}