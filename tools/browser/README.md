# Local browser harness (نَبْضة store-demo)

Launches a dedicated **local** Chrome process (`C:\Program Files\Google\Chrome\Application\chrome.exe`, v156)
through `playwright-core` with an isolated automation profile under `tools/browser/profiles/`.
It never connects to remote or cloud browsers or to browser extensions. The Claude-in-Chrome extension
connection is NOT used for this project because its device cannot be verified. Output goes to
`tools/browser/out/` (outside the web root).

```
cd D:\local-sites\store-demo-1\tools\browser
node shot.mjs /shop/ shop-desktop.png --full          # screenshot + <name>.json metrics (overflow, broken images, console errors, failed requests)
node shot.mjs /product/x/ p.png --mobile --rm         # iPhone 13 viewport, reduced motion
node run.mjs scripts/my-test.mjs --profile=customer-a '{"foo":1}'   # run a Playwright script (default export receives {page, context, settle, ...})
HEADLESS=1 node shot.mjs ...                          # hide the window (visible by default so the owner can watch)
```

Profiles isolate cookies/logins: use different `--profile` names for different customers/agents.
Only one agent should drive the browser at a time during UI testing.
