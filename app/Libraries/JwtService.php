<?php

namespace App\Libraries;

class JwtService
{
    public function generate(array $payload, int $ttlSeconds = 604800): string
    {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $now = time();
        $claims = array_merge($payload, [
            'iat' => $now,
            'exp' => $now + $ttlSeconds,
        ]);

        $headerPart = $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $payloadPart = $this->base64UrlEncode(json_encode($claims, JSON_UNESCAPED_SLASHES));
        $signature = hash_hmac('sha256', $headerPart . '.' . $payloadPart, $this->secret(), true);
        $signaturePart = $this->base64UrlEncode($signature);

        return $headerPart . '.' . $payloadPart . '.' . $signaturePart;
    }

    public function verify(string $jwt): ?array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return null;
        }

        [$headerPart, $payloadPart, $signaturePart] = $parts;
        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', $headerPart . '.' . $payloadPart, $this->secret(), true)
        );

        if (! hash_equals($expectedSignature, $signaturePart)) {
            return null;
        }

        $payloadJson = $this->base64UrlDecode($payloadPart);
        $payload = json_decode($payloadJson, true);
        if (! is_array($payload) || ! isset($payload['exp']) || time() >= (int) $payload['exp']) {
            return null;
        }

        return $payload;
    }

    private function secret(): string
    {
        return env('jwt.secret', 'change_me_in_env');
    }

    private function base64UrlEncode(string $raw): string
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $encoded): string
    {
        $remainder = strlen($encoded) % 4;
        if ($remainder > 0) {
            $encoded .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($encoded, '-_', '+/')) ?: '';
    }
}
