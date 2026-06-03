@props(['path', 'id' => null])

@php
    $hotFile = public_path('hot');
    $manifestPath = public_path('build/manifest.json');

    if (file_exists($hotFile)) {
        $url = trim(file_get_contents($hotFile));
        $href = $url . '/' . $path;
    } elseif (file_exists($manifestPath)) {
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $entry = $manifest[$path] ?? null;
        $href = $entry ? asset("build/{$entry['file']}") : '';
    } else {
        $href = '';
    }
@endphp

@if (!empty($href))
    <link href="{{ $href }}" rel="stylesheet" @if($id) id="{{ $id }}" @endif>
@endif