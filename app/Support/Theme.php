<?php

namespace App\Support;

class Theme
{
    /**
     * Katalog warna tema. `accent` dipakai sebagai warna utama,
     * `strong` sebagai ujung gelap gradient/tombol.
     */
    public static function colors(): array
    {
        return [
            'default' => ['label' => 'Default Theme', 'accent' => '#F59E0B', 'strong' => '#D97706'],
            'ocean' => ['label' => 'Ocean Blue', 'accent' => '#0EA5E9', 'strong' => '#0284C7'],
            'emerald' => ['label' => 'Emerald Green', 'accent' => '#10B981', 'strong' => '#059669'],
            'royal' => ['label' => 'Royal Purple', 'accent' => '#8B5CF6', 'strong' => '#7C3AED'],
            'graphite' => ['label' => 'Graphite Silver', 'accent' => '#64748B', 'strong' => '#475569'],
            'cyan' => ['label' => 'Midnight Cyan', 'accent' => '#06B6D4', 'strong' => '#0891B2'],
            'rose' => ['label' => 'Rose Pink', 'accent' => '#F43F5E', 'strong' => '#E11D48'],
            'sunset' => ['label' => 'Sunset Orange', 'accent' => '#F97316', 'strong' => '#EA580C'],
            'teal' => ['label' => 'Teal Luxury', 'accent' => '#14B8A6', 'strong' => '#0F766E'],
        ];
    }

    /**
     * Katalog style UI. Semua style hanya mengubah visual (warna permukaan,
     * radius, bayangan, tipografi), bukan susunan layout.
     */
    public static function styles(): array
    {
        return [
            'default' => ['label' => 'Default UI', 'description' => 'Tampilan asli Juneo Phone'],
            'minimal' => ['label' => 'Modern Minimalist', 'description' => 'Bersih, datar, tanpa bayangan berat'],
            'clay' => ['label' => 'Claymorphism', 'description' => 'Permukaan lembut dengan bayangan puffy'],
            'saas' => ['label' => 'Modern SaaS', 'description' => 'Kartu tegas, rapi, dan padat data'],
            'bento' => ['label' => 'Bento Grid', 'description' => 'Kotak besar, border jelas, grid terasa'],
            'glass' => ['label' => 'Glassmorphism', 'description' => 'Permukaan kaca transparan dengan blur'],
            'apple' => ['label' => 'Apple-Inspired', 'description' => 'Bersih, tenang, tombol pill, font sistem'],
            'darkpremium' => ['label' => 'Dark Premium', 'description' => 'Selalu gelap dengan aksen hairline'],
        ];
    }

    public static function colorIds(): array
    {
        return array_keys(static::colors());
    }

    public static function styleIds(): array
    {
        return array_keys(static::styles());
    }

    public static function color(?string $id): string
    {
        return array_key_exists($id ?? '', static::colors()) ? $id : 'default';
    }

    public static function style(?string $id): string
    {
        return array_key_exists($id ?? '', static::styles()) ? $id : 'default';
    }
}
