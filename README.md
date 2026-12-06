# SAPI++

SAPI++ is a multi-app, multi-tenant, multi-terminal SaaS application engine built on [ThinkPHP 8.x](https://www.thinkphp.cn/) multi-app mode. It helps teams ship WeChat / mini-program / H5 / enterprise WeChat style SaaS products without reinventing tenancy, app isolation, auth, or payment plumbing.

> **Mirror notice:** This repository is a mirror of the upstream project on Gitee: [goodline/sapixx](https://gitee.com/goodline/sapixx). Upstream branding and product site: [http://www.sapixx.com](http://www.sapixx.com).

## Features

- Multi-application architecture on ThinkPHP multi-app
- Multi-tenant isolation for SaaS deployments
- Multi-terminal clients (mini programs, official accounts, H5, and related channels)
- Built-in integrations commonly needed for China SaaS stacks (WeChat / WeCom, payments, SMS, storage)
- Plugin / independent-app extension model
- v3.x direction: front-end / back-end separation and AI-assisted (“skills”) app development workflows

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

- Default language can be set with `LANG.default_lang` in `.env` (`en-us` or `zh-cn`)
- `Accept-Language` maps `en*` → `en-us` and `zh*` → `zh-cn`

Note: core system pages, API/business error messages, config branding, and repository docs are English-first in this mirror. Some demo/business apps under `app/` (for example work-order demos) still contain Chinese UI copy inherited from upstream and are not fully localized yet.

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

Upstream license text is preserved in [`LICENSE.txt`](LICENSE.txt) (Chinese original).

An English translation of those terms is provided in [`LICENSE.en.md`](LICENSE.en.md) for convenience. If wording conflicts, treat the upstream `LICENSE.txt` as authoritative.

High-level points (see the license files for binding terms):

- Based on **GPL-3.0** with additional constraints from the original author
- SAPI++ engine source is open; redistributing / selling the engine itself without commercial authorization is restricted by the additional terms
- Independent apps you build on top of SAPI++ remain yours
- Commercial use of the framework with your own apps is described in the license text

## Upstream & credits

- Upstream repository: https://gitee.com/goodline/sapixx
- Official site: http://www.sapixx.com
- Copyright / authorship as stated in `LICENSE.txt` (BrownStone / 安阳布朗斯通网络科技有限公司)

## Disclaimer

This GitHub repository is an independent mirror for backup / study / local development. It is not an official publication channel of the upstream vendor unless they say otherwise. Prefer upstream Gitee releases for authoritative product updates.
