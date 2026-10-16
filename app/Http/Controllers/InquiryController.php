<?php

namespace App\Http\Controllers;

use App\Mail\QuoteNotification;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function quote(): View
    {
        $products = Product::query()->where('is_active', true)->orderBy('name_tr')->get(['id', 'code', 'name_tr']);

        return view('inquiries.quote', compact('products'));
    }

    public function storeQuote(Request $request): RedirectResponse
    {
        $this->guardAgainstFlooding($request, 'quote');
        $data = $request->validate(['product_id' => ['nullable', 'integer', 'exists:products,id'], 'full_name' => ['required', 'string', 'max:255'], 'company' => ['nullable', 'string', 'max:255'], 'phone' => ['required', 'string', 'max:50'], 'email' => ['required', 'email', 'max:255'], 'country' => ['nullable', 'string', 'max:100'], 'city' => ['nullable', 'string', 'max:100'], 'quantity' => ['nullable', 'integer', 'min:1', 'max:9999'], 'message' => ['nullable', 'string', 'max:5000'], 'website' => ['nullable', 'max:0']]);
        unset($data['website']);
        $data['ip_address'] = $request->ip();
        $quoteId = DB::table('quotes')->insertGetId(array_merge($data, ['status' => 'new', 'created_at' => now(), 'updated_at' => now()]));
        $quote = DB::table('quotes')->find($quoteId);
        Mail::to(config('mail.quote_to'))->send(new QuoteNotification($quote));

        return back()->with('success', 'Talebiniz alındı. Teknik ekibimiz en kısa sürede size ulaşacaktır.');
    }

    public function contact(): View { return view('inquiries.contact'); }

    public function storeContact(Request $request): RedirectResponse
    {
        $this->guardAgainstFlooding($request, 'contact');
        $data = $request->validate(['full_name' => ['required', 'string', 'max:255'], 'company' => ['nullable', 'string', 'max:255'], 'phone' => ['nullable', 'string', 'max:50'], 'email' => ['required', 'email', 'max:255'], 'subject' => ['nullable', 'string', 'max:255'], 'message' => ['required', 'string', 'max:5000'], 'website' => ['nullable', 'max:0']]);
        unset($data['website']);
        DB::table('contact_messages')->insert(array_merge($data, ['is_read' => false, 'ip_address' => $request->ip(), 'created_at' => now(), 'updated_at' => now()]));

        return back()->with('success', 'Mesajınız alındı. En kısa sürede size dönüş yapacağız.');
    }

    private function guardAgainstFlooding(Request $request, string $form): void
    {
        $key = $form.':'.$request->ip();
        abort_if(RateLimiter::tooManyAttempts($key, 5), 429);
        RateLimiter::hit($key, 600);
    }
}
