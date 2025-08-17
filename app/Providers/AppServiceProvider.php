<?php

namespace App\Providers;

use chillerlan\QRCode\Common\Mode;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\InfoObject;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();

        Model::preventLazyLoading(!app()->isProduction());

        Model::automaticallyEagerLoadRelationships();

        Scramble::afterOpenApiGenerated(function (OpenApi $openApi) {
            $openApi->setInfo(new InfoObject(config('app.name').' API', "1.0.0"));

        });

        Scramble::registerUiRoute('docs');

        JsonResource::withoutWrapping();

        Response::macro('success', function ($data, $message = null, $status = 200) {
            return response()->json([
                'status' => $status,
                'message' => $message,
                'data' => $data
            ], $status);
        });
    }
}
