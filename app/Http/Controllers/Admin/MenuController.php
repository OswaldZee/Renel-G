<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    private const DEFAULTS = [
        'primary' => [
            ['label' => 'About', 'url' => '/about'],
            ['label' => 'Our work', 'url' => '/focus-areas'],
            ['label' => 'Programmes', 'url' => '/projects'],
            ['label' => 'News & blogs', 'url' => '/stories'],
        ],
        'footer' => [
            ['label' => 'About us', 'url' => '/about'],
            ['label' => 'Our work', 'url' => '/focus-areas'],
            ['label' => 'Programmes', 'url' => '/projects'],
            ['label' => 'News & blogs', 'url' => '/stories'],
        ],
    ];

    public function edit()
    {
        $menus = Menu::whereIn('name', array_keys(self::DEFAULTS))->get()->keyBy('name');
        $primary = $menus->get('primary')?->items ?? self::DEFAULTS['primary'];
        $footer = $menus->get('footer')?->items ?? self::DEFAULTS['footer'];

        return view('admin.menus.edit', [
            'primaryMenu' => $this->toText($primary),
            'footerMenu' => $this->toText($footer),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'primary_menu' => ['required', 'string', 'max:4000'],
            'footer_menu' => ['required', 'string', 'max:4000'],
        ]);
        $primary = $this->parse($data['primary_menu'], 'Primary navigation');
        $footer = $this->parse($data['footer_menu'], 'Footer links');

        Menu::updateOrCreate(['name' => 'primary'], ['items' => $primary]);
        Menu::updateOrCreate(['name' => 'footer'], ['items' => $footer]);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'menus.updated', 'subject_type' => Menu::class, 'ip_address' => $request->ip()]);

        return back()->with('success', 'Navigation and footer links saved.');
    }

    private function parse(string $text, string $label): array
    {
        $items = [];
        $linkCount = 0;
        foreach (preg_split('/\R/', trim($text)) ?: [] as $index => $line) {
            if (trim($line) === '') continue;
            $isChild = preg_match('/^\s+-\s*(.+)$/', $line, $childMatch) === 1;
            if ($isChild) {
                if ($items === []) {
                    throw ValidationException::withMessages([$label => 'Line '.($index + 1).' needs a parent link above it.']);
                }
                $line = $childMatch[1];
            }
            $parts = array_map('trim', explode('|', $line, 2));
            [$name, $url] = array_pad($parts, 2, '');
            if ($name === '' || mb_strlen($name) > 60 || ! $this->validLink($url)) {
                throw ValidationException::withMessages([
                    $label => 'Line '.($index + 1).' must use Label|/path or an HTTPS link. Child links start with two spaces and a dash.',
                ]);
            }
            if ($isChild) {
                $parentIndex = array_key_last($items);
                $items[$parentIndex]['children'][] = ['label' => $name, 'url' => $url];
            } else {
                $items[] = ['label' => $name, 'url' => $url];
            }
            $linkCount++;
            if ($linkCount > 24) throw ValidationException::withMessages([$label => 'Each menu can contain at most 24 links.']);
        }
        if ($items === []) throw ValidationException::withMessages([$label => 'Add at least one menu link.']);
        return $items;
    }

    private function validLink(string $url): bool
    {
        return (str_starts_with($url, '/') && ! str_starts_with($url, '//'))
            || (filter_var($url, FILTER_VALIDATE_URL) && parse_url($url, PHP_URL_SCHEME) === 'https');
    }

    private function toText(array $items): string
    {
        return collect($items)->flatMap(function (array $item): array {
            $lines = [($item['label'] ?? '').'|'.($item['url'] ?? '')];
            foreach ($item['children'] ?? [] as $child) {
                $lines[] = '  - '.($child['label'] ?? '').'|'.($child['url'] ?? '');
            }
            return $lines;
        })->implode("\n");
    }
}
