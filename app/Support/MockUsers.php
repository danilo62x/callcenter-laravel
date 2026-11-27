<?php

namespace App\Support;

/**
 * Mock authentication (mirrors callcenter/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (agente@callcenter.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'agente@callcenter.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,extension:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Agente';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Agente';
        $name = $isDemo ? 'Bruno Tavares' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Agente de Atendimento',
            'extension' => $isDemo ? '1002' : '1099',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Agente de Atendimento',
            'extension' => '1099',
        ];
    }
}
