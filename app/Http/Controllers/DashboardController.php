<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaction; // We will create this model next
use App\Models\User;        // Default Laravel User model

class DashboardController extends Controller
{
    public function index()
    {
        // 0. Notifications
        $pending_count = Transaction::where('status', 'pending')->count();

        // 1. Calculate Savings (Simpanan)
        $save_in = Transaction::where('type', 'saving_in')->where('status', 'approved')->sum('amount');
        $save_out = Transaction::where('type', 'saving_out')->where('status', 'approved')->sum('amount');
        $total_savings = $save_in - $save_out;

        // 2. Calculate Loans (Pinjaman)
        $total_loan_count = Transaction::where('type', 'loan_out')->where('status', 'approved')->count();
        $loan_out_total = Transaction::where('type', 'loan_out')->where('status', 'approved')->sum('amount');
        $total_borrowers = Transaction::where('type', 'loan_out')->where('status', 'approved')->distinct('member_id')->count('member_id');

        // 3. Calculate Company Cash (Kas Koperasi)
        $loan_pay = Transaction::where('type', 'loan_pay')->where('status', 'approved')->sum('amount');
        $expense = Transaction::where('type', 'expense')->where('status', 'approved')->sum('amount');

        $total_income = $save_in + $loan_pay;
        $total_expense = $save_out + $loan_out_total + $expense;
        $kas_balance = $total_income - $total_expense;

        // 4. Counts
        $total_members = Member::where('status', 'Active')->count();
        $total_users = User::where('status', 'Active')->count();

        return view('dashboard.index', compact(
            'pending_count', 
            'total_savings', 
            'total_loan_count', 
            'loan_out_total', 
            'total_borrowers', 
            'kas_balance', 
            'total_members', 
            'total_users'
        ));
    }    public function approval()
    {
        // Fetch only pending transactions, ordered by date
        // 'member' refers to the relationship we will define in the Model next
        $pendingTransactions = Transaction::with('member')
                                          ->where('status', 'pending')
                                          ->orderBy('trans_date', 'asc')
                                          ->get();

        return view('admin.approval', compact('pendingTransactions'));
    }

    // 2. Process the Approval (Approve/Reject)
    public function processApproval($id, $action)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Determine status based on action string
        $status = ($action == 'ok') ? 'approved' : 'rejected';
        
        $transaction->update(['status' => $status]);

        return redirect()->route('admin.approval')->with('success', 'Status transaksi berhasil diperbarui!');
    }
}