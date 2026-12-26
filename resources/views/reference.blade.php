@extends('layouts.app')

@section('title', 'CSS-класи та іконки')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
@endpush

@section('content')
    <main class="reference">
        <a href="{{ route('home') }}">← На головну</a>
        <h1>CSS-класи та іконки</h1>
        <p>Приклади для <code>common.css</code>. Якщо іконка не має класу, використовуйте тег <code>&lt;img&gt;</code>.</p>
        <nav>
            <input type="search" placeholder="Пошук за підписом, класом або файлом" aria-label="Пошук за підписом, класом або файлом">
            <a href="#items">Описи предметів ({{ count($items) }})</a>
            <a href="#classes">Класи ({{ count($classes) }})</a>
            <a href="#icons">Іконки ({{ count($icons) }})</a>
        </nav>
        @foreach ($missing as $name => $paths)
            <p>Для <code>{{ $name }}</code> бракує файлів іконок ({{ count($paths) }}).</p>
        @endforeach
        <p hidden role="status">Збігів немає</p>
        @foreach (['items' => ['Описи предметів', $items], 'classes' => ['CSS-класи', $classes], 'icons' => ['Іконки', $icons]] as $id => [$title, $entries])
            <section id="{{ $id }}">
                <h2>{{ $title }}</h2>
                <ul>
                    @foreach ($entries as $name => $example)
                        <li>
                            @if ($id === 'icons')
                                <img loading="lazy" src="{{ asset('images/icons/'.$name) }}" width="40" height="40" alt="">
                            @endif
                            @if ($id === 'items')
                                <div>{!! $example !!}</div>
                            @else
                                <strong>{{ $name }}</strong>
                            @endif
                            <code>{{ $example }}</code>
                            <button type="button">Копіювати HTML</button>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </main>
@endsection

@push('scripts')
    <script>
        const reference = document.querySelector('.reference');
        reference.addEventListener('click', async event => {
            const button = event.target.closest('button');
            if (!button) return;
            const code = button.previousElementSibling;
            try {
                await navigator.clipboard.writeText(code.textContent);
                button.textContent = 'Скопійовано';
            } catch {
                window.getSelection().selectAllChildren(code);
                button.textContent = 'Скопіюйте виділений код вручну';
            }
            setTimeout(() => button.textContent = 'Копіювати HTML', 2500);
        });

        reference.querySelector('input').addEventListener('input', event => {
            const query = event.target.value.trim().toLowerCase();
            for (const section of reference.querySelectorAll('section')) {
                for (const entry of section.querySelectorAll('li')) {
                    entry.hidden = !Array.from(entry.children).some(child =>
                        child.tagName !== 'BUTTON' && child.textContent.toLowerCase().includes(query)
                    );
                }
                section.hidden = !section.querySelector('li:not([hidden])');
                reference.querySelector('a[href="#' + section.id + '"]').hidden = section.hidden;
            }
            reference.querySelector('[role="status"]').hidden = !!reference.querySelector('section:not([hidden])');
        });
    </script>
@endpush
