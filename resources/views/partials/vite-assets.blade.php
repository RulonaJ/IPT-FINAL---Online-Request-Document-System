@php
    $requestHost = request()->getHost();
    $hotFile = public_path('hot');
    $vite = app(\Illuminate\Foundation\Vite::class);

    if (file_exists($hotFile)) {
        $hotUrl = trim(file_get_contents($hotFile));
        $hotHost = parse_url($hotUrl, PHP_URL_HOST);
        $localHotHosts = ['127.0.0.1', 'localhost', '::1', '[::1]', '0.0.0.0', '[::]'];
        $localRequestHosts = ['127.0.0.1', 'localhost', '::1'];
        $wildcardHotHosts = ['0.0.0.0', '[::]', '::'];
        $shouldUseBuiltAssets = in_array($hotHost, $wildcardHotHosts, true)
            || (in_array($hotHost, $localHotHosts, true) && ! in_array($requestHost, $localRequestHosts, true));

        if ($shouldUseBuiltAssets) {
            $vite->useHotFile(storage_path('framework/disabled-vite.hot'));
        }
    }
@endphp

@vite(['resources/css/app.css', 'resources/js/app.js'])
