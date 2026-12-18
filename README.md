# pagefeather.dev

Marketing theme and page fixtures for [www.pagefeather.dev](https://www.pagefeather.dev/).

This repository holds the site theme. Deploy tooling lives in [skyphusion-labs/pagefeather](https://github.com/skyphusion-labs/pagefeather).

## Layout

```
assets/logo.svg
wp-content/themes/pagefeather-site/
content/*.json
```

`assets/logo.svg` is the product mark. The theme also ships the same artwork at `wp-content/themes/pagefeather-site/assets/img/mark.svg`.

`content/*.json` holds optional page fixtures. These files have no credentials.

## Deploy

Run deploy from a checkout of the engine repository, at the release tag the site should run. Point `IMPORT_CONTENT` at this repository.

The live site has no Terraform state. The clone that made it is gone. Since engine v0.5.0, `deploy/deploy.sh` without state refuses to deploy over an existing Worker (#2235). So redeploy with `CODE_ONLY=1`. It builds and uploads the code and the theme. It skips Terraform, the secrets and the install.

The Worker name is `pagefeather`. The variant is `b-dosql`. The live Worker has no R2 media bucket, so `MEDIA=0`. Do not route a new zone without a CR issue.

```sh
MARKETING=/path/to/pagefeather-dev

CODE_ONLY=1 IMPORT_CONTENT="$MARKETING/wp-content" IMPORT_THEMES=pagefeather-site \
  VARIANT=b-dosql LOCATION=enam MEDIA=0 WOO_ACTIVE=0 BENCH=0 \
  OPCACHE_REMOTE=1 SITE_REMOTE=1 \
  SITE_ORIGIN=https://www.pagefeather.dev MAIL_FROM=wordpress@www.pagefeather.dev \
  NAME=pagefeather ./deploy/deploy.sh
```

1. Run it first with `DRY_RUN=1`. Then compare the rendered config with the live Worker's active version (read only). Run the helper from the release checkout the site deploys from, with `CLOUDFLARE_API_TOKEN` and `CLOUDFLARE_ACCOUNT_ID` set:

   ```sh
   python3 -I /path/to/engine-main/deploy/live-bindings-diff.py pagefeather --toml runtime/wrangler.deploy.pagefeather.toml
   ```

   Exit 0 means a match. Exit 1 prints each difference; exit 2 means it could not measure. A secret that exists live only is listed as "secret kept" and is expected. Deploy only on exit 0. The helper is not in the v0.5.0 tag this site deploys from: run it from a `main` checkout of the engine until a release carries it (skyphusion-labs/pagefeather#3003).
2. Run it without `DRY_RUN`.
3. Purge the host. The zone caches guest HTML for one year, and purge on publish is not built for this site:

   ```sh
   curl -X POST -H "Authorization: Bearer $CLOUDFLARE_API_TOKEN" -H "Content-Type: application/json" \
     "https://api.cloudflare.com/client/v4/zones/<pagefeather.dev zone id>/purge_cache" \
     --data '{"hosts":["www.pagefeather.dev"]}'
   ```

The theme is already active. A code-only deploy does not change the active theme.

Limits: run the engine from a path with no spaces; we did not test a path with spaces. `CODE_ONLY=1` cannot change a secret or a binding that Terraform made. Measured on 2026-12-14 for the 0.5.0 update (#12): the dry run matched the live bindings, the deploy exited 0, and every page answered 200 after the purge.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

Fonts are SIL OFL 1.1 (DM Sans, Instrument Serif, JetBrains Mono). They are self-hosted under the theme `assets/fonts/` tree.
