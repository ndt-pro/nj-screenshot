<?php

namespace Ndtpro\NjScreenshot;

use Illuminate\Support\Facades\Http;

class ScreenshotClient
{
    protected const REQUIRED_KEYS = ['id', 'username', 'password', 'server'];

    /** @var array */
    protected $config;

    /** @var ScreenshotCrypto|null */
    protected $crypto;

    public function __construct(array $config, ?ScreenshotCrypto $crypto = null)
    {
        $this->config = $config;
        $this->crypto = $crypto ?? new ScreenshotCrypto($config['passphrase'] ?? '');
    }

    /**
     * Get configured HTTP client instance.
     */
    protected function client(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::baseUrl(rtrim($this->config['api_url'] ?? '', '/'))
            ->timeout((int) ($this->config['timeout'] ?? 30));
    }

    /**
     * Submit data to the screenshot server.
     *
     * @param  array{id: string, username: string, password: string, server: string, callback_url?: string}  $data
     * @return array<string, mixed>
     *
     * @throws \InvalidArgumentException
     * @throws \Illuminate\Http\Client\RequestException
     */
    public function submit(array $data): array
    {
        foreach (self::REQUIRED_KEYS as $key) {
            if (empty($data[$key])) {
                throw new \InvalidArgumentException("Missing required key: {$key}");
            }
        }

        $callback_url = $data['callback_url'] ?? route('nj-screenshot.callback', ['id' => $data['id']]);

        $payload = [
            'partner_key' => $this->config['api_key'],
            'id' => $data['id'],
            'server' => $data['server'],
            'username' => $data['username'],
            'password' => $this->crypto->encrypt($data['password']),
            'callback_url' => $callback_url,
        ];

        $response = $this->client()->post('api/add', $payload);

        return $response->json();
    }

    /**
     * Get partner information
     *
     * @return array<string, mixed>
     *
     * @throws \Illuminate\Http\Client\RequestException
     */
    public function get(): array
    {
        $response = $this->client()->get('api/get', [
            'partner_key' => $this->config['api_key'],
        ]);

        return $response->json();
    }
}
