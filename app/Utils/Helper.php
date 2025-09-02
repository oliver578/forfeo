<?php

use App\Models\Translation;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Stmt\TryCatch;

if (!function_exists('dtrans')) {
    function dtrans(string $key, array $replace = [], string $locale = 'fr'): string
    {
        [$group, $item] = explode('.', $key, 2);
        $locale = app()->getLocale() ?? $locale;

        $fromDb = Translation::where('locale', $locale)
            ->where('group', $group)
            ->where('key', $item)
            ->value('value');

        return $fromDb ?? trans($key, $replace, $locale);
    }
}



if (! function_exists('bucket')) {
    function bucket($path)
    {
        $disk = Storage::disk('s3');
        try {
            if ($path) {
                if (str_contains($path, 'http')) return $path;
                else if (!$disk->exists($path)) return $disk->temporaryUrl('default.png', now()->addSeconds(5));
                else return $disk->temporaryUrl($path, now()->addSeconds(5));
            } else {
                return $disk->temporaryUrl('default.png', now()->addSeconds(5));
            }
        } catch (\Throwable $th) {
            return asset('assets/img/room/room-1.jpg');
        }
    }
}


if (! function_exists('subscriptionValid')) {
    function subscriptionValid($user)
    {
        return true;
    }
}


if (! function_exists('commissionForfeo')) {
    function commissionForfeo($amount)
    {
        $commission = 0;
        if ($amount <= 150) {
            $commission = $amount * 0.20;
        } else if ($amount <= 350) {
            $commission = $amount * 0.15;
        } else {
            $commission = $amount * 0.10;
        }
        return $commission;
    }
}


if (! function_exists('commissionManager')) {
    function commmissionManager($order)
    {
        return commissionForfeo($order) * 0.15;
    }
}

if (! function_exists('amount')) {
    function amount($amount, $decimals = 2, $decimalPoint = ',', $thousandsSeparator = ' ')
    {
        return number_format($amount, $decimals, $decimalPoint, $thousandsSeparator) . ' CAD';
    }
}

if (! function_exists('extractPartnerAmountFromOrder')) {
    function extractPartnerAmountFromOrder($order, $partnerId)
    {
        return $order->giftcards()
            ->where('partner_id', $partnerId)
            ->get()
            ->sum(function ($giftcard) {
                return $giftcard->price * $giftcard->pivot->quantity;
            });
    }
}

if (! function_exists('extractForfeoCommissionForPartnerFromOrder')) {
    function extractForfeoCommissionForPartnerFromOrder($order, $partnerId)
    {
        return commissionForfeo(extractPartnerAmountFromOrder($order, $partnerId));
    }
}
