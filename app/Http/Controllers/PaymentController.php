<?php
namespace App\Http\Controllers;

use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request) { return PaymentResource::collection(Payment::where('order_id',$request->query('order_id'))->latest()->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['order_id'=>'required|exists:orders,id','method'=>'required|in:cod,bank_transfer,ewallet,card','transaction_reference'=>'nullable|string|unique:payments,transaction_reference','amount'=>'required|numeric|min:0','status'=>'sometimes|in:pending,paid,failed,refunded','paid_at'=>'nullable|date']); return (new PaymentResource(Payment::create($data)))->response()->setStatusCode(201); }
    public function show(Payment $payment) { return new PaymentResource($payment); }
    public function update(Request $request, Payment $payment) { $payment->update($request->validate(['status'=>'required|in:pending,paid,failed,refunded','transaction_reference'=>'nullable|string|unique:payments,transaction_reference,'.$payment->id,'paid_at'=>'nullable|date'])); return new PaymentResource($payment->refresh()); }
    public function destroy(Payment $payment) { $payment->delete(); return response()->noContent(); }
}
