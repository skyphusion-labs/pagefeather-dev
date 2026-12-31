<?php
/**
 * Home: brand-first marketing surface.
 *
 * @package Pagefeather_Site
 */
get_header();
$mark = get_template_directory_uri() . '/assets/img/mark.svg';
?>
<section class="hero">
	<div class="hero-core">
		<img class="hero-mark" src="<?php echo esc_url($mark); ?>" width="96" height="96" alt="Pagefeather">
		<p class="hero-eyebrow">Skyphusion Labs / open source</p>
		<h1>WordPress at the edge.<br><em>In your account.</em></h1>
		<p class="hero-lede">Pagefeather is a multi-edge framework for WordPress and WooCommerce. One engine runs PHP as WebAssembly, and each edge platform gets a thin host layer. Cloudflare Workers is Supported. Bunny.net and Azion are in Preview. Wasmer Edge and Gcore FastEdge are in Research. You keep the tokens, the data, and the bill. There is no hosted funnel and no upsell.</p>
		<p class="hero-lede"><strong><a href="https://github.com/skyphusion-labs/pagefeather/releases/tag/v0.8.0">Pagefeather 0.8.0</a> is out (pre-alpha, 2026-12-26).</strong> It has a new PHP engine. New sites on the default Cloudflare edge now serve their WordPress static files. A failed request on the built-in database undoes more of its changes. Use it for testing. Do not run a live shop on it yet. <a href="/limits/">Read the limits</a>.</p>
		<div class="hero-actions">
			<a class="btn btn--primary" href="/get-started/">Get started <span class="btn-arrow" aria-hidden="true">→</span></a>
			<a class="btn btn--ghost" href="/limits/">Read the limits</a>
			<a class="btn btn--ghost" href="https://github.com/skyphusion-labs/pagefeather" rel="noopener noreferrer">GitHub</a>
		</div>
		<dl class="hero-stats">
			<div class="stat"><dt>Release</dt><dd>0.8.0</dd></div>
			<div class="stat"><dt>License</dt><dd>GPL-2.0</dd></div>
			<div class="stat"><dt>Price</dt><dd>$0</dd></div>
			<div class="stat"><dt>Hosted?</dt><dd>No</dd></div>
			<div class="stat"><dt>Edges</dt><dd>5</dd></div>
		</dl>
	</div>
</section>

<main id="main" class="shell">
	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">New in 0.8.0</p>
			<h2>What changed in this release</h2>
			<p class="section-intro">Do you have a site from 0.7.x? Read <a href="https://github.com/skyphusion-labs/pagefeather/releases/tag/v0.8.0">what to do when you update</a> first. Such a site needs <code class="inline-code">site update</code> with the 0.8.0 package.</p>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">npm package</span></div>
				<h3>Static files work</h3>
				<p>A new <code class="inline-code">site add</code> site on the default Cloudflare edge now serves its CSS, JavaScript and images. <code class="inline-code">site update</code> reads static files back after the upload and exits 1 if that check fails.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">Engine</span></div>
				<h3>New default PHP engine</h3>
				<p>It frees the objects and closes the files that a request leaves open. A request that ends in a fatal error or a timeout can still leave objects in memory.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">Built-in database</span></div>
				<h3>Failed requests undo more</h3>
				<p>If a request has sent nothing outside, a failed write now undoes its database changes. The answer says if something may have stayed. Some cases remain. We tested this locally, not on a hosted site.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--violet">Preview</span></div>
				<h3>Management service</h3>
				<p><code class="inline-code">pagefeather manage</code> runs a service that answers for your sites over HTTP. In 0.8.0 its API cannot update, back up, restore or remove a site. Use the CLI for those.</p>
			</article>
		</div>
		<p style="margin-top:1.25rem;"><a class="card-link" href="https://skyphusion.net/blog/pagefeather-0-8-0/" rel="noopener noreferrer">Read the 0.8.0 post and what comes next <span aria-hidden="true">→</span></a></p>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Supported: Cloudflare</p>
			<h2>Pick the database that fits the store</h2>
			<p class="section-intro">Both Cloudflare paths ship today, and both are measured against stock WordPress. The built-in database path is simple and is for WordPress sites. The MySQL path is for any store.</p>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta">
					<span class="pill pill--teal">b-dosql</span>
					<span class="pill pill--green">Free or Paid</span>
				</div>
				<h3>Built-in database</h3>
				<p>PHP and SQLite live in one Durable Object. You need no MySQL server. Fits WordPress sites. We do not recommend WooCommerce here until the write-loss defects are fixed.</p>
				<ul>
					<li>One writer, one region per site</li>
					<li>About 5 uncached requests a second</li>
					<li>Guest pages can hit the edge cache</li>
				</ul>
				<a class="card-link" href="/how-it-works/">How b-dosql works <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta">
					<span class="pill pill--amber">Approach A</span>
					<span class="pill pill--violet">Workers Paid</span>
				</div>
				<h3>MySQL through Hyperdrive</h3>
				<p>PHP runs in a Worker. MySQL sits outside Cloudflare. Hyperdrive holds the pool. This is the path for a real WooCommerce store. We recommend Azure Database for MySQL. PlanetScale is supported, but slower.</p>
				<ul>
					<li>Scales out across isolates</li>
					<li>You also pay for the MySQL server</li>
					<li>Placement should match the database region</li>
				</ul>
				<a class="card-link" href="/how-it-works/">How approach A works <span aria-hidden="true">→</span></a>
			</article>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Preview and Research</p>
			<h2>More edges</h2>
			<p class="section-intro">In 0.8.0, Bunny.net and Azion are in Preview. Wasmer Edge and Gcore FastEdge are experimental. Use disposable sites for research. Deno runs locally from a checkout only. Cloudflare Workers remains the only supported platform.</p>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">Preview</span><span class="pill pill--teal">Bunny.net</span></div>
				<h3>Bunny Edge Scripting</h3>
				<p>The engine runs in an Edge Script, with Bunny Database (SQLite) or your own MySQL over verified TLS. Media goes to Bunny Storage.</p>
				<ul>
					<li>WordPress browser suite: 17 of 22 on Azure MySQL, 7 of 22 on SQLite</li>
					<li>7 of 7 test checkouts saved an order on Azure MySQL</li>
					<li>SQLite checkout timed out 4 of 7 times: use MySQL for a store</li>
				</ul>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/deploy/bunny/README.md" rel="noopener noreferrer">Bunny guide and limits <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">Preview</span><span class="pill pill--teal">Azion</span></div>
				<h3>Azion Functions</h3>
				<p>Private WordPress and WooCommerce staging behind a Cloudflare Workers gateway, on SQLite snapshots or Azure MySQL through Hyperdrive. A <code class="inline-code">pagefeather azion</code> command runs the whole lifecycle.</p>
				<ul>
					<li>Both backends: admin, publishing, checkout, media, cron and mail passed</li>
					<li>SQLite backup, restore and rollback worked from a packed npm tarball; MySQL has no backup or restore command</li>
					<li>SQLite snapshots capped at 1.9&nbsp;MB; a restored cart write returned 503</li>
				</ul>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/deploy/azion/README.md" rel="noopener noreferrer">Azion guide and limits <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--muted">Research</span><span class="pill pill--violet">Wasmer</span></div>
				<h3>Wasmer Edge (WASIX)</h3>
				<p>A WASIX build of the engine with native PHP MySQL: Wasmer-managed, or Azure over verified TLS. Media on a Wasmer volume, with staged releases and rollback.</p>
				<ul>
					<li>A store order, media and thumbnails survived release, rollback and a restore to a fresh app</li>
					<li>Home page p50 450&nbsp;ms on Azure MySQL</li>
					<li>Uses PHP's development server; plugin installs returned 502</li>
				</ul>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/research/wasmer-edge/README.md" rel="noopener noreferrer">Wasmer guide and limits <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--muted">Research</span><span class="pill pill--rose">Gcore</span></div>
				<h3>FastEdge (standard WASI)</h3>
				<p>WordPress as a standard WASI HTTP component. Writes persist through a bridge to a D1 database in your Cloudflare account. A <code class="inline-code">pagefeather fastedge</code> command adds, updates and rolls back a site.</p>
				<ul>
					<li>Home page 12 of 12, median 448&nbsp;ms</li>
					<li>Post writes, login and the dashboard worked</li>
					<li>Hosted WooCommerce checkout fails (HTTP 532)</li>
				</ul>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/deploy/fastedge/README.md" rel="noopener noreferrer">FastEdge guide and limits <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--muted">Research</span><span class="pill pill--green">Local</span></div>
				<h3>Deno, on your machine</h3>
				<p>One WordPress site on a loopback address, with the pinned engine and a local SQLite database. It is the lab the Bunny path grew from.</p>
				<ul>
					<li>Boot and first page median 662&nbsp;ms (macOS arm64)</li>
					<li>No scheduled jobs, mail or WooCommerce</li>
					<li>Local only, not a host</li>
				</ul>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/runtime/deno/README.md" rel="noopener noreferrer">Deno guide <span aria-hidden="true">→</span></a>
			</article>
		</div>
		<p style="margin-top:1.25rem;"><a class="card-link" href="https://skyphusion.net/blog/pagefeather-experimental-edges/" rel="noopener noreferrer">Read the write-up <span aria-hidden="true">→</span></a></p>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Measured</p>
			<h2>What is solid today</h2>
			<p class="section-intro">A README cell is not a measurement. Each figure below has a deploy and a test row in the ledger.</p>
		</div>
		<blockquote class="quote">
			Cached guest reads ran about 26 to 30 requests a second per site, with a p50 near 200&nbsp;ms. That is a lower bound set by the test client.
			<cite>docs/load-152.md · 2026-11-08</cite>
		</blockquote>
		<div class="card-grid" style="margin-top:1rem;">
			<article class="card">
				<div class="card-meta"><span class="pill pill--green">Measured</span></div>
				<h3>Approach A conformance</h3>
				<p>For 0.8.0, on Azure MySQL: WordPress 103 of 118, WooCommerce 217 of 229, and the WooCommerce REST API 214 of 214. Stock WordPress passed 118 of 118, 218 of 229 and 211 of 214 in an earlier run (#3133). One run per arm, from a checkout of main and not the published package (round cqjdbq, 2026-12-25).</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">Measured</span></div>
				<h3>Workers for Platforms, kind a</h3>
				<p>Same round: WordPress 103 of 118, WooCommerce 216 of 229, REST API 214 of 214. The built-in database also passed 103 of 118 WordPress tests. Its WooCommerce suites were not run in this round.</p>
			</article>
		</div>
		<p style="margin-top:1.25rem;"><a class="card-link" href="/evidence/">Open the evidence page <span aria-hidden="true">→</span></a></p>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Product truth</p>
			<h2>Where it stops</h2>
			<p class="section-intro">Friendly never means selling. Read these before you design a store around this stack.</p>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--rose">Tracked limit</span><span class="pill pill--amber">#1572</span></div>
				<h3>WooCommerce on b-dosql</h3>
				<p>We do not recommend WooCommerce here until the write-loss defects are fixed. Under WooCommerce load the Durable Object isolate can reset for memory and lose a write. The site then shows an error; it never says "saved" for a lost write. On the 0.5.0 candidate it passed 171 of 229 WooCommerce tests. Any store uses MySQL.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">#1169</span><span class="pill pill--violet">Cold start</span></div>
				<h3>Approach A cold isolates</h3>
				<p>A first request on a cold isolate costs 3 to 9&nbsp;s more at the client. Checkout time is mostly database time today.</p>
			</article>
		</div>
		<p style="margin-top:1.25rem;"><a class="card-link" href="/limits/">Full limits list <span aria-hidden="true">→</span></a></p>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">This site</p>
			<h2>A live Worker, not a VPS</h2>
			<p class="section-intro">If you come from LAMP or cPanel: this site is not a virtual machine and not a shared host panel. It is WordPress on a Cloudflare Worker. The layout and bindings live in config you deploy with <code class="inline-code">deploy/deploy.sh</code> (Terraform plus Wrangler). That is infrastructure as code. Your Cloudflare account owns the Worker.</p>
			<p class="section-intro" style="margin-top:0.75rem;"><code class="inline-code">www.pagefeather.dev</code> uses the built-in database path (b-dosql) on Workers Paid. Media is in R2. WooCommerce is off.</p>
		</div>
		<figure class="figure">
			<svg class="arch-svg" viewBox="0 0 980 280" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Architecture sketch: visitor to edge cache to Durable Object with SQLite, media in R2">
				<defs>
					<linearGradient id="ag" x1="0" y1="0" x2="1" y2="1">
						<stop stop-color="#2dd4bf"/><stop offset="1" stop-color="#fbbf24"/>
					</linearGradient>
				</defs>
				<rect width="980" height="280" rx="16" fill="#0c1220"/>
				<rect x="40" y="90" width="140" height="70" rx="10" fill="#111827" stroke="#1e2d45"/>
				<text x="110" y="130" text-anchor="middle" fill="#e8edf5" font-family="DM Sans, sans-serif" font-size="14">Visitor</text>
				<path d="M190 125h70" stroke="url(#ag)" stroke-width="2"/>
				<polygon points="260,125 250,120 250,130" fill="#2dd4bf"/>
				<rect x="270" y="70" width="180" height="110" rx="10" fill="#111827" stroke="#2dd4bf" stroke-opacity="0.45"/>
				<text x="360" y="115" text-anchor="middle" fill="#2dd4bf" font-family="JetBrains Mono, monospace" font-size="11">EDGE CACHE</text>
				<text x="360" y="138" text-anchor="middle" fill="#7b8da8" font-family="DM Sans, sans-serif" font-size="13">guest HIT</text>
				<path d="M450 125h60" stroke="#1e2d45" stroke-width="2" stroke-dasharray="4 4"/>
				<rect x="520" y="55" width="240" height="140" rx="12" fill="#111827" stroke="url(#ag)"/>
				<text x="640" y="100" text-anchor="middle" fill="#e8edf5" font-family="Instrument Serif, serif" font-size="20">Durable Object</text>
				<text x="640" y="128" text-anchor="middle" fill="#7b8da8" font-family="DM Sans, sans-serif" font-size="13">PHP + SQLite (b-dosql)</text>
				<text x="640" y="154" text-anchor="middle" fill="#4a5d78" font-family="JetBrains Mono, monospace" font-size="11">ONE WRITER · ONE REGION</text>
				<path d="M760 125h50" stroke="#1e2d45" stroke-width="2"/>
				<rect x="820" y="90" width="120" height="70" rx="10" fill="#111827" stroke="#fbbf24" stroke-opacity="0.5"/>
				<text x="880" y="130" text-anchor="middle" fill="#fbbf24" font-family="JetBrains Mono, monospace" font-size="12">R2 MEDIA</text>
			</svg>
			<figcaption>b-dosql sketch -- this marketing site's path</figcaption>
		</figure>
	</section>

	<section class="cta-band reveal">
		<div>
			<h2>Clone it. Deploy it.</h2>
			<p>One command builds WordPress on your Cloudflare account, the supported edge. Start with the checked path.</p>
		</div>
		<div class="hero-actions" style="margin:0;">
			<a class="btn btn--primary" href="/get-started/">Start here <span class="btn-arrow" aria-hidden="true">→</span></a>
			<a class="btn btn--ghost" href="https://ggc.sh" rel="noopener noreferrer">See a live store</a>
		</div>
	</section>
</main>
<?php
get_footer();
