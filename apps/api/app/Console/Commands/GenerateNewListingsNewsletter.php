<?php

namespace App\Console\Commands;

use App\Jobs\DispatchNewsletterJob;
use App\Models\Estate;
use App\Models\Newsletter;
use Illuminate\Console\Command;

class GenerateNewListingsNewsletter extends Command
{
    protected $signature = 'newsletters:generate-new-listings
                            {--hours=24 : Hours to look back for new listings}
                            {--send : Automatically send after generation}';
    protected $description = 'Generate newsletter with new property listings';

    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $this->info("Generating new listings newsletter (last {$hours} hours)...");

        $newListings = Estate::where('created_at', '>=', now()->subHours($hours))
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        if ($newListings->isEmpty()) {
            $this->warn('No new listings found. Skipping newsletter generation.');
            return self::SUCCESS;
        }

        $this->info("Found {$newListings->count()} new listing(s).");

        $content = $this->generateContent($newListings);

        $newsletter = Newsletter::create([
            'title' => 'Új ingatlanok - ' . now()->format('Y. m. d.'),
            'subject' => "{$newListings->count()} új ingatlan érkezett az Inki.hu-ra!",
            'content' => $content,
            'type' => 'new_listings',
            'status' => $this->option('send') ? 'scheduled' : 'draft',
            'scheduled_at' => $this->option('send') ? now() : null,
            'created_by' => 1,
        ]);

        $this->info("Newsletter created: {$newsletter->title}");

        if ($this->option('send')) {
            $this->info('Dispatching newsletter...');
            DispatchNewsletterJob::dispatch($newsletter)->onQueue('newsletters');
        }

        return self::SUCCESS;
    }

    protected function generateContent($listings): string
    {
        $baseUrl = config('app.frontend_url', 'https://inki.hu');
        $count = $listings->count();

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #059669; color: white; padding: 30px; text-align: center; }
        .badge { background: #fef3c7; color: #92400e; padding: 5px 15px; border-radius: 20px; font-size: 14px; }
        .listing { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .listing-title { font-size: 16px; font-weight: bold; color: #1e293b; margin-bottom: 5px; }
        .listing-location { color: #64748b; font-size: 14px; }
        .listing-price { color: #059669; font-weight: bold; font-size: 18px; margin-top: 10px; }
        .listing-details { color: #64748b; font-size: 13px; margin-top: 5px; }
        .btn { display: inline-block; background: #059669; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; color: #94a3b8; font-size: 12px; margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="badge">ÚJ</span>
            <h1>{$count} új ingatlan érkezett!</h1>
            <p>Nézd meg a legfrissebb ajánlatokat</p>
        </div>

        <div style="padding: 20px 0;">
HTML;

        foreach ($listings as $estate) {
            $price = number_format($estate->price, 0, ',', ' ') . ' Ft';
            $location = $estate->location?->name ?? 'N/A';
            $url = "{$baseUrl}/ingatlan/{$estate->slug}";
            $size = $estate->size ? "{$estate->size} m²" : '';
            $rooms = $estate->rooms ? "{$estate->rooms} szoba" : '';
            $details = implode(' • ', array_filter([$size, $rooms]));

            $html .= <<<HTML
            <div class="listing">
                <div class="listing-title">{$estate->title}</div>
                <div class="listing-location">{$location}</div>
                <div class="listing-details">{$details}</div>
                <div class="listing-price">{$price}</div>
                <a href="{$url}" style="color: #059669; font-size: 14px;">Részletek →</a>
            </div>
HTML;
        }

        $html .= <<<HTML
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{$baseUrl}/ingatlanok" class="btn">Összes új ingatlan</a>
        </div>

        <div class="footer">
            <p>Ezt a levelet azért kaptad, mert feliratkoztál az új ingatlan értesítésekre.</p>
            <p><a href="{{unsubscribe_url}}">Leiratkozás</a></p>
        </div>
    </div>
</body>
</html>
HTML;

        return $html;
    }
}
