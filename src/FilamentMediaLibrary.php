<?php

namespace RalphJSmit\Filament\MediaLibrary;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Livewire;

class FilamentMediaLibrary implements Plugin
{
    use FilamentMediaLibrary\HasAcceptedFileTypesConfiguration;
    use FilamentMediaLibrary\HasConversionsConfiguration;
    use FilamentMediaLibrary\HasDiskConfiguration;
    use FilamentMediaLibrary\HasModalsConfiguration;
    use FilamentMediaLibrary\HasModelConfiguration;
    use FilamentMediaLibrary\HasNavigationConfiguration;
    use FilamentMediaLibrary\HasPreviewConversionsConfiguration;
    use FilamentMediaLibrary\HasRegisterConfiguration;
    use FilamentMediaLibrary\HasSettingsConfiguration;
    use FilamentMediaLibrary\InitializesPluginFromConfiguration;

    public const RENDER_HOOK_MEDIA_INFO_PREVIEW_BEFORE = 'media-library::media-info.preview.before';

    public const RENDER_HOOK_MEDIA_INFO_PREVIEW_AFTER = 'media-library::media-info.preview.after';

    public const RENDER_HOOK_MEDIA_INFO_TITLE_BEFORE = 'media-library::media-info.title.before';

    public const RENDER_HOOK_MEDIA_INFO_TITLE_AFTER = 'media-library::media-info.title.after';

    public const RENDER_HOOK_MEDIA_INFO_ACTIONS_BEFORE = 'media-library::media-info.actions.before';

    public const RENDER_HOOK_MEDIA_INFO_ACTIONS_AFTER = 'media-library::media-info.actions.after';

    public static function make(): static
    {
        $plugin = app(static::class);

        $plugin->setUp();

        return $plugin;
    }

    public static function get(): static
    {
        if (! ($currentPanel = filament()->getCurrentPanel())) {
            return app(static::class);
        }

        /** @var static */
        return $currentPanel->getPlugin(app(static::class)->getId());
    }

    public function getId(): string
    {
        return 'ralphjsmit/laravel-filament-media-library';
    }

    public function register(Panel $panel): void
    {
        Livewire::component('media-library::media.upload-media', $this->getUploadMediaComponent());
        Livewire::component('media-library::media.media-info', $this->getMediaInfoComponent());
        Livewire::component('media-library::media.browse-library', $this->getBrowseLibraryComponent());

        $panel->pages($this->getRegistrablePages());
    }

    public function boot(Panel $panel): void
    {
        FilamentView::registerRenderHook('panels::page.start', function (): string {
            return view('media-library::forms.components.media-picker.modal')->render();
        });

        FilamentView::registerRenderHook('panels::simple-page.start', function (): string {
            return view('media-library::forms.components.media-picker.modal')->render();
        });

        Relation::morphMap([
            'filament_media_library_item' => FilamentMediaLibrary::get()->getModelItem(),
        ], true);
    }

    protected function setUp(): void
    {
        $this->initializePluginFromConfigurationIfPresent();
    }
}
