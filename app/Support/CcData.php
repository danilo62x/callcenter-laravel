<?php

namespace App\Support;

/**
 * Canonical mock data for the Call Center template — mirrors callcenter/react
 * src/data/{mock,query}.ts and lib/format.ts.
 *
 * Raw values (names, numbers, extensions) live here; human labels render via
 * the JS i18n bundle (statuses, dispositions, directions, campaign status).
 * The resolved arrays are serialized into the page (window.CC) so the Alpine
 * stores (cc-cc: activeCall/callFilters + domain lists) read the same source.
 * Softphone / queue / metrics logic also lives in JS (window.ccHelpers).
 */
class CcData
{
    private static function av(int $seed): string
    {
        return "https://i.pravatar.cc/150?img={$seed}";
    }

    // ── Queues (mirror mock.ts QUEUES) ────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function queues(): array
    {
        return [
            ['id' => 1, 'name' => 'Vendas', 'waiting' => 4, 'serviceLevel' => 92, 'slaTarget' => 20, 'longestWait' => 48, 'agents' => 6, 'color' => '#465fff'],
            ['id' => 2, 'name' => 'Suporte Técnico', 'waiting' => 7, 'serviceLevel' => 78, 'slaTarget' => 30, 'longestWait' => 132, 'agents' => 8, 'color' => '#0ba5ec'],
            ['id' => 3, 'name' => 'Financeiro', 'waiting' => 1, 'serviceLevel' => 96, 'slaTarget' => 25, 'longestWait' => 15, 'agents' => 3, 'color' => '#12b76a'],
            ['id' => 4, 'name' => 'Retenção', 'waiting' => 3, 'serviceLevel' => 84, 'slaTarget' => 30, 'longestWait' => 71, 'agents' => 4, 'color' => '#f79009'],
            ['id' => 5, 'name' => 'Cobrança', 'waiting' => 0, 'serviceLevel' => 88, 'slaTarget' => 35, 'longestWait' => 0, 'agents' => 2, 'color' => '#f04438'],
        ];
    }

    // ── Agents (mirror mock.ts AGENTS) ────────────────────────────────────

    /** Demo agent (matches the auth store login). */
    public const CURRENT_AGENT_ID = 2;

    /** @return list<array<string,mixed>> */
    public static function agents(): array
    {
        return [
            ['id' => 1, 'name' => 'Carla Nogueira', 'avatar' => self::av(5), 'extension' => '1001', 'status' => 'on-call', 'queueId' => 1, 'callsToday' => 38, 'aht' => 214, 'email' => 'carla.nogueira@callcenter.com'],
            ['id' => 2, 'name' => 'Bruno Tavares', 'avatar' => self::av(12), 'extension' => '1002', 'status' => 'available', 'queueId' => 1, 'callsToday' => 41, 'aht' => 198, 'email' => 'bruno.tavares@callcenter.com'],
            ['id' => 3, 'name' => 'Aline Castro', 'avatar' => self::av(9), 'extension' => '1003', 'status' => 'on-call', 'queueId' => 2, 'callsToday' => 29, 'aht' => 332, 'email' => 'aline.castro@callcenter.com'],
            ['id' => 4, 'name' => 'Diego Moreira', 'avatar' => self::av(15), 'extension' => '1004', 'status' => 'paused', 'queueId' => 2, 'callsToday' => 33, 'aht' => 287, 'email' => 'diego.moreira@callcenter.com'],
            ['id' => 5, 'name' => 'Fernanda Lima', 'avatar' => self::av(20), 'extension' => '1005', 'status' => 'available', 'queueId' => 2, 'callsToday' => 36, 'aht' => 256, 'email' => 'fernanda.lima@callcenter.com'],
            ['id' => 6, 'name' => 'Rafael Souza', 'avatar' => self::av(33), 'extension' => '1006', 'status' => 'offline', 'queueId' => 3, 'callsToday' => 22, 'aht' => 178, 'email' => 'rafael.souza@callcenter.com'],
            ['id' => 7, 'name' => 'Patrícia Ramos', 'avatar' => self::av(25), 'extension' => '1007', 'status' => 'on-call', 'queueId' => 3, 'callsToday' => 27, 'aht' => 201, 'email' => 'patricia.ramos@callcenter.com'],
            ['id' => 8, 'name' => 'Lucas Almeida', 'avatar' => self::av(52), 'extension' => '1008', 'status' => 'available', 'queueId' => 4, 'callsToday' => 31, 'aht' => 245, 'email' => 'lucas.almeida@callcenter.com'],
            ['id' => 9, 'name' => 'Juliana Pires', 'avatar' => self::av(45), 'extension' => '1009', 'status' => 'paused', 'queueId' => 4, 'callsToday' => 24, 'aht' => 312, 'email' => 'juliana.pires@callcenter.com'],
            ['id' => 10, 'name' => 'Marcelo Dias', 'avatar' => self::av(60), 'extension' => '1010', 'status' => 'on-call', 'queueId' => 5, 'callsToday' => 19, 'aht' => 290, 'email' => 'marcelo.dias@callcenter.com'],
            ['id' => 11, 'name' => 'Beatriz Cunha', 'avatar' => self::av(47), 'extension' => '1011', 'status' => 'available', 'queueId' => 1, 'callsToday' => 44, 'aht' => 187, 'email' => 'beatriz.cunha@callcenter.com'],
            ['id' => 12, 'name' => 'Thiago Barros', 'avatar' => self::av(68), 'extension' => '1012', 'status' => 'offline', 'queueId' => 2, 'callsToday' => 0, 'aht' => 0, 'email' => 'thiago.barros@callcenter.com'],
        ];
    }

    // ── Calls (mirror mock.ts buildCalls — deterministic) ─────────────────

    private const FIRST = ['João', 'Maria', 'Pedro', 'Ana', 'Lucas', 'Sofia', 'Gabriel', 'Laura', 'Mateus', 'Helena', 'Davi', 'Clara', 'Enzo', 'Valentina', 'Miguel'];
    private const LAST = ['Silva', 'Santos', 'Oliveira', 'Souza', 'Costa', 'Pereira', 'Almeida', 'Ferreira', 'Rodrigues', 'Gomes'];

    private static function name(int $i): string
    {
        $first = self::FIRST[$i % count(self::FIRST)];
        $last = self::LAST[($i * 3) % count(self::LAST)];
        return "{$first} {$last}";
    }

    private static function phone(int $i): string
    {
        $ddd = 11 + ($i % 80);
        $a = 90000 + (($i * 137) % 9999);
        $b = 1000 + (($i * 911) % 8999);
        $aStr = substr((string) $a, 0, 4);
        return "+55 {$ddd} 9{$aStr}-{$b}";
    }

    /** @return list<array{status:string,weight:int}> */
    private static function callStatuses(): array
    {
        return [
            ['status' => 'completed', 'weight' => 26],
            ['status' => 'abandoned', 'weight' => 6],
            ['status' => 'missed', 'weight' => 3],
            ['status' => 'in-progress', 'weight' => 3],
            ['status' => 'ringing', 'weight' => 2],
        ];
    }

    private const DISPOSITIONS = ['sale', 'callback', 'not-interested', 'no-answer', 'resolved', 'voicemail'];

    private static function pickStatus(int $i): string
    {
        $statuses = self::callStatuses();
        $total = array_sum(array_column($statuses, 'weight'));
        $r = ($i * 7) % $total;
        foreach ($statuses as $c) {
            if ($r < $c['weight']) {
                return $c['status'];
            }
            $r -= $c['weight'];
        }
        return 'completed';
    }

    /** @return list<array<string,mixed>> */
    public static function calls(): array
    {
        $agents = self::agents();
        $queues = self::queues();
        $calls = [];
        $now = time() * 1000;

        for ($i = 0; $i < 42; $i++) {
            $status = $i < 5 ? 'completed' : self::pickStatus($i);
            $direction = $i % 3 === 0 ? 'outbound' : 'inbound';
            $queueId = $queues[$i % count($queues)]['id'];
            $ended = $status === 'completed' || $status === 'in-progress';
            $abandoned = $status === 'abandoned' || $status === 'missed';
            $agentId = $abandoned ? null : $agents[($i * 5) % count($agents)]['id'];
            $duration = $ended ? 45 + (($i * 53) % 540) : 0;
            $waitTime = 3 + (($i * 17) % 90);
            $disposition = $status === 'completed' ? self::DISPOSITIONS[$i % count(self::DISPOSITIONS)] : '';
            $startedMs = $now - $i * 11 * 60000;

            $calls[] = [
                'id' => 5000 + $i,
                'number' => self::phone($i),
                'contactName' => $i % 4 === 0 ? '' : self::name($i),
                'direction' => $direction,
                'agentId' => $agentId,
                'queueId' => $queueId,
                'status' => $status,
                'duration' => $duration,
                'startedAt' => self::isoFromMs($startedMs),
                'waitTime' => $waitTime,
                'hasRecording' => $status === 'completed',
                'disposition' => $disposition,
                'notes' => $status === 'completed' && $i % 5 === 0 ? 'Cliente solicitou retorno na parte da tarde.' : '',
            ];
        }

        return $calls;
    }

    private static function isoFromMs(int $ms): string
    {
        $seconds = intdiv($ms, 1000);
        $millis = $ms % 1000;
        $d = (new \DateTime("@{$seconds}"))->setTimezone(new \DateTimeZone('UTC'));
        return $d->format('Y-m-d\TH:i:s').sprintf('.%03dZ', $millis);
    }

    // ── Campaigns (mirror mock.ts CAMPAIGNS) ──────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function campaigns(): array
    {
        return [
            ['id' => 1, 'name' => 'Black Friday — Upsell Premium', 'status' => 'running', 'total' => 1200, 'dialed' => 742, 'conversions' => 168, 'queueId' => 1, 'startDate' => '2026-05-20', 'callerId' => '+55 11 4000-1000'],
            ['id' => 2, 'name' => 'Renovação Anual 2026', 'status' => 'running', 'total' => 800, 'dialed' => 305, 'conversions' => 97, 'queueId' => 4, 'startDate' => '2026-05-25', 'callerId' => '+55 11 4000-1010'],
            ['id' => 3, 'name' => 'Pesquisa de Satisfação NPS', 'status' => 'paused', 'total' => 2000, 'dialed' => 1340, 'conversions' => 512, 'queueId' => 2, 'startDate' => '2026-05-10', 'callerId' => '+55 11 4000-1020'],
            ['id' => 4, 'name' => 'Cobrança Amigável — Maio', 'status' => 'running', 'total' => 560, 'dialed' => 488, 'conversions' => 211, 'queueId' => 5, 'startDate' => '2026-05-02', 'callerId' => '+55 11 4000-1030'],
            ['id' => 5, 'name' => 'Reativação de Inativos', 'status' => 'scheduled', 'total' => 1500, 'dialed' => 0, 'conversions' => 0, 'queueId' => 1, 'startDate' => '2026-06-05', 'callerId' => '+55 11 4000-1040'],
            ['id' => 6, 'name' => 'Boas-vindas Novos Clientes', 'status' => 'completed', 'total' => 420, 'dialed' => 420, 'conversions' => 318, 'queueId' => 3, 'startDate' => '2026-04-15', 'callerId' => '+55 11 4000-1050'],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function campaignContacts(): array
    {
        $out = [];
        $id = 9000;
        foreach (array_slice(self::campaigns(), 0, 4) as $c) {
            for ($i = 0; $i < 8; $i++) {
                $dialed = $i < (int) round(($c['dialed'] / $c['total']) * 8);
                if (! $dialed) {
                    $outcome = 'pending';
                } elseif ($i % 4 === 0) {
                    $outcome = 'converted';
                } elseif ($i % 5 === 0) {
                    $outcome = 'failed';
                } else {
                    $outcome = 'contacted';
                }
                $out[] = [
                    'id' => $id++,
                    'campaignId' => $c['id'],
                    'name' => self::name($c['id'] * 7 + $i),
                    'number' => self::phone($c['id'] * 11 + $i),
                    'outcome' => $outcome,
                    'attempts' => $dialed ? 1 + ($i % 3) : 0,
                ];
            }
        }

        return $out;
    }

    // ── Dashboard series (mirror mock.ts) ─────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function callsByHour(): array
    {
        return [
            ['hour' => '08h', 'inbound' => 22, 'outbound' => 8],
            ['hour' => '09h', 'inbound' => 41, 'outbound' => 15],
            ['hour' => '10h', 'inbound' => 63, 'outbound' => 24],
            ['hour' => '11h', 'inbound' => 58, 'outbound' => 31],
            ['hour' => '12h', 'inbound' => 34, 'outbound' => 12],
            ['hour' => '13h', 'inbound' => 29, 'outbound' => 9],
            ['hour' => '14h', 'inbound' => 67, 'outbound' => 38],
            ['hour' => '15h', 'inbound' => 72, 'outbound' => 44],
            ['hour' => '16h', 'inbound' => 61, 'outbound' => 35],
            ['hour' => '17h', 'inbound' => 48, 'outbound' => 27],
            ['hour' => '18h', 'inbound' => 31, 'outbound' => 14],
        ];
    }
}
