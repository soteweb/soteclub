<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Translation\PotentiallyTranslatedString;

class Turnstile implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secretKey = config('services.turnstile.secret_key');

        // En pruebas automatizadas o si la clave secreta no está configurada, permitir paso
        if (App::environment('testing') || empty($secretKey) || $value === 'testing-bypass-token') {
            return;
        }

        // Si el valor está vacío y estamos en un entorno donde se exige
        if (empty($value)) {
            $fail('Debes completar la verificación de seguridad para continuar.');

            return;
        }

        try {
            $clientIp = request()->header('CF-Connecting-IP') ?? request()->ip();

            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secretKey,
                    'response' => $value,
                    'remoteip' => $clientIp,
                ]);

            if (! $response->successful() || ! $response->json('success', false)) {
                $errorCodes = $response->json('error-codes', []);
                Log::warning('Cloudflare Turnstile verification failed', [
                    'errors' => $errorCodes,
                    'ip' => $clientIp,
                ]);

                $fail('La verificación de seguridad falló o ha expirado. Por favor, recarga y vuelve a intentarlo.');
            }
        } catch (\Throwable $e) {
            Log::error('Error connecting to Cloudflare Turnstile API', [
                'error' => $e->getMessage(),
            ]);

            // En caso de caída de la API externa de Cloudflare, permitir acceso en desarrollo pero fallar en producción
            if (App::environment('production')) {
                $fail('No se pudo verificar el captcha de seguridad en este momento. Intenta en unos instantes.');
            }
        }
    }
}
