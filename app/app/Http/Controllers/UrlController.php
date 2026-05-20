<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    // 1️⃣ تقصير الرابط
    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $shortCode = Str::random(6);

        $url = Url::create([
            'short_code'   => $shortCode,
            'original_url' => $request->url,
        ]);

        return response()->json([
            'short_url'    => url('/' . $shortCode),
            'original_url' => $url->original_url,
        ]);
    }

    // 2️⃣ الـ redirect
    public function redirect($shortCode)
    {
        // بنشوف Redis الأول
        $originalUrl = Cache::remember('url:' . $shortCode, 3600, function () use ($shortCode) {
            $url = Url::where('short_code', $shortCode)->firstOrFail();
            $url->increment('clicks');
            return $url->original_url;
        });

        return redirect($originalUrl);
    }

    // 3️⃣ إحصائيات الرابط
    public function stats($shortCode)
    {
        $url = Url::where('short_code', $shortCode)->firstOrFail();

        return response()->json([
            'short_code'   => $url->short_code,
            'original_url' => $url->original_url,
            'clicks'       => $url->clicks,
            'created_at'   => $url->created_at,
        ]);
    }
}
