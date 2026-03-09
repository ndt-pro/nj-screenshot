<?php

namespace Ndtpro\NjScreenshot\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Ndtpro\NjScreenshot\Events\ScreenshotProcessed;
use Ndtpro\NjScreenshot\ScreenshotCrypto;

class CallbackController
{
    public function __invoke(Request $request): JsonResponse
    {
        $config = config('nj-screenshot', []);
        $crypto = new ScreenshotCrypto($config['passphrase']);

        try {
            $data = $request->all();

            if (empty($data) && $request->isJson()) {
                $data = $request->json()->all();
            }

            $callback_secret = $crypto->encrypt($data['id'] . '' . $data['username'] . '' . $config['api_key']);
            if ($callback_secret != $data['callback_secret']) {
                throw new \Exception('Callback secret does not match.');
            }

            Event::dispatch(new ScreenshotProcessed($data));

            return new JsonResponse(['success' => true], 200);
        } catch (\Throwable $th) {
            //throw $th;
        }
        return new JsonResponse(['success' => false], 200);
    }
}
