<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PosEscalationClient
{
    public function configured(): bool
    {
        return config('kb.pos_api_base') !== '' && config('kb.pos_api_caller_secret') !== '';
    }

    /**
     * @return array{token: string, expires_at: string, user_id: int, username: string}
     */
    public function issueToken(string $username, string $password, ?string $totpCode): array
    {
        $response = $this->callerRequest()->post($this->url('/api/kb/v1/auth/token'), [
            'username' => $username,
            'password' => $password,
            'totp_code' => $totpCode,
        ]);

        if ($response->status() === 422) {
            throw new RuntimeException((string) ($response->json('message') ?: 'أكمل إعداد Google Authenticator على POS أولاً.'));
        }

        if (! $response->successful()) {
            throw new RuntimeException((string) ($response->json('message') ?: 'تعذر ربط حساب POS.'));
        }

        $token = (string) $response->json('token', '');
        $expiresAt = (string) $response->json('expires_at', '');
        if ($token === '' || $expiresAt === '') {
            throw new RuntimeException('استجابة POS غير مكتملة.');
        }

        return [
            'token' => $token,
            'expires_at' => $expiresAt,
            'user_id' => (int) $response->json('user_id'),
            'username' => (string) $response->json('username', $username),
        ];
    }

    public function link(User $user, string $username, string $password, ?string $totpCode): void
    {
        $issued = $this->issueToken($username, $password, $totpCode);

        $user->forceFill([
            'pos_user_id' => $issued['user_id'],
            'pos_username' => $issued['username'],
            'pos_token' => $issued['token'],
            'pos_token_expires_at' => $issued['expires_at'],
        ])->save();
    }

    public function revokeAndClear(?User $user): void
    {
        if ($user === null) {
            return;
        }

        if ($this->configured() && filled($user->pos_token)) {
            try {
                $this->staffRequest($user)->post($this->url('/api/kb/v1/auth/revoke'));
            } catch (\Throwable) {
                // Local logout still clears the stored token.
            }
        }

        if ($user->exists) {
            $user->clearPosLink();
        }
    }

    public function forgetExpired(User $user): void
    {
        if (filled($user->pos_token) && ! $user->hasValidPosToken()) {
            $user->clearPosLink();
        }
    }

    /**
     * @return array{user_id: int, username: string, locations: list<array{id: int, name: string}>}
     */
    public function me(User $user): array
    {
        $response = $this->staffGet($user, '/api/kb/v1/me');

        return [
            'user_id' => (int) $response->json('user_id'),
            'username' => (string) $response->json('username', ''),
            'locations' => array_values($response->json('locations') ?? []),
        ];
    }

    /**
     * @return list<array{id: int, name: string, party_name: string, mobile: string, label: string, type: string}>
     */
    public function searchContactsByPhone(User $user, string $phone, string $category): array
    {
        $response = $this->staffGet($user, '/api/kb/v1/contacts', [
            'phone' => $phone,
            'category' => $category,
        ]);

        return array_values($response->json('data') ?? []);
    }

    /**
     * @return array{id: int, name: string, party_name: string, mobile: string, label: string, type: string}|null
     */
    public function findContact(User $user, int $contactId, string $category): ?array
    {
        if ($contactId < 1) {
            return null;
        }

        $response = $this->staffGet($user, '/api/kb/v1/contacts', [
            'id' => $contactId,
            'category' => $category,
        ]);

        foreach (array_values($response->json('data') ?? []) as $row) {
            if ((int) ($row['id'] ?? 0) === $contactId) {
                return $row;
            }
        }

        return null;
    }

    /**
     * @return list<array{id: int, label: string, number: string}>
     */
    public function searchInvoices(User $user, int $contactId, string $query, string $category): array
    {
        $response = $this->staffGet($user, '/api/kb/v1/invoices', [
            'contact_id' => $contactId,
            'q' => $query,
            'category' => $category,
        ]);

        return array_values($response->json('data') ?? []);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{id: int, reference_no: string, url: string}
     */
    public function createEscalation(User $user, array $payload): array
    {
        $response = $this->staffRequest($user)->post($this->url('/api/kb/v1/escalations'), $payload);
        $this->throwIfFailed($user, $response);

        return [
            'id' => (int) $response->json('id'),
            'reference_no' => (string) $response->json('reference_no', ''),
            'url' => (string) $response->json('url', ''),
        ];
    }

    public function ticketUrl(int $id, ?string $fallback = null): string
    {
        $public = (string) config('kb.pos_base_url');
        if ($public !== '') {
            return $public.'/crm/escalations/'.$id;
        }

        return (string) $fallback;
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private function staffGet(User $user, string $path, array $query = []): Response
    {
        $response = $this->staffRequest($user)->get($this->url($path), $query);
        $this->throwIfFailed($user, $response);

        return $response;
    }

    private function throwIfFailed(User $user, Response $response): void
    {
        if ($response->status() === 401) {
            $user->clearPosLink();
            throw new RuntimeException('انتهت صلاحية ربط POS. أعد الربط ثم حاول مرة أخرى.');
        }

        if (! $response->successful()) {
            throw new RuntimeException((string) ($response->json('message') ?: 'تعذر الاتصال بنظام POS.'));
        }
    }

    private function callerRequest(): PendingRequest
    {
        return Http::acceptJson()
            ->timeout(20)
            ->withHeaders(['X-KB-Caller' => (string) config('kb.pos_api_caller_secret')]);
    }

    private function staffRequest(User $user): PendingRequest
    {
        return $this->callerRequest()->withToken((string) $user->pos_token);
    }

    private function url(string $path): string
    {
        return config('kb.pos_api_base').$path;
    }
}
