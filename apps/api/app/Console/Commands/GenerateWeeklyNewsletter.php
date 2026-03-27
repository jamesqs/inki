<?php

namespace App\Console\Commands;

use App\Jobs\DispatchNewsletterJob;
use App\Models\Estate;
use App\Models\Newsletter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class GenerateWeeklyNewsletter extends Command
{
    protected $signature = 'newsletters:generate-weekly {--send : Automatically send after generation}';
    protected $description = 'Generate weekly digest newsletter with new and featured properties';

    public function handle(): int
    {
        $this->info('Generating weekly newsletter...');

        // Get new listings from the past week
        $newListings = Estate::where('created_at', '>=', now()->subWeek())
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Get featured/promoted estates
        $featuredListings = Estate::where('is_featured', true)
            ->where('status', 'active')
            ->orderByDesc('featured_until')
            ->limit(5)
            ->get();

        if ($newListings->isEmpty() && $featuredListings->isEmpty()) {
            $this->warn('No new or featured listings found. Skipping newsletter generation.');
            return self::SUCCESS;
        }

        // Generate HTML content
        $content = $this->generateContent($newListings, $featuredListings);

        // Create newsletter
        $newsletter = Newsletter::create([
            'title' => 'Heti ingatlan összefoglaló - ' . now()->format('Y. m. d.'),
            'subject' => 'Heti ingatlan ajánlatok - ' . now()->format('Y. W.') . '. hét',
            'content' => $content,
            'type' => 'weekly',
            'status' => $this->option('send') ? 'scheduled' : 'draft',
            'scheduled_at' => $this->option('send') ? now() : null,
            'created_by' => 1, // System user
        ]);

        $this->info("Newsletter created: {$newsletter->title}");

        if ($this->option('send')) {
            $this->info('Dispatching newsletter...');
            DispatchNewsletterJob::dispatch($newsletter)->onQueue('newsletters');
        }

        return self::SUCCESS;
    }

    protected function generateContent($newListings, $featuredListings): string
    {
        $baseUrl = config('app.frontend_url', 'https://inki.hu');

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2563eb; color: white; padding: 30px; text-align: center; }
        .section { margin: 30px 0; }
        .section-title { font-size: 20px; color: #1e40af; border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 20px; }
        .listing { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .listing-title { font-size: 16px; font-weight: bold; color: #1e293b; margin-bottom: 5px; }
        .listing-location { color: #64748b; font-size: 14px; }
        .listing-price { color: #059669; font-weight: bold; font-size: 18px; margin-top: 10px; }
        .btn { display: inline-block; background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; color: #94a3b8; font-size: 12px; margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Heti Ingatlan Összefoglaló</h1>
            <p>A legfrissebb ajánlatok az Inki.hu-ról</p>
        </div>
HTML;

        if ($featuredListings->isNotEmpty()) {
            $html .= '<div class="section"><h2 class="section-title">Kiemelt ingatlanok</h2>';
            foreach ($featuredListings as $estate) {
                $html .= $this->renderListing($estate, $baseUrl);
            }
            $html .= '</div>';
        }

        if ($newListings->isNotEmpty()) {
            $html .= '<div class="section"><h2 class="section-title">Új hirdetések</h2>';
            foreach ($newListings as $estate) {
                $html .= $this->renderListing($estate, $baseUrl);
            }
            $html .= '</div>';
        }

        $html .= <<<HTML
        <div style="text-align: center; margin: 30px 0;">
            <a href="{$baseUrl}/ingatlanok" class="btn">Összes ingatlan megtekintése</a>
        </div>

        <div class="footer">
            <p>Ezt a levelet azért kaptad, mert feliratkoztál az Inki.hu heti hírlevelére.</p>
            <p><a href="{{unsubscribe_url}}">Leiratkozás</a></p>
        </div>
    </div>
</body>
</html>
HTML;

        return $html;
    }

    protected function renderListing(Estate $estate, string $baseUrl): string
    {
        $price = number_format($estate->price, 0, ',', ' ') . ' Ft';
        $location = $estate->location?->name ?? 'N/A';
        $url = "{$baseUrl}/ingatlan/{$estate->slug}";

        return <<<HTML
<div class="listing">
    <div class="listing-title">{$estate->title}</div>
    <div class="listing-location">{$location}</div>
    <div class="listing-price">{$price}</div>
    <a href="{$url}" style="color: #2563eb; font-size: 14px;">Részletek →</a>
</div>
HTML;
    }
}
