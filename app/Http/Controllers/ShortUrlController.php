<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use App\Services\ShortUrlService;
use App\Http\Requests\StoreShortUrlRequest;
use Illuminate\Http\Request;

class ShortUrlController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('redirect');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $urls = ShortUrl::latest()->get();
        } elseif ($user->isAdmin()) {
            $urls = ShortUrl::where('company_id', $user->company_id)
                ->latest()
                ->get();
        } else {
            $urls = ShortUrl::where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('shorturls.index', compact('urls'));
    }

    public function store(StoreShortUrlRequest $request, ShortUrlService $service)
    {
        $service->createShortUrl(
            auth()->user(),
            $request->original_url
        );

        return redirect()
            ->route('shorturls.index')
            ->with('success', 'Short URL created successfully.');
    }

    public function redirect($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();
        return redirect()->away($shortUrl->original_url);
    }

}