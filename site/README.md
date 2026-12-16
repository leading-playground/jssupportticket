# Explore JS Support Ticket in Joomla 6

Desk Lab is an independent, browser-based help desk demo. Use fictional details only.

1. Start in the administrator dashboard. Open **Cannot join the live class** to inspect a high-priority request. Compare it with **Missing workshop recording** and **Update my certificate name**.
2. Choose **Site** in the Playground toolbar. Select **My Tickets** to see the same requests from the customer side. Use **Submit Ticket** to try the request form.
3. Return through **Admin**. To discard local changes and restore the three examples, choose **Reset site** beside Admin and confirm.

## How it works

The [deployment recipe](deploys/jssupportticket.json) installs [JS Support Ticket 1.3.1](https://joomsky.com/download/jssupportticket_jm/jssupportticket_jm.zip) followed by a [small sample installer](installer/script.php). It assigns three fictional requests in the Support department to the initial Joomla administrator. Joomla’s standard `config:set shared_session=1` command lets Site and Admin use the same login within this local demo.

The installer also adds [Cassiopeia styles](installer/user.css) for the workshop support portal. JS Support Ticket provides the main navigation. The original Joomla menu remains in the footer, the Login Form appears for guests and the duplicate breadcrumbs are unpublished.

The [site profile](playground.json) starts immediately and places the reset button beside Admin. The [theme](theme.css) shows Joomla’s animated loader. The header logo comes from the JS Support Ticket package.

Run `bash site/installer/build.sh` with Info-ZIP to rebuild the sample installer. Update the SHA-256 in the recipe after changes. The vendor URL can change contents between releases. For a manual upgrade, verify the vendor ZIP, department and priority IDs before updating its checksum and version.

## Local preview

![Administrator on a fresh launch](screenshots/admin.png)

![Public home page after selecting Site](screenshots/site.png)

## Publish this fork

1. Keep the changes on `main` inside `site/`. Leave the root README and upstream workflows unchanged.
2. Set **Settings → Pages → Source** to **GitHub Actions**. Set the custom domain and wait for **Enforce HTTPS**. Keep Actions disabled until the domain is ready.
3. Use the organisation variable `PLAYGROUND_FORK_PAGES=true`. Check that the [published engine](https://playground.joomengine.org/src/site-features.mjs) includes the `immediate` and `toolbarReset` settings from [Playground #36](https://github.com/joomengine/playground/pull/36).
4. Enable **Publish fork playground**. Choose **Run workflow** on `main` for the first deployment. Open the URL under **Settings → Pages** after both jobs pass.

The four-hour publishing check picks up new Playground engines. Visitors keep their local data until they confirm a reset.

## Keep this demo current

[site/updates.json](updates.json) opts this demo into updates. [site/acceptance.json](acceptance.json) sets the browser checks. With `PLAYGROUND_FORK_PAGES=true`, enable **Refresh fork extensions** and **Sync fork with Playground** once those upstream workflows reach your fork.

The validated baseline is in [packages/](packages/). Builds check the SHA-256 of each archived ZIP and reuse matching demo ZIPs in `site/installer/`. Refresh runs check the version in the JS Support Ticket download daily for stable updates. A temporary checkout must restore the demo, show **Active Tickets** in Admin and **My Tickets** on Site, then return to Admin after Reset. Only passing changes reach `main` and trigger publication. A failed candidate leaves the working version in place.

With `"sync": true`, the fork checks upstream `main` every four hours and preserves `site/`. Set `PLAYGROUND_FORK_SYNC=false` to stop scheduled merges. For workflow changes, sync manually or supply the `PLAYGROUND_SYNC_TOKEN` secret with Contents and Workflows write access.

[How to customise the site folder](https://github.com/joomengine/playground/blob/main/docs/fork-playground.md)
