<?php

namespace App\Services;

use GuzzleHttp\Psr7\Response as HttpResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class DailyStepsApi
{
    public function get(string $path, array $query = []): Response
    {
        return $this->send('GET', $path, $query);
    }

    public function post(string $path, array $fields = []): Response
    {
        return $this->send('POST', $path, $fields);
    }

    public function data(string $path, array $query = []): array
    {
        $response = $this->get($path, $query);
        if (! $response->ok() || ! is_array($response->json('data'))) {
            abort(in_array($response->status(), [400, 404], true) ? 404 : 503);
        }

        return $response->json('data');
    }

    private function send(string $method, string $path, array $fields): Response
    {
        $client = Http::baseUrl(config('services.dailysteps.url'))
            ->acceptJson()->asJson()->connectTimeout(3)->timeout(12)->withoutRedirecting();
        if (session()->has('api_token')) {
            $client = $client->withToken(session('api_token'));
        }

        try {
            $response = $method === 'GET' ? $client->get($path, $fields) : $client->post($path, $fields);
        } catch (ConnectionException) {
            return new Response(new HttpResponse(503, ['Content-Type' => 'application/json'],
                '{"error":{"code":"UNAVAILABLE","message":"DailySteps is unavailable. Please retry."}}'));
        }

        if (! in_array($path, ['/auth/login', '/auth/register', '/auth/teachers', '/auth/logout'], true)) {
            if ($response->status() === 401) {
                session()->invalidate();
                session()->regenerateToken();
                abort(request()->expectsJson()
                    ? response()->json(['message' => 'Please log in again.'], 401)
                    : redirect()->route('authentication.login')->withErrors(['session' => 'Please log in again.']));
            }
            abort_if($response->status() === 403, 403);
        }

        return $response;
    }
}
