# Explore JS Support Ticket in Joomla 6

Desk Lab is an independent, browser-based help desk demo. Use fictional details only.

1. Start in the administrator dashboard. Open **Cannot join the live class** to inspect a high-priority request. Compare it with **Missing workshop recording** and **Update my certificate name**.
2. Choose **Site** in the Playground toolbar. Select **My Tickets** to see the same requests from the customer side. Use **Submit Ticket** to try the request form.
3. Return through **Admin**. To discard local changes and restore the three examples, choose **Reset site** beside Admin and confirm.

## How it works

The [deployment recipe](deploys/jssupportticket.json) installs [JS Support Ticket 1.3.1](https://joomsky.com/download/jssupportticket_jm/jssupportticket_jm.zip) followed by a [small sample installer](installer/script.php). It assigns three fictional requests in the Support department to the initial Joomla administrator. Joomla’s standard `config:set shared_session=1` command lets Site and Admin use the same login within this local demo.

The installer also adds [Cassiopeia styles](installer/user.css) for the workshop support portal. JS Support Ticket provides the main navigation. The original Joomla menu remains in the footer, the Login Form appears for guests and the duplicate breadcrumbs are unpublished.

The [site profile](playground.json) starts immediately and places the reset button beside Admin. The [theme](theme.css) shows Joomla’s animated loader. The header logo comes from the JS Support Ticket package.

Run `bash site/installer/build.sh` with Info-ZIP to rebuild the sample installer. Update the SHA-256 in the recipe after changes. The vendor URL can change contents between releases. Verify the vendor ZIP, department and priority IDs before updating its checksum.

## Local preview

![Administrator on a fresh launch](screenshots/admin.png)

![Public home page after selecting Site](screenshots/site.png)

## Publish this fork

1. Keep the changes on `main` inside `site/`. Leave the root README and upstream workflows unchanged.
2. Set **Settings → Pages → Source** to **GitHub Actions**. Set the custom domain and wait for **Enforce HTTPS**. Keep Actions disabled until the domain is ready.
3. Use the organisation variable `PLAYGROUND_FORK_PAGES=true`. Check that the [published engine](https://playground.joomengine.org/src/site-features.mjs) includes the `immediate` and `toolbarReset` settings from [Playground #36](https://github.com/joomengine/playground/pull/36).
4. Enable **Publish fork playground**. Choose **Run workflow** on `main` for the first deployment. Open the URL under **Settings → Pages** after both jobs pass.

The four-hour check picks up a newly published Playground engine. The demo's installer versions stay pinned. To update an extension, verify the latest stable Joomla 6 package, replace the URL and SHA-256 together, and test the administrator and public pages with the compatibility plugin off. Existing local data stays in the browser until you confirm a reset.

[How to customise the site folder](https://github.com/joomengine/playground/blob/main/docs/fork-playground.md)
