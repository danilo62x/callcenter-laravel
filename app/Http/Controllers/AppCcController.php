<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Call-operation pages — softphone, calls, queues, agents, campaigns.
 * (mirrors callcenter/react src/pages/app)
 */
class AppCcController extends Controller
{
    public function softphone(): View
    {
        return view('pages.app.softphone', ['pageTitle' => 'Atendimento']);
    }

    public function calls(): View
    {
        return view('pages.app.calls', ['pageTitle' => 'Chamadas']);
    }

    public function queues(): View
    {
        return view('pages.app.queues', ['pageTitle' => 'Filas']);
    }

    public function agents(): View
    {
        return view('pages.app.agents', ['pageTitle' => 'Agentes']);
    }

    public function campaigns(): View
    {
        return view('pages.app.campaigns', ['pageTitle' => 'Campanhas']);
    }
}
