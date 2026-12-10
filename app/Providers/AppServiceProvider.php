<?php

namespace App\Providers;

use App\Policies\RolePolicy;
use Carbon\CarbonImmutable;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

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
        Gate::policy(Role::class, RolePolicy::class);

        $this->configureDefaults();
        $this->registerPanelFormValidationScript();
    }

    /**
     * Nonaktifkan validasi native browser pada form panel agar pesan
     * validasi dari server (Bahasa Indonesia) yang tampil kepada pengguna.
     */
    protected function registerPanelFormValidationScript(): void
    {
        FilamentView::registerRenderHook(PanelsRenderHook::BODY_END, fn (): HtmlString => new HtmlString(<<<'HTML'
            <script>
            (function () {
                const disableNativeValidation = () => {
                    document.querySelectorAll('form').forEach((form) => {
                        if (!form.noValidate) {
                            form.noValidate = true;
                        }
                    });
                };

                disableNativeValidation();
                document.addEventListener('livewire:navigated', disableNativeValidation);
                new MutationObserver(disableNativeValidation).observe(document.body, {
                    childList: true,
                    subtree: true,
                });
            })();
            </script>
            HTML));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
