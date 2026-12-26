<?php

namespace App\Http\Controllers;

use App\Support\ItemDescriptionExamples;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

class ReferenceController extends Controller
{
    public function __invoke(): View
    {
        $css = preg_replace('~/\*.*?\*/~s', '', File::get(public_path('css/common.css')));
        preg_match_all('/([^{};]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER);

        $classes = $examples = $icons = $missing = [];
        foreach ($rules as [, $selector, $body]) {
            preg_match_all('/\.([a-zA-Z_][\w-]*)/', $selector, $matches);
            foreach ($matches[1] as $name) {
                $classes[$name] ??= '<div class="'.$name.'">Приклад</div>';
            }

            if (! preg_match('/^\.([\w-]+(?:\.[\w-]+)*)( \.icon)?$/', trim($selector), $match)) {
                continue;
            }

            $name = str_replace('.', ' ', $match[1]);
            preg_match_all('~([\w-]+):\s*url\(["\x27]?\.\./images/icons/([^"\x27)]+)~', $body, $urls, PREG_SET_ORDER);
            foreach ($urls as [, $property, $path]) {
                $variant = match (true) {
                    str_starts_with($property, '--dice-') => 'dice dice'.substr($property, 7),
                    $property === '--damage-icon' => 'damage',
                    default => '',
                };
                if (! is_file(public_path('images/icons/'.$path))) {
                    $missing[$variant ?: $name][] = $path;

                    continue;
                }

                $example = isset($match[2])
                    ? '<span class="'.$name.'"><i class="icon"></i></span>'
                    : '<i class="icon '.trim($variant.' '.$name).'"></i>';
                $examples[$path] = $example;

                foreach (explode(' ', trim('icon '.$name.' '.$variant)) as $class) {
                    $classes[$class] = $example;
                }
            }
        }

        foreach (File::allFiles(public_path('images/icons')) as $file) {
            if (in_array(strtolower($file->getExtension()), ['png', 'webp', 'svg', 'jpg', 'jpeg', 'gif'], true)) {
                $path = $file->getRelativePathname();
                $icons[$path] = $examples[$path] ?? '<img src="/images/icons/'.$path.'" width="28" alt="">';
            }
        }

        $classes['text'] = '<div class="description"><span class="text">Опис</span></div>';
        $classes['pi-item-damage'] = '<div class="page-content"><div class="pi-data-value pi-item-damage"><span class="inline-flex">1d6</span></div></div>';
        $classes['breadcrumbs__link'] = '<a class="breadcrumbs__link" href="/">На головну</a>';
        $classes['dice2d12'] = '<i class="icon dice dice2d12 fire"></i>';

        ksort($classes, SORT_NATURAL);
        ksort($icons, SORT_NATURAL);

        $items = ItemDescriptionExamples::all();

        return view('reference', compact('items', 'classes', 'icons', 'missing'));
    }
}
