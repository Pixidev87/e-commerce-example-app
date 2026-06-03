@props(['path', 'id' => null])

@php
    $hotFile = public_path('hot');
    $manifestPath = public_path('build/manifest.json');

    if (file_exists($hotFile)) {
        $url = trim(file_get_contents($hotFile));
        $src = $url . '/' . $path;
        $isHot = true;
    } elseif (file_exists($manifestPath)) {
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $entry = $manifest[$path] ?? null;
        $src = $entry ? asset("build/{$entry['file']}") : '';
        $isHot = false;
    } else {
        $src = '';
        $isHot = false;
    }
@endphp

@if (!empty($src))
    <script src="{{ $src }}" defer @if(!$isHot) type="text/javascript" @endif @if($id) id="{{ $id }}" @endif></script>
@endif