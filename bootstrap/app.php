<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

PreventRequestsDuringMaintenance::except('/up');

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        then: function () {
            Route::get('/up', function () {
                event(new DiagnosingHealth);

                return response('Aplicación en funcionamiento.', 200, [
                    'Content-Type' => 'text/plain; charset=UTF-8',
                ]);
            });
        },
    )
    ->withMiddleware()
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response): Response {
            $status = $response->getStatusCode();

            if ($status < 400) {
                return $response;
            }

            $messages = trans('http', locale: 'es');
            $message = $messages[$status] ?? $messages['general'];

            if ($response instanceof JsonResponse) {
                $data = $response->getData(true);

                if (isset($data['message']) && ! isset($data['errors'])) {
                    $data['message'] = $message;
                    $response->setData($data);
                }

                return $response;
            }

            return $response->setContent(view('errors.http', compact('status', 'message'))->render());
        });
    })->create();
