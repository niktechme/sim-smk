<?php

namespace App\Http\Controllers\StudentBilling;

use App\Http\Controllers\Controller;
use App\Models\StudentBill;
use App\Models\StudentGuardian;
use App\Models\StudentPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function __invoke(Request $request, int $payment): View
    {
        $payment = StudentPayment::withoutGlobalScope('school')
            ->with(['bill', 'school'])
            ->findOrFail($payment);

        $bill = StudentBill::withoutGlobalScope('school')
            ->with(['student', 'feeType'])
            ->findOrFail($payment->student_bill_id);

        $payment->setRelation('bill', $bill);

        $user = $request->user();

        $canAccess = $user instanceof User && (
            $user->isSuperAdminPlatform()
            || $user->schools()->whereKey($payment->school_id)->exists()
            || StudentGuardian::query()
                ->where('user_id', $user->getKey())
                ->where('student_id', $bill->student_id)
                ->exists()
        );

        abort_unless($canAccess, 403);

        return view('keuangan.kuitansi', ['payment' => $payment]);
    }
}
