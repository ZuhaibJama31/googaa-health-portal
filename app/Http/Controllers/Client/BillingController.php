<?php 


namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $user         = Auth::user();
        $invoices     = $user->invoices()->orderByDesc('issued_at')->get();
        $outstanding  = $invoices->whereIn('status',['sent','overdue'])->sum('amount');
        $paidThisYear = $invoices->where('status','paid')
            ->filter(fn($i)=>$i->paid_at && $i->paid_at->year===now()->year)->sum('amount');
        $invoiceCount = $invoices->count();
        $activeProgram = $user->programs()->wherePivot('status','active')->first();
        return view('client.billing', compact('invoices','outstanding','paidThisYear','invoiceCount','activeProgram'));
    }
}
