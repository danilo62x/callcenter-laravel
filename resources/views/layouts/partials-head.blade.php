{{-- Shared <head> contents + window.CC bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Call Center — Atendimento &amp; Filas</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors callcenter/react src/data + stores).
    window.CC = {
        currentAgentId: @json(\App\Support\CcData::CURRENT_AGENT_ID),
        queues: @json(\App\Support\CcData::queues()),
        agents: @json(\App\Support\CcData::agents()),
        calls: @json(\App\Support\CcData::calls()),
        campaigns: @json(\App\Support\CcData::campaigns()),
        contacts: @json(\App\Support\CcData::campaignContacts()),
        callsByHour: @json(\App\Support\CcData::callsByHour()),
        user: @json(session('user')),
    };
</script>
@stack('head')
