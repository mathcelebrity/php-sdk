<?php

namespace MathCelebrity;

/** Connects a MathCelebrity member to your app: OAuth 2.0 authorization code with PKCE. */
class MathCelebrityOAuth
{
    private $clientId;
    private $clientSecret;
    private $redirectUri;
    private $baseURL;
    private $timeout;

    public function __construct(string $clientId, ?string $clientSecret = null, ?string $redirectUri = null, string $baseURL = 'https://api.mathcelebrity.com', int $timeout = 30)
    {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->redirectUri = $redirectUri;
        $this->baseURL = rtrim($baseURL, '/');
        $this->timeout = $timeout;
    }

    /** Returns ['url' =>, 'state' =>, 'codeVerifier' =>]. Keep the last two in the session, then send the person to the url. */
    public function authorizationUrl(array $scopes): array
    {
        $state = self::base64url(random_bytes(24));
        $verifier = self::base64url(random_bytes(48));
        $query = http_build_query([
            'response_type' => 'code', 'client_id' => $this->clientId, 'redirect_uri' => $this->redirectUri, 'scope' => implode(' ', $scopes),
            'state' => $state, 'code_challenge' => self::base64url(hash('sha256', $verifier, true)), 'code_challenge_method' => 'S256',
        ], '', '&', PHP_QUERY_RFC3986);
        return ['url' => $this->baseURL . '/oauth/authorize?' . $query, 'state' => $state, 'codeVerifier' => $verifier];
    }

    /** Give it $_GET of the page the person came back to, and the state and codeVerifier you kept. Returns the tokens. */
    public function exchange(array $query, string $state, string $codeVerifier): array
    {
        $q = array_filter($query, 'is_string');
        if ($state === '' || !hash_equals($state, $q['state'] ?? '')) {
            throw new \RuntimeException('The state does not match. Start the connection again.');
        }
        if (($q['iss'] ?? '') !== $this->baseURL) {
            throw new \RuntimeException('The answer did not come from MathCelebrity.');
        }
        if (isset($q['error'])) {
            throw new MathCelebrityException(400, ['error' => $q['error'], 'error_description' => $q['error_description'] ?? '']);
        }
        if (($q['code'] ?? '') === '') {
            throw new \RuntimeException('There is no code in the address.');
        }
        return $this->post('token', ['grant_type' => 'authorization_code', 'code' => $q['code'], 'redirect_uri' => $this->redirectUri, 'code_verifier' => $codeVerifier]);
    }

    /** A refresh token works once. Save the new one before you use the new access token, and never refresh twice at the same time. */
    public function refresh(string $refreshToken): array
    {
        return $this->post('token', ['grant_type' => 'refresh_token', 'refresh_token' => $refreshToken]);
    }

    /** For calls that belong to no person. Only for apps with a secret that MathCelebrity has allowed to do this. */
    public function clientCredentials(array $scopes): array
    {
        return $this->post('token', ['grant_type' => 'client_credentials', 'scope' => implode(' ', $scopes)]);
    }

    /** Ends the connection the token belongs to. */
    public function revoke(string $token): void
    {
        $this->post('revoke', ['token' => $token]);
    }

    private function post(string $what, array $fields)
    {
        $headers = ['Content-Type: application/x-www-form-urlencoded'];
        if ($this->clientSecret !== null) {
            $headers[] = 'Authorization: Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret);
        } else {
            $fields['client_id'] = $this->clientId;
        }
        return Http::post($this->baseURL . '/oauth/' . $what, http_build_query($fields, '', '&'), $headers, $this->timeout);
    }

    private static function base64url(string $bytes): string
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }
}
