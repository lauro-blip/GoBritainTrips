@props(['name', 'class' => 'h-6 w-6'])
@php
    $icons = [
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'lock' => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'tag' => '<path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r="1"/>',
        'cross' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'arrow-right' => '<path d="M5 12h14m-7-7 7 7-7 7"/>',
        'star' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'map' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'both' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'car' => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/><path d="M9 17h6"/>',
        'chauffeur' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/><path d="M12 2v7M12 15v7M3 9.5l6 1.5M21 9.5l-6 1.5"/>',
        'coach' => '<path d="M8 6v6M16 6v6M2 12h20"/><path d="M18 18h2a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h2"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/><path d="M9 18h6"/>',
        'spring' => '<path d="M7 20h10M10 20c5.5-2.5.8-6.4 3-10M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8zM14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
        'summer' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
        'autumn' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'winter' => '<path d="M12 2v20M2 12h20M4.9 4.9l14.2 14.2M19.1 4.9 4.9 19.1"/>',
        'help' => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3M12 17h.01"/>',
        'wallet' => '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'clock' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'calendar' => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    ];
    $icons['diamond'] = '<path d="M6 3h12l4 6-10 13L2 9Z"/><path d="M11 3 8 9l4 13 4-13-3-6"/><path d="M2 9h20"/>';
    $icons['headset'] = '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>';
    $icons['compass'] = '<circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-2.12 6.36-6.36 2.12 2.12-6.36 6.36-2.12z"/>';
    $icons['bookmark'] = '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16Z"/>';
    $icons['chevron-right'] = '<path d="m9 6 6 6-6 6"/>';
    $icons['landmark'] = '<path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2 3 7h18l-9-5Z"/>';
    $icons['tree'] = '<path d="m12 3-6 8h3l-5 7h16l-5-7h3l-6-8Z"/><path d="M12 18v4"/>';
    $icons['book'] = '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14Z"/>';
    $icons['heart'] = '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7 7-7Z"/>';
    $icons['arrow-up-right'] = '<path d="M7 17 17 7M7 7h10v10"/>';
    $filled = [
        'star-fill' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'google' => '<path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>',
    ];
    // Quiz illustrations (48x48): detailed line art for seasons, solid shapes for ways to travel. Used by <x-quiz-card> only.
    $ln = fn ($inner) => '<g fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">'.$inner.'</g>';
    $arm = 'M24 24V5M24 11l-4-4M24 11l4-4M24 17l-3.5-3.5M24 17l3.5-3.5';
    $flake = ''; foreach (range(0, 5) as $k) { $flake .= '<path transform="rotate('.($k * 60).' 24 24)" d="'.$arm.'"/>'; }
    $petals = ''; foreach (range(0, 5) as $k) { $petals .= '<ellipse cx="24" cy="9.5" rx="3.4" ry="5" transform="rotate('.($k * 60).' 24 17)"/>'; }
    $quiz = [
        'quiz-spring' => $ln($petals.'<circle cx="24" cy="17" r="2.6"/><path d="M24 26v17M24 36c-6 0-10-3.5-10-8 5 0 9.5 3 10 8zM24 33c5 0 9-3 9-7.5-4.500 0-8.500 3-9 7.500z"/>'),
        'quiz-summer' => $ln('<path d="M5 28a19 15 0 0 1 38 0zM24 13c-5 4-7 9.500-7 15M24 13c5 4 7 9.500 7 15M24 28V43M5 28q4 3 7.500 0t7 0 7 0 7 0 7 0"/><circle cx="40" cy="8" r="3.500"/><path d="M40 1.500v1.500M40 13v1.500M33.500 8H35M45 8h1.500M35.400 3.400l1 1M43.600 11.600l1 1M44.600 3.400l-1 1"/><path d="M4 44h40"/>'),
        'quiz-autumn' => $ln('<path d="M27 10l3 7 6-2-2 8 8-1-5 7 4 3h-9l1 7-6-4-6 4 1-7h-9l4-3-5-7 8 1-2-8 6 2z"/><path d="M27 37v8M8 9c4-3 8-1 9 3-4 2-8 1-9-3zM3 19q3-2 7 0M4 25q3-2 6 0"/>'),
        'quiz-winter' => $ln($flake.'<circle cx="24" cy="24" r="2.200"/>'),
        'quiz-coach' => '<path fill="currentColor" fill-rule="evenodd" d="M12 4h24a4 4 0 0 1 4 4v28a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2V8a4 4 0 0 1 4-4zM12 9v11h24V9zM13.500 30a2.500 2.500 0 1 0 5 0 2.500 2.500 0 1 0-5 0zM29.500 30a2.500 2.500 0 1 0 5 0 2.500 2.500 0 1 0-5 0z"/><path fill="currentColor" d="M11 38h6v6h-6zM31 38h6v6h-6zM3.500 13h3v9h-3zM41.500 13h3v9h-3z"/>',
        'quiz-car' => '<path fill="currentColor" fill-rule="evenodd" d="M4 38v-8c0-2.500 1.500-4 4-4l3-6.500c1-2.200 2.500-3 5-3h16c2.500 0 4 .8 5 3L40 26c2.500 0 4 1.500 4 4v8zM13 26l2.500-6H23v6zM26 20h6.500L35 26H26z"/><circle cx="13.500" cy="38" r="5" fill="currentColor"/><circle cx="34.500" cy="38" r="5" fill="currentColor"/>',
        'quiz-chauffeur' => '<g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="24" r="19" stroke-width="5"/><path stroke-width="5" d="M6 27c8-4 14-4 18-2 4-2 10-2 18 2M24 26v17"/></g><circle cx="24" cy="25" r="5" fill="currentColor"/>',
        'quiz-help' => '<g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"><circle cx="24" cy="24" r="19"/><path d="M17.500 19.500a6.500 6.500 0 1 1 9.500 5.700c-2 1.200-3 2.300-3 4.800"/></g><circle cx="24" cy="35" r="2.200" fill="currentColor"/>',
    ];
    $flags = [
        'england' => '<svg viewBox="0 0 24 16" preserveAspectRatio="xMidYMid slice" class="'.e($class).'" aria-hidden="true" focusable="false"><rect width="24" height="16" fill="#fff" stroke="#c9ccd1"/><rect x="10" width="4" height="16" fill="#C8102E"/><rect y="6" width="24" height="4" fill="#C8102E"/></svg>',
        'wales' => '<svg viewBox="0 0 24 16" preserveAspectRatio="xMidYMid slice" class="'.e($class).'" aria-hidden="true" focusable="false"><rect width="24" height="8" fill="#fff" stroke="#c9ccd1"/><rect y="8" width="24" height="8" fill="#00B140"/><circle cx="12" cy="8" r="3.2" fill="#C8102E"/></svg>',
    ];
@endphp
@if(isset($quiz[$name]))
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="{{ $class }}" aria-hidden="true" focusable="false" {{ $attributes }}>{!! $quiz[$name] !!}</svg>
@elseif(isset($flags[$name]))
    {!! $flags[$name] !!}
@elseif(isset($filled[$name]))
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $name === 'google' ? 'none' : 'currentColor' }}" class="{{ $class }}" aria-hidden="true" focusable="false" {{ $attributes }}>{!! $filled[$name] !!}</svg>
@elseif(isset($icons[$name]))
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ $class }}" aria-hidden="true" focusable="false" {{ $attributes }}>{!! $icons[$name] !!}</svg>
@endif
