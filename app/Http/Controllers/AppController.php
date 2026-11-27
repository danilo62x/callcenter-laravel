<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated agent/supervisor area — dashboard + settings.
 * Call-operation pages (softphone, calls, queues, agents, campaigns) live in
 * AppCcController. (mirrors callcenter/react src/pages/app)
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
