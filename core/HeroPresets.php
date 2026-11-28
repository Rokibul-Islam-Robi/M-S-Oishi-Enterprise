<?php
declare(strict_types=1);

class HeroPresets
{
    public static function fonts(): array
    {
        return [
            'jakarta' => 'Plus Jakarta Sans (Modern Geometric - Default)',
            'playfair' => 'Playfair Display (Classic Editorial Serif)',
            'poppins' => 'Poppins (Clean Contemporary Sans)',
            'montserrat' => 'Montserrat (Bold Architectural Sans)',
            'merriweather' => 'Merriweather (Executive Book Serif)',
        ];
    }

    public static function all(): array
    {
        return [
            1 => [
                'label' => 'Option 1: Classic Editorial Serif (Default)',
                'badge' => 'Editorial Serif',
                'description' => 'Bold sans-serif headline paired with italic Playfair Display accent and glass kicker pill.',
                'kicker' => 'Engineering & construction',
                'title' => "Building\nInfrastructure.",
                'em' => 'Powering Progress.',
                'intro' => 'Civil construction, electrical engineering and specialist supply solutions for institutions across Bangladesh.',
            ],
            2 => [
                'label' => 'Option 2: Modern Gold-Accent & Gradient',
                'badge' => 'Gold Gradient',
                'description' => 'Geometric display headline with warm gold-to-ivory gradient emphasis and gold kicker pill.',
                'kicker' => '1st Class Govt. Contractor',
                'title' => "Delivering National\nInfrastructure.",
                'em' => 'Built to Endure.',
                'intro' => 'Trusted execution across bridges, government facilities, substations, and turnkey civil infrastructure nationwide.',
            ],
            3 => [
                'label' => 'Option 3: Executive Brand & Serif',
                'badge' => 'Executive Serif',
                'description' => 'Solid brand-colored kicker badge with refined headline weight and warm gold-ivory italic accent.',
                'kicker' => 'Electromechanical & Solar',
                'title' => "Energizing Bangladesh's\nFuture.",
                'em' => 'Smart & Sustainable.',
                'intro' => 'High-voltage substations, smart road lighting, solar energy systems, and precision utility engineering.',
            ],
            4 => [
                'label' => 'Option 4: Bold Architectural Display',
                'badge' => 'Architectural',
                'description' => 'Uppercase architectural display typography with warm gold accent and authoritative contrast.',
                'kicker' => 'Turnkey Civil & Supply',
                'title' => "Precision\nEngineering.",
                'em' => 'Trusted Execution',
                'intro' => 'From structural steel and flood protection to institutional medical & industrial procurement across Bangladesh.',
            ],
            5 => [
                'label' => 'Option 5: Dynamic Typing Reveal',
                'badge' => 'Typing Effect',
                'description' => 'Modern headline with live character-by-character typing animation on accent text.',
                'kicker' => '24+ Years of Excellence',
                'title' => 'Shaping Skylines.',
                'em' => 'Connecting Communities',
                'intro' => 'Partnering with defense, public works, and national agencies to build resilient modern infrastructure.',
            ],
        ];
    }

    public static function customPresets(array $site): array
    {
        $raw = (string) ($site['hero_custom_presets'] ?? '');
        if ($raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        $out = [];
        foreach ($decoded as $item) {
            if (!is_array($item)) {
                continue;
            }
            $id = (int) ($item['id'] ?? 0);
            if ($id < 6) {
                continue;
            }
            $styleId = max(1, min(5, (int) ($item['style_id'] ?? 1)));
            $name = trim((string) ($item['name'] ?? '')) ?: ("Option {$id}: Custom Preset");
            $out[$id] = [
                'id' => $id,
                'label' => $name,
                'badge' => 'Custom (Style ' . $styleId . ')',
                'description' => 'Custom CMS preset using Visual Style ' . $styleId . '.',
                'style_id' => $styleId,
                'kicker' => (string) ($item['kicker'] ?? ''),
                'title' => (string) ($item['title'] ?? ''),
                'em' => (string) ($item['em'] ?? ''),
                'intro' => (string) ($item['intro'] ?? ''),
                'is_custom' => true,
            ];
        }
        ksort($out);
        return $out;
    }

    public static function allWithCustom(array $site): array
    {
        $all = [];
        foreach (self::all() as $id => $def) {
            $def['id'] = $id;
            $def['style_id'] = $id;
            $def['is_custom'] = false;
            $all[$id] = $def;
        }
        foreach (self::customPresets($site) as $id => $custom) {
            $all[$id] = $custom;
        }
        return $all;
    }

    public static function forOption(array $site, int $option): array
    {
        $all = self::allWithCustom($site);
        $opt = isset($all[$option]) ? $option : 1;
        $def = $all[$opt];

        if (!empty($def['is_custom'])) {
            return [
                'option' => $opt,
                'style_option' => max(1, min(5, (int) ($def['style_id'] ?? 1))),
                'is_custom' => true,
                'label' => $def['label'],
                'badge' => $def['badge'],
                'description' => $def['description'],
                'kicker' => $def['kicker'],
                'title' => $def['title'],
                'em' => $def['em'],
                'intro' => $def['intro'],
            ];
        }

        $kicker = trim((string) ($site["hero_opt{$opt}_kicker"] ?? ''));
        $title = trim((string) ($site["hero_opt{$opt}_title"] ?? ''));
        $em = trim((string) ($site["hero_opt{$opt}_em"] ?? ''));
        $intro = trim((string) ($site["hero_opt{$opt}_intro"] ?? ''));

        if ($opt === 1) {
            $kicker = $kicker !== '' ? $kicker : trim((string) ($site['hero_kicker'] ?? ''));
            $title = $title !== '' ? $title : trim((string) ($site['hero_title'] ?? ''));
            $em = $em !== '' ? $em : trim((string) ($site['hero_title_em'] ?? ''));
            $intro = $intro !== '' ? $intro : trim((string) ($site['hero_intro'] ?? ''));
        }

        return [
            'option' => $opt,
            'style_option' => $opt,
            'is_custom' => false,
            'label' => $def['label'],
            'badge' => $def['badge'],
            'description' => $def['description'],
            'kicker' => $kicker !== '' ? $kicker : $def['kicker'],
            'title' => $title !== '' ? $title : $def['title'],
            'em' => $em !== '' ? $em : $def['em'],
            'intro' => $intro !== '' ? $intro : $def['intro'],
        ];
    }

    public static function resolve(array $site): array
    {
        $opt = (int) ($site['hero_text_style_option'] ?? 1);
        $resolved = self::forOption($site, $opt);
        $fonts = self::fonts();
        $fontKey = (string) ($site['hero_font_style'] ?? 'jakarta');
        $resolved['font_style'] = isset($fonts[$fontKey]) ? $fontKey : 'jakarta';
        return $resolved;
    }
}
