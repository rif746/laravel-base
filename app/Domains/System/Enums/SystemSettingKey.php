<?php

namespace App\Domains\System\Enums;

use App\Domains\System\Concerns\Enum\HasPredicateMethod;
use App\UI\Enums\Concerns\InteractsWithLabels;
use App\UI\Enums\Contracts\HasLabel;
use App\UI\Enums\Contracts\HasSchema;
use App\UI\Enums\FileType;
use App\UI\Enums\InputType;
use App\UI\Support\Schemas\InputSchema;
use App\UI\Support\Schemas\InputSchemaField;

enum SystemSettingKey: string implements HasLabel, HasSchema
{
    use HasPredicateMethod;
    use InteractsWithLabels;

    // Web Identity
    case WEB_NAME = 'web_name';
    case WEB_DESCRIPTION = 'web_description';
    case WEB_ADDRESS = 'web_address';
    case WEB_PHONE = 'web_phone';
    case WEB_EMAIL = 'web_email';
    case WEB_LOGO = 'web_logo';
    case WEB_FAVICON = 'web_favicon';

    // General / Localization
    case DEFAULT_LANGUAGE = 'default_language';
    case TIMEZONE = 'timezone';

    // SEO & Webmaster
    case GOOGLE_TAG_MANAGER_ID = 'google_tag_manager_id';
    case GOOGLE_WEBMASTER_ID = 'google_webmaster_id';
    case BING_WEBMASTER_ID = 'bing_webmaster_id';
    case YANDEX_WEBMASTER_ID = 'yandex_webmaster_id';

    /**
     * Centralized Schema Definitions
     */
    public function schema(): InputSchema
    {
        $imageRules = ['nullable', 'file', 'mimetypes:'.implode(',', FileType::IMAGE->mimeType()), 'max:1024'];
        $imageAttrs = [
            'allow-image-crop' => true,
            'allow-image-resize' => true,
            'allow-image-transform' => true,
            'image-crop-aspect-ratio' => '1:1',
            'image-resize-target-width' => '500',
            'image-resize-target-height' => '500',
        ];

        return match ($this) {
            // Web Identity
            self::WEB_NAME => InputSchema::make()
                ->type(InputType::TEXT_LINE)
                ->label($this->label())
                ->default('Acme Inc'),

            self::WEB_DESCRIPTION => InputSchema::make()
                ->type(InputType::TEXT_AREA)
                ->label($this->label()),

            self::WEB_ADDRESS => InputSchema::make()
                ->type(InputType::TEXT_LINE)
                ->label($this->label())
                ->default('123 Main St, Anytown, USA'),

            self::WEB_PHONE => InputSchema::make()
                ->type(InputType::TEXT_LINE)
                ->label($this->label())
                ->default('+1234567890'),

            self::WEB_EMAIL => InputSchema::make()
                ->type(InputType::TEXT_LINE)
                ->label($this->label())
                ->default('acme@web.io'),

            self::WEB_LOGO,
            self::WEB_FAVICON => InputSchema::make()
                ->type(InputType::FILE)
                ->label($this->label())
                ->rules($imageRules)
                ->attributes($imageAttrs),

            // General
            self::DEFAULT_LANGUAGE => InputSchema::make()
                ->type(InputType::SELECT)
                ->default('en')
                ->label($this->label())
                ->options([
                    'en' => __('domains/system/enum.system_setting_key_options.default_language.en'),
                    'id' => __('domains/system/enum.system_setting_key_options.default_language.id'),
                ]),

            self::TIMEZONE => InputSchema::make()
                ->type(InputType::SELECT)
                ->default('UTC')
                ->label($this->label())
                ->options([
                    'UTC' => __('domains/system/enum.system_setting_key_options.timezone.UTC'),
                    'Asia/Jakarta' => __('domains/system/enum.system_setting_key_options.timezone.Asia/Jakarta'),
                    'Asia/Makassar' => __('domains/system/enum.system_setting_key_options.timezone.Asia/Makassar'),
                    'Asia/Jayapura' => __('domains/system/enum.system_setting_key_options.timezone.Asia/Jayapura'),
                ]),

            // SEO, Webmaster & Social Credentials
            self::GOOGLE_TAG_MANAGER_ID,
            self::GOOGLE_WEBMASTER_ID,
            self::BING_WEBMASTER_ID,
            self::YANDEX_WEBMASTER_ID => InputSchema::make()
                ->type(InputType::TEXT_LINE)
                ->label($this->label())
                ->rules(['nullable', 'string', 'max:255']),
        };
    }

    public static function section(): array
    {
        return [
            [
                __('domains/system/pages.settings.sections.web') => [
                    self::WEB_NAME,
                    self::WEB_DESCRIPTION,
                    self::WEB_ADDRESS,
                    self::WEB_PHONE,
                    self::WEB_EMAIL,
                    self::WEB_LOGO,
                    self::WEB_FAVICON,
                ],
                __('domains/system/pages.settings.sections.general') => [
                    self::DEFAULT_LANGUAGE,
                    self::TIMEZONE,
                ],
            ],

            [
                __('domains/system/pages.settings.sections.webmaster') => [
                    self::GOOGLE_TAG_MANAGER_ID,
                    self::GOOGLE_WEBMASTER_ID,
                    self::BING_WEBMASTER_ID,
                    self::YANDEX_WEBMASTER_ID,
                ],
            ],
        ];
    }

    public function getSchema(): InputSchemaField
    {
        return $this->schema()->getSchema();
    }

    public function getValidation(): array
    {
        return $this->schema()->getSchema()->rules;
    }
}
