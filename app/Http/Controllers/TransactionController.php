<?php

// app/Http/Controllers/TransactionController.php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Member;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // 1. Base Query with Eager Loading (Member)
        $query = Transaction::with('member')->orderBy('trans_date', 'desc')->orderBy('id', 'desc');

        // 2. Filter Logic
        $kategori = $request->kategori;
        $title_add = "";
        $active_tab = 'all';

        if ($kategori == 'simpanan') {
            $query->whereIn('type', ['saving_in', 'saving_out']);
            $title_add = "Simpanan";
            $active_tab = 'simpanan';
        } elseif ($kategori == 'pinjaman') {
            $query->whereIn('type', ['loan_out', 'loan_pay']);
            $title_add = "Pinjaman";
            $active_tab = 'pinjaman';
        } elseif ($kategori == 'kas') {
            $query->where('type', 'expense');
            $title_add = "Arus Kas";
            $active_tab = 'kas';
        }

        // 3. Pagination (10 per page)
        // appends($request->all()) ensures filters stay in URL when changing pages
        $transactions = $query->paginate(10)->appends($request->all());

        return view('laporan.index', compact('transactions', 'title_add', 'active_tab'));
    }
    public function edit($id)
{
    // Find transaction
    $transaction = Transaction::findOrFail($id);
    
    // Get Active Members for the Select2 dropdown
    $members = Member::where('status', 'Active')->orderBy('name', 'asc')->get();

    return view('transaksi.edit', compact('transaction', 'members'));
}

// 2. Process Update
public function update(Request $request, $id)
{
    $request->validate([
        'member_id' => 'required|exists:members,id',
        'trans_date' => 'required|date',
        'type' => 'required',
        'status' => 'required',
        'amount' => 'required|numeric|min:0',
        'description' => 'nullable|string',
    ]);

    $transaction = Transaction::findOrFail($id);
    
    $transaction->update([
        'member_id' => $request->member_id,
        'trans_date' => $request->trans_date,
        'type' => $request->type,
        'status' => $request->status,
        'amount' => $request->amount,
        'description' => $request->description,
    ]);

    return redirect()->route('laporan.index')->with('success', 'Data transaksi berhasil diperbarui.');
}
// 1. Show the "Add Transaction" Form (Admin Side)
public function create()
{
    // Get all active members for the dropdown
    $members = Member::where('status', 'Active')->orderBy('name', 'asc')->get();
    
    return view('transaksi.create', compact('members'));
}

// 2. Process the Insert (Equivalent to the INSERT logic in your file)
public function store(Request $request)
{
    // Validate
    $request->validate([
        'member_id' => 'required|exists:members,id',
        'type'      => 'required',
        'amount'    => 'required|numeric|min:1000',
        'trans_date'=> 'required|date',
        'description' => 'nullable|string'
    ]);

    // Create Transaction
    // Since this is the Admin Controller, we default status to 'approved'
    // (Or you can add a status field to the create form if admins need to create pending ones)
    Transaction::create([
        'member_id'   => $request->member_id,
        'type'        => $request->type,
        'amount'      => $request->amount,
        'trans_date'  => $request->trans_date,
        'description' => $request->description,
        'status'      => 'approved', // Auto-approve for Admins
        'created_by'  => Auth::id(), // Track who created it
    ]);

    return redirect()->route('laporan.index')->with('success', 'Transaksi berhasil ditambahkan!');
}
    public function destroy($id)
{
    // 1. Find the transaction or fail (404) if not found
    $transaction = Transaction::findOrFail($id);

    // 2. Delete it
    $transaction->delete();

    // 3. Redirect back with success message
    return redirect()->route('laporan.index')->with('success', 'Data transaksi berhasil dihapus.'); // Matches your "msg=deleted" logic
}
}