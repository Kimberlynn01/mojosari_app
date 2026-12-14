@php
    $pageMeta = config('page-meta.' . str_replace('.', '\.', '/' . trim(request()->path(), '/')));
    $metaTitle = $pageMeta['title'] ?? ($title ?? 'Dashboard') . ' | Mojosari Web';
    $metaDescription =
        $pageMeta['description'] ??
        'This is Laravel ' .
            ($title ?? 'Dashboard') .
            ' page of Mojosari Web, a web application built with Laravel and Tailwind CSS.';
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
