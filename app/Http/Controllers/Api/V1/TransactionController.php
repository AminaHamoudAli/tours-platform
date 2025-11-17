<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\User;
use App\Http\Resources\TransactionResource;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    // قائمة كل المعاملات
    public function index()
    {
        $transactions = Transaction::with(['user', 'payment'])->get();
        return TransactionResource::collection($transactions);
    }

    // عرض معاملة محددة
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'payment']);
        return new TransactionResource($transaction);
    }

    // إنشاء معاملة جديدة
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'payment_id' => ['nullable', 'exists:payments,id'],
            'amount' => ['required', 'numeric'],
            'type' => ['required', Rule::in(['debit', 'credit'])],
            'status' => ['required', Rule::in(['pending', 'completed'])],
        ]);

        $transaction = Transaction::create($data);
        return new TransactionResource($transaction);
    }

    // تحديث معاملة
    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'amount' => ['nullable', 'numeric'],
            'type' => ['nullable', Rule::in(['debit', 'credit'])],
            'status' => ['nullable', Rule::in(['pending', 'completed'])],
        ]);

        $transaction->update($data);
        return new TransactionResource($transaction);
    }

    // حذف معاملة
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(['message' => 'Transaction deleted successfully.']);
    }

    // جلب المعاملات الخاصة بدفع محدد
    public function indexByPayment(Payment $payment)
    {
        $transactions = $payment->transactions()->with('user')->get();
        return TransactionResource::collection($transactions);
    }

    // جلب المعاملات الخاصة بمستخدم محدد
    public function indexByUser(User $user)
    {
        $transactions = $user->transactions()->with('payment')->get();
        return TransactionResource::collection($transactions);
    }
}
