# Deploy gopinathalankar.in

Under GitHub Settings > Secrets and variables > Actions, set only these repository secrets.

- FTP_HOST is the bare hostname matching the FTPS certificate.
- FTP_USERNAME is the deployment account.
- FTP_PASSWORD is its password.

Before pushing to main, back up the existing files and database. Confirm the FTP login opens directly in the Laravel project root (public_html containing artisan). The workflow uploads to / using explicit FTPS on port 21. The domain must expose only public_html/public. If the web root is public_html itself, correct the hosting configuration before deploying.

Keep the production .env, writable storage and bootstrap/cache directories, and any public/storage link on the server. Ensure PHP 8.2 or compatible newer PHP and a compatible database. GitHub builds and uploads vendor. The first upload may take longer. Keep .gopinathalankar-sync.json for incremental updates. Files removed from the release may be deleted on subsequent syncs.

PRs to main run tests. Pushes to main and manual runs on main deploy only for bnspiretechnologies. Keep the production environment restricted to main. Direct pushes skip the PR tests.

The workflow checks /up after transfer. It cannot run server-side Artisan commands. Handle database migrations separately and clear stale Laravel caches through the hosting panel or terminal when needed. Uploads are in place with no automatic rollback.
