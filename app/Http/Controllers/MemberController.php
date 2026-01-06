<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session; // Use the correct session facade

class MemberController extends Controller
{
    public function create()
    {
        // Check if admin is logged in using the correct session facade
        $is_admin = Session::get('admin_logged_in', false);
        return view('dashboard.add-member', compact('is_admin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:members,name',
        ]);

        Member::create([
            'name' => $request->name,
            'total_paid' => 0,
        ]);

        return redirect()->route('dashboard')->with('success', 'Member added successfully');
    }

    public function edit()
    {
        // Check if admin is logged in using the correct session facade
        $is_admin = Session::get('admin_logged_in', false);
        $members = Member::all();
        return view('dashboard.update-status', compact('is_admin', 'members'));
    }

    public function update(Request $request)
    {
        $member = Member::findOrFail($request->member_id);

        if ($request->action === 'delete') {
            $member->delete();
            return redirect()->route('dashboard')->with('success', 'Member deleted successfully');
        }

        if ($request->action === 'deduct') {
            $deduction_amount = floatval($request->deduction_amount);
            if ($deduction_amount > 0) {
                $member->total_paid = max(0, $member->total_paid - $deduction_amount);
                $member->save();
                return redirect()->route('dashboard')->with('success', 'Deduction applied successfully');
            }
            return redirect()->back()->withErrors(['deduction_amount' => 'Please enter a valid deduction amount']);
        }

        // Update payment status
        $is_paid = $request->action === 'paid';
        $member->is_paid_today = $is_paid;
        $member->latest_payment_date = $is_paid ? now()->toDateString() : null;
        $member->save();

        if ($is_paid) {
            // Update total paid - using DB facade
            $daily_amount = 5;
            $daily_amount_record = DB::table('daily_amount')->latest()->first();
            if ($daily_amount_record) {
                $daily_amount = $daily_amount_record->amount;
            }
            
            $member->total_paid += $daily_amount;
            $member->save();
        }

        return redirect()->route('dashboard')->with('success', 'Status updated successfully');
    }
}