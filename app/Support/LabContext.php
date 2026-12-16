<?php

namespace App\Support;

use App\Models\Laboratorium;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class LabContext
{
    public const SESSION_KEY = 'active_lab_slug';

    public static function tableReady(): bool
    {
        try {
            return Schema::hasTable('laboratoriums');
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function activeLabs(): Collection
    {
        if (!self::tableReady()) {
            return collect();
        }

        return Laboratorium::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();
    }

    public static function resolve(?Request $request = null): ?Laboratorium
    {
        $labs = self::activeLabs();
        if ($labs->isEmpty()) {
            return null;
        }

        $requestedSlug = $request?->query('lab');
        if (is_string($requestedSlug) && $requestedSlug !== '') {
            $matched = $labs->firstWhere('slug', $requestedSlug);
            if ($matched) {
                if ($request?->hasSession()) {
                    $request->session()->put(self::SESSION_KEY, $matched->slug);
                }
                return $matched;
            }
        }

        $sessionSlug = $request?->hasSession() ? $request->session()->get(self::SESSION_KEY) : session(self::SESSION_KEY);
        if (is_string($sessionSlug) && $sessionSlug !== '') {
            $matched = $labs->firstWhere('slug', $sessionSlug);
            if ($matched) {
                return $matched;
            }
        }

        return $labs->firstWhere('is_default', true) ?? $labs->first();
    }

    public static function switchTo(string $slug, ?Request $request = null): Laboratorium
    {
        $lab = Laboratorium::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if ($request?->hasSession()) {
            $request->session()->put(self::SESSION_KEY, $lab->slug);
        } else {
            session([self::SESSION_KEY => $lab->slug]);
        }

        return $lab;
    }
}
