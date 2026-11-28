<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Car;
use App\Models\Contact;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function storeContact(StoreContactRequest $request)
    {
        Contact::create($request->validated());

        return back()->with('success', 'تم إرسال رسالتك بنجاح!');
    }

    public function sitemap()
    {
        $cars = Car::where('status', 'available')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $xml .= '<url><loc>' . e(url('/')) . '</loc><priority>1.0</priority></url>';
        $xml .= '<url><loc>' . e(route('cars.index')) . '</loc><priority>0.9</priority></url>';
        $xml .= '<url><loc>' . e(route('about')) . '</loc><priority>0.7</priority></url>';
        $xml .= '<url><loc>' . e(route('contact')) . '</loc><priority>0.7</priority></url>';

        foreach ($cars as $car) {
            $xml .= '<url>';
            $xml .= '<loc>' . e(route('cars.show', $car->slug)) . '</loc>';
            $xml .= '<lastmod>' . $car->updated_at->toAtomString() . '</lastmod>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
