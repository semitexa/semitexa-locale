<?php

declare(strict_types=1);

namespace Semitexa\Locale;

use Semitexa\Core\Attribute\Capability;

/**
 * What this package offers, for the capability catalog.
 *
 * Without this the package is invisible to anyone whose project has not
 * installed it - which is precisely the audience worth telling, since they are
 * the ones about to build it by hand. The convention is one `Capabilities` class
 * per package: a definite place to look, and a definite place for a guard to
 * check.
 *
 * Nothing reads this at runtime.
 */
#[Capability(
    id: 'locale.translations',
    summary: 'Locale resolution and translation with catalog files plus per-tenant database overrides.',
    useWhen: 'A person reads the text: a heading, a label, a button, a message. The interface is translated into more than one language, or one tenant wants different wording.',
    avoidWhen: 'Single language, single tenant, and no plan for a second.',
    replaces: [
        'translated strings selected by an if-branch on the current locale',
        'a per-tenant copy of a template, forked to change three words',
        'a sentence written into the template, which nobody can translate later without editing it',
    ],
    usage: <<<'USAGE'
        // src/modules/Shop/src/Application/View/locales/en.json, and uk.json beside it with the same keys. The modules
        // share one list of keys, and the first to load one keeps it: begin yours with the module's name.
        {"shop.title": "Orders", "shop.greeting": "Hello, {{name}}", "shop.items": {"one": "{{count}} item", "other": "{{count}} items"}}
        // Ukrainian counts in three forms:
        "shop.items": {"one": "{{count}} товар", "few": "{{count}} товари", "many": "{{count}} товарів"}

        // In a template:
        <h1>{{ trans('shop.title') }}</h1>
        <p>{{ trans('shop.greeting', {name: user.name}) }}</p>
        <p>{{ trans_choice('shop.items', count) }}</p>

        // In PHP, with semitexa/ssr: Semitexa\Ssr\Application\Service\I18n\Translator::trans('shop.title').
        // The files are read once per worker: bin/semitexa server:restart app after a change.
        USAGE,
)]
final class Capabilities
{
}
