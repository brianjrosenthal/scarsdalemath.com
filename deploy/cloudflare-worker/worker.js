// Cloudflare Worker that serves every {slug}.scarsdalemath.com from the
// DreamHost server, which only knows the main hostname. It also serves the
// site's other names (MAIN_HOST_ALIASES in config.local.php, e.g.
// icecreammath.com): bind it to that domain's routes too, both
// icecreammath.com/* and *.icecreammath.com/*, and it carries them the same way.
//
// DreamHost's managed hosting cannot host a wildcard domain, so Cloudflare
// terminates TLS for *.scarsdalemath.com (Universal SSL) and this Worker,
// bound to the route *.scarsdalemath.com/*, fetches the same path from
// https://scarsdalemath.com and tells PHP which subdomain the visitor used:
//
//   X-Forwarded-Host  the hostname the visitor typed (eve.scarsdalemath.com)
//   X-Site-Proxy-Key  a shared secret; PHP (request_host() in config.php) only
//                     trusts X-Forwarded-Host when this matches
//                     SUBDOMAIN_PROXY_KEY in config.local.php
//
// Bindings (Worker -> Settings -> Variables and Secrets):
//   ORIGIN_HOST  variable  scarsdalemath.com
//   PROXY_KEY    secret    same value as SUBDOMAIN_PROXY_KEY
//
export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    const host = url.hostname.toLowerCase();
    const originHost = (env.ORIGIN_HOST || '').toLowerCase();

    if (!originHost) {
      return new Response('Worker is missing the ORIGIN_HOST variable.', { status: 500 });
    }
    // www is the main site, not a child's subdomain: www.scarsdalemath.com
    // goes to scarsdalemath.com, www.icecreammath.com to icecreammath.com.
    if (host.startsWith('www.')) {
      return Response.redirect('https://' + host.slice(4) + url.pathname + url.search, 301);
    }

    const origin = new URL(url.toString());
    origin.protocol = 'https:';
    origin.hostname = originHost;
    origin.port = '';

    const headers = new Headers(request.headers);
    headers.set('X-Forwarded-Host', host);
    headers.set('X-Site-Proxy-Key', env.PROXY_KEY || '');

    // redirect: 'manual' hands PHP's Location headers (always root-relative
    // paths in this app) straight back to the browser, which resolves them
    // against the subdomain it is on.
    const init = {
      method: request.method,
      headers,
      redirect: 'manual',
    };
    if (request.method !== 'GET' && request.method !== 'HEAD') {
      init.body = request.body;
    }
    return fetch(origin.toString(), init);
  },
};
