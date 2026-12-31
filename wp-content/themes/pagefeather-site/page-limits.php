<?php
/**
 * Limits.
 *
 * @package Pagefeather_Site
 */
get_header();
?>
<main id="main" class="shell">
	<div class="page-hero reveal">
		<p class="hero-eyebrow">Product truth</p>
		<h1>Limits you should <em>know</em></h1>
		<p class="lede"><strong>Rollback and restore in 0.8.0.</strong> Do not leave a site on an older release after a rollback from 0.8.0. <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.8.0/docs/guide/limits.md#do-not-leave-a-site-on-an-older-release-after-a-rollback-from-080-4356">Read why</a>. A standalone SQLite restore can stop with HTTP 404 on the first import. Verify the partial site name and follow the <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.8.0/docs/guide/operator.md#recover-a-standalone-worker">recovery steps</a> before you retry with a new name.</p>
	</div>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">b-dosql</p>
			<h2>Built-in database walls</h2>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">Throughput</span></div>
				<h3>One Durable Object</h3>
				<p>One writer and one region. About 5 uncached requests a second. Near 100 clients the object refuses.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--rose">#1022</span></div>
				<h3>Woo under load</h3>
				<p>We do not recommend WooCommerce here until the write-loss defects are fixed. Isolate memory resets can lose a write under WooCommerce load (#1572); the site shows an error, never a false "saved". WooCommerce does not install on Workers Free (#2178). Any store uses MySQL through Hyperdrive.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">Bundle</span></div>
				<h3>Plugin size</h3>
				<p>Upload gate is 62&nbsp;MiB uncompressed. WooCommerce alone is about 58.3&nbsp;MiB. Some large plugins do not fit.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--violet">Memory</span></div>
				<h3>How many plugins fit</h3>
				<p>A per-request memory limit on heavy admin pages. Plan for it before you stack the suite.</p>
			</article>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Approach A</p>
			<h2>MySQL path walls</h2>
		</div>
		<div class="table-wrap">
			<table class="matrix">
				<thead>
					<tr><th>Topic</th><th>What you see</th><th>Issue</th></tr>
				</thead>
				<tbody>
					<tr><td><strong>Cold isolate</strong></td><td>First request costs 3 to 9&nbsp;s more at the client</td><td>#1169</td></tr>
					<tr><td><strong>Checkout</strong></td><td>The order POST takes 4.8 to 6.8&nbsp;s; the order is placed</td><td>#1218</td></tr>
					<tr><td><strong>Admin edits</strong></td><td>A product save takes about 2 to 3&nbsp;s (118 queries)</td><td>#1078</td></tr>
					<tr><td><strong>REST batch</strong></td><td>About 1.9&nbsp;s per product in a REST product batch</td><td>#1119</td></tr>
					<tr><td><strong>Order email burst</strong></td><td>Cron sends one queued email a minute; a burst of about 700 orders delays the last by about 31&nbsp;h</td><td>#1120</td></tr>
					<tr><td><strong>Media cache</strong></td><td>Uploaded images skip the edge cache: 142 to 219&nbsp;ms each from LAX</td><td>#1418</td></tr>
					<tr><td><strong>Cache purges</strong></td><td>5 a minute per Cloudflare account</td><td>#699</td></tr>
					<tr><td><strong>Cache MISS</strong></td><td>Uncached guest product page can be slow far from the DB</td><td>#1277</td></tr>
					<tr><td><strong>Query bound</strong></td><td>One MySQL query may take at most 30&nbsp;s by default</td><td>#1359</td></tr>
					<tr><td><strong>PlanetScale</strong></td><td>Supported but slower: no triggers, so a page runs about twice the queries (62 against 31 on Azure)</td><td>#2083</td></tr>
					<tr><td><strong>Kind a import</strong></td><td>WfP kind a <code class="inline-code">site update</code> with <code class="inline-code">IMPORT_*</code> goes live but ends with exit 1 and records no build inputs</td><td>#2511</td></tr>
					<tr><td><strong>Coverage</strong></td><td>Azure (eastus, westus2) and PlanetScale (us-east) measured. <code class="inline-code">onboard aws</code> and <code class="inline-code">onboard gcp</code> have offline tests only. The container path (c1) was not run</td><td>#2489</td></tr>
				</tbody>
			</table>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Plans</p>
			<h2>What each plan buys</h2>
		</div>
		<div class="card-grid card-grid--3">
			<article class="card">
				<div class="card-meta"><span class="pill pill--green">Free</span></div>
				<h3>Workers Free</h3>
				<p>b-dosql WordPress. WooCommerce does not install on Free (#2178). Approach A installer is refused. Editing a WooCommerce store does not fit Free memory.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">$5/mo</span></div>
				<h3>Workers Paid</h3>
				<p>$5 a month for Workers. The MySQL option also needs your MySQL bill. Azure B1ms is about $14.71 a month, B2s about $53.32; one server can hold many sites. PlanetScale PS-10 is about $39 on the Cloudflare bill.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">$30/mo</span></div>
				<h3>Workers for Platforms</h3>
				<p>$30 a month at rest for two or more sites (WfP Paid $25 plus Workers Paid $5).</p>
			</article>
		</div>
		<p class="prose" style="margin-top:1.25rem;">
			Full tables with Cloudflare source links live in
			<a href="https://github.com/skyphusion-labs/pagefeather/blob/main/docs/guide/cost.md">docs/guide/cost.md</a>
			and
			<a href="https://github.com/skyphusion-labs/pagefeather/blob/main/docs/guide/limits.md">docs/guide/limits.md</a>.
		</p>
	</section>

	<section class="cta-band reveal">
		<div>
			<h2>Still a fit?</h2>
			<p>If the limits match your site, install on your own account.</p>
		</div>
		<a class="btn btn--primary" href="/get-started/">Get started <span class="btn-arrow" aria-hidden="true">→</span></a>
	</section>
	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Preview and Research edges</p>
			<h2>Bunny.net, Wasmer, FastEdge, Azion and Deno walls</h2>
			<p class="section-intro">In 0.8.0, Bunny.net and Azion are in Preview. Wasmer Edge and Gcore FastEdge are experimental. Use disposable sites for research. Deno runs locally from a checkout only. Cloudflare Workers remains the only supported platform.</p>
		</div>
		<div class="table-wrap">
			<table class="matrix">
				<thead>
					<tr><th>Platform</th><th>What you see</th><th>Status</th></tr>
				</thead>
				<tbody>
					<tr><td><strong>Bunny.net</strong></td><td>WordPress browser suite 17 of 22 on Azure MySQL and 7 of 22 on Bunny Database. WooCommerce and Gutenberg suites not run.</td><td>Preview</td></tr>
					<tr><td><strong>Bunny.net</strong></td><td>SQLite checkout: 4 of 7 timed out, and the orders still saved. Use MySQL for any checkout test.</td><td>Test only</td></tr>
					<tr><td><strong>Bunny.net</strong></td><td>Azure MySQL needs a firewall rule for each Bunny egress range. Reach from every Bunny location is not verified.</td><td>Open</td></tr>
					<tr><td><strong>Wasmer</strong></td><td>Runs on PHP's development HTTP server. A supported path needs a production HTTP host.</td><td>Research</td></tr>
					<tr><td><strong>Wasmer</strong></td><td>Media uploads need a Wasmer volume, offered in one region only. No conformance suite run.</td><td>Open</td></tr>
					<tr><td><strong>Wasmer</strong></td><td>Managed MySQL TLS runs with chain checks off (Wasmer uses a private CA). Plugin installs in the lifecycle check returned HTTP 502. A probe from Wasmer in Roubaix to Azure MySQL timed out.</td><td>Open</td></tr>
					<tr><td><strong>FastEdge</strong></td><td>WooCommerce checkout returns HTTP 532 when hosted (execution and memory limits). It passed only in local runners.</td><td>Open</td></tr>
					<tr><td><strong>FastEdge</strong></td><td>Writes need a bridge to a D1 database in your Cloudflare account. The full browser bundle in one app exceeded the memory limit; split apps work. The CLI needs a prebuilt component and a relay you set up.</td><td>Research</td></tr>
					<tr><td><strong>Azion</strong></td><td>Runs behind a Cloudflare Workers gateway. SQLite snapshots are capped at 1,900,000 bytes.</td><td>Preview</td></tr>
					<tr><td><strong>Azion</strong></td><td>On a restored SQLite site, a new cart write returned HTTP 503. A first seed or dashboard request sometimes needed a retry.</td><td>Open</td></tr>
					<tr><td><strong>Deno</strong></td><td>One local site on a loopback address. No scheduled jobs, mail or WooCommerce.</td><td>Research, local only</td></tr>
				</tbody>
			</table>
		</div>
	</section>
</main>
<?php
get_footer();
