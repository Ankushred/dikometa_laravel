<?php

namespace App\Http\Controllers;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Member; // Important: Import your Member model here!
class MemberController extends Controller
{
    public function index(Request $request)
{
    // Search Logic
    $query = Member::query();

    if ($request->has('q') && $request->q != '') {
        $search = $request->q;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('id', 'like', "%{$search}%");
        });
    }

    // Fetch Data with Pagination
    $members = $query->orderBy('name', 'asc')->paginate(10); // 10 per page

    return view('anggota.index', compact('members'));
}
public function panel()
{
    // Ensure the user is authenticated and is a 'member'
    // (Middleware handles the redirect, but good to be safe)
    $my_id = session('user_id'); // We stored this in AuthController
    $username = session('username');

    // 1. Calculate Savings
    $save_in = Transaction::where('member_id', $my_id)->where('type', 'saving_in')->where('status', 'approved')->sum('amount');
    $save_out = Transaction::where('member_id', $my_id)->where('type', 'saving_out')->where('status', 'approved')->sum('amount');
    $my_savings = $save_in - $save_out;

    // 2. Calculate Loans
    $loan_taken = Transaction::where('member_id', $my_id)->where('type', 'loan_out')->where('status', 'approved')->sum('amount');
    $loan_paid = Transaction::where('member_id', $my_id)->where('type', 'loan_pay')->where('status', 'approved')->sum('amount');
    $my_loan = $loan_taken - $loan_paid;

    // 3. History
    $hist = Transaction::where('member_id', $my_id)->orderBy('id', 'desc')->limit(5)->get();

    return view('member_panel', compact('my_savings', 'my_loan', 'hist', 'username'));
}

// Handle New Request Submission
public function storeRequest(Request $request)
{
    $request->validate([
        'type' => 'required',
        'amount' => 'required|numeric|min:1000',
    ]);

    $my_id = session('user_id');

    Transaction::create([
        'member_id' => $my_id,
        'type' => $request->type,
        'amount' => $request->amount,
        'trans_date' => now(),
        'status' => 'pending',
        'created_by' => $my_id, // Assuming 'created_by' column exists
    ]);

    return redirect()->route('member.panel')->with('success', 'Permintaan berhasil dikirim! Mohon tunggu konfirmasi Admin.');
}
    public function show($id)
{
    $member = Member::findOrFail($id);

    // Financial Calculations
    $save_in = Transaction::where('member_id', $id)->where('type', 'saving_in')->where('status', 'approved')->sum('amount');
    $save_out = Transaction::where('member_id', $id)->where('type', 'saving_out')->where('status', 'approved')->sum('amount');
    $total_savings = $save_in - $save_out;

    $loan_out = Transaction::where('member_id', $id)->where('type', 'loan_out')->where('status', 'approved')->sum('amount');
    $loan_pay = Transaction::where('member_id', $id)->where('type', 'loan_pay')->where('status', 'approved')->sum('amount');
    $current_loan = $loan_out - $loan_pay;

    // History
    $history = Transaction::where('member_id', $id)->orderBy('trans_date', 'desc')->limit(5)->get();

    return view('anggota.detail', compact('member', 'total_savings', 'current_loan', 'history'));
}

// Handle Status Toggle (Active/Inactive)
public function toggleStatus($id)
{
    $member = Member::findOrFail($id);
    $member->status = ($member->status == 'Active') ? 'Inactive' : 'Active';
    $member->save();

    return redirect()->route('anggota.show', $id)->with('success', 'Status keanggotaan berhasil diperbarui!');
}

// Handle Login Credentials Update
public function updateLogin(Request $request, $id)
{
    $member = Member::findOrFail($id);

    if (!empty($member->username)) {
        return redirect()->back()->with('error', 'Keamanan: Akun ini sudah memiliki akses login.');
    }

    $request->validate([
        'username' => 'required|unique:members,username,' . $id,
        'password' => 'required|min:6',
    ]);

    $member->update([
        'username' => $request->username,
        'password' => md5($request->password), // Consider using Hash::make() in Laravel for better security
    ]);

    return redirect()->route('anggota.show', $id)->with('success', 'Akses login berhasil dibuat!');
}
// In app/Http/Controllers/MemberController.php

// 1. Show the Create Form
public function create()
{
    return view('anggota.create');
}

// 2. Store the New Member
public function store(Request $request)
{
    // Validate inputs
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
    ]);

    // Create Member
    // Note: We don't set username/password here, so they will be NULL by default.
    // The 'status' column defaults to 'Active' in your database migration.
    Member::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
        'joined_date' => now(), // Sets today's date
        'status' => 'Active',
    ]);

    return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan!');
}

}