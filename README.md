# SAPI++

SAPI++ is a multi-app, multi-tenant, multi-terminal SaaS application engine built on [ThinkPHP 8.x](https://www.thinkphp.cn/) multi-app mode. It helps teams ship WeChat / mini-program / H5 / enterprise WeChat style SaaS products without reinventing tenancy, app isolation, auth, or payment plumbing.

## Features

- Multi-application architecture on ThinkPHP multi-app
- Multi-tenant isolation for SaaS deployments
- Multi-terminal clients (mini programs, official accounts, H5, and related channels)
- Built-in integrations commonly needed for SaaS stacks (WeChat / WeCom, payments, SMS, storage)
- Plugin / independent-app extension model
- v3.x direction: front-end / back-end separation and AI-assisted ("skills") app development workflows

## Version lines

| Branch | Status | Notes |
|--------|--------|-------|
| `3.x` (default) | Active development | Large refactor for front-end / back-end separation; **not compatible** with v2.x runtime assumptions |
| `2.x` | Maintained / historical | Continues as the stable line for existing v2 deployments |
| `1.x` | Historical | Legacy line kept for reference |

Do **not** merge `1.x` or `2.x` into `3.x`. They are parallel version lines, not feature branches.

## Requirements

- PHP **>= 8.5.12** (see `composer.json` platform config)
- Composer 2.x
- MySQL (or compatible) database
- Common PHP extensions required by ThinkPHP and the listed Composer packages

## Quick start

```bash
git clone https://github.com/Try-thejoyful/sapixx.git
cd sapixx
git checkout 3.x

composer install

cp .env.example .env
# edit database credentials and app settings in .env

php think run
# or point your web server document root to /public
```

Web entry point: `public/index.php`.

## Configuration

Primary runtime config lives in:

- `.env` — environment overrides (debug, DB, default language, timezone)
- `config/` — framework and product configuration
- `config/code.php` — API / business error code messages
- `config/lang.php` — language detection and allow-list

### Language

English is enabled for system-facing messages and language detection:

- Default language can be set with `LANG.default_lang` in `.env` (`en-us`, `zh-cn`, or `fr-fr`)
- `Accept-Language` maps `en*` → `en-us`, `zh*` → `zh-cn`, and `fr*` → `fr-fr`

Note: core system pages, API/business error messages, config branding, and repository docs are English-first. Some demo/business apps under `app/` (for example work-order demos) still contain Chinese UI copy and are not fully localized yet.

## Project layout

```text
app/            Application modules (demo / product apps)
base/           Shared controllers, models, middleware, system views
config/         Configuration
extend/         Extended libraries
plugin/         Plugins
public/         Web root and static assets
runtime/        Runtime cache / logs (local)
upgrade/        Upgrade package notes (not required at runtime)
weapp_package/  Mini-program related packages
vendor/         Composer dependencies
```

## Upgrade notes

See [`upgrade/README.md`](upgrade/README.md).

Summary:

1. Do not jump across major version lines casually
2. Confirm your installed base version before upgrading
3. Apply the matching upgrade package over the project root after testing
4. Upgrade risk is on the operator; validate in a staging environment first

## License

License text is in [`LICENSE.txt`](LICENSE.txt).

An English translation is provided in [`LICENSE.en.md`](LICENSE.en.md) for convenience. If wording conflicts, treat `LICENSE.txt` as authoritative.

High-level points (see the license files for binding terms):

- Based on **GPL-3.0** with additional constraints from the original author
- SAPI++ engine source is open; redistributing / selling the engine itself without commercial authorization is restricted by the additional terms
- Independent apps you build on top of SAPI++ remain yours
- Commercial use of the framework with your own apps is described in the license text

---

## Français

SAPI++ est un moteur d'applications SaaS multi-applications, multi-locataires et multi-terminaux, basé sur le mode multi-apps de ThinkPHP 8.x. Il aide les équipes à publier des produits SaaS (mini-programmes, comptes officiels, H5, WeCom, etc.) sans reconstruire tenancy, isolation d'apps, authentification ou paiements.

### Points clés

- Architecture multi-applications ThinkPHP
- Isolation multi-locataires pour déploiements SaaS
- Clients multi-terminaux (mini-programmes, comptes officiels, H5, etc.)
- Intégrations courantes (WeChat / WeCom, paiements, SMS, stockage)
- Modèle d'extensions / applications indépendantes
- Branche `3.x` : séparation front/back et workflows assistés par l'IA (« skills »)

### Démarrage rapide

```bash
git clone https://github.com/Try-thejoyful/sapixx.git
cd sapixx
git checkout 3.x
composer install
cp .env.example .env
php think run
```

Point d'entrée web : `public/index.php`.

### Langue

Dans `.env`, définissez `LANG.default_lang` sur `fr-fr`, `en-us` ou `zh-cn`.

### Licence

Voir [`LICENSE.txt`](LICENSE.txt) et la traduction anglaise [`LICENSE.en.md`](LICENSE.en.md).

