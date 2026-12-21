<?php
/**
 * Get started.
 *
 * @package Pagefeather_Site
 */
get_header();
?>
<main id="main" class="shell">
	<div class="page-hero reveal">
		<p class="hero-eyebrow">Install</p>
		<h1>Get <em>started</em></h1>
		<p class="lede"><a href="https://github.com/skyphusion-labs/pagefeather/releases/tag/v0.7.2">Pagefeather 0.7.2</a> is out (pre-alpha, 2026-12-21). Use Node.js 22 or later to install WordPress in your Cloudflare account. Choose SQLite on Workers Free or MySQL on Workers Paid.</p>
	</div>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Read first</p>
			<h2>Three pages before you build</h2>
		</div>
		<div class="card-grid card-grid--3">
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">1</span></div>
				<h3>Start here</h3>
				<p>Install, login, remove a site.</p>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/v0.7.2/docs/guide/start-here.md">docs/guide/start-here.md <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">2</span></div>
				<h3>Limits</h3>
				<p>Open walls and plan costs.</p>
				<a class="card-link" href="/limits/">On this site <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--violet">3</span></div>
				<h3>Plugins</h3>
				<p>Add, update, remove. Code-locked builds.</p>
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/v0.7.2/docs/guide/plugins-and-themes.md">plugins-and-themes.md <span aria-hidden="true">→</span></a>
			</article>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">One site</p>
			<h2>Built-in database</h2>
			<p class="section-intro">For plain WordPress, set up a workers.dev name and enable R2. Follow the <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.7.2/docs/guide/start-here.md">Workers Free guide</a> to set your account ID and API token. Use an empty directory and a new site name.</p>
		</div>
		<div class="prose">
			<pre class="code-block"><code>npx --yes pagefeather@0.7.2 site add my-blog --token-file ./my-blog.token</code></pre>
			<p>Keep the new site token file private. The CLI checks the name twice, at least two minutes apart. WooCommerce is unsupported on Workers Free.</p>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Also</p>
			<h2>MySQL and multi-site options</h2>
		</div>
		<article class="card" style="margin-bottom:1rem;">
			<div class="card-meta"><span class="pill pill--teal">0.7.2</span><span class="pill pill--violet">Workers Paid</span></div>
			<h3>Connect an existing MySQL database</h3>
			<p>Follow the <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.7.2/docs/guide/start-paid.md">Workers Paid guide</a> first. For Azure, replace the placeholders with your Hyperdrive config ID and database region. Workers Paid and the database have separate costs.</p>
			<pre class="code-block" style="margin-top:0.75rem;"><code>npx pagefeather@0.7.2 site add my-site --db mysql \
  --attach &lt;config-id&gt; --placement azure:&lt;region&gt; \
  --token-file ./my-site.token</code></pre>
		</article>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">WfP</span></div>
				<h3>Many sites</h3>
				<pre class="code-block" style="margin-top:0.75rem;"><code>export SITES="blog"
./deploy/wfp/up.sh
./deploy/wfp/site add news</code></pre>
				<p>Requires Workers for Platforms Paid. Follow the <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.7.2/docs/guide/operator.md">operator guide</a> for setup and site management.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--violet">MySQL</span></div>
				<h3>MySQL from a checkout</h3>
				<pre class="code-block" style="margin-top:0.75rem;"><code>VARIANT=a MYSQL=external \
  MYSQL_HOST=... MYSQL_USER=... MYSQL_PASSWORD=... MYSQL_DATABASE=... \
  PLACEMENT=azure:westus2 \
  HYPERDRIVE_SQL_MODE=ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION \
  WOO_ACTIVE=1 MEDIA=1 BENCH=0 NAME=my-store ./deploy/deploy.sh</code></pre>
				<p>The clone path, pre-alpha. You need Workers Paid and a MySQL 8 or MariaDB server with SSL and port 3306 open to Cloudflare. We recommend Azure Database for MySQL: <code class="inline-code">db create azure</code> makes a per-site database and a least-privilege user, and Hyperdrive checks the server name (<code class="inline-code">VERIFY_IDENTITY</code>). Step by step: <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.7.2/docs/guide/start-here-mysql.md" rel="noopener noreferrer">start-here-mysql.md</a>.</p>
			</article>
		</div>
	</section>

	<section class="cta-band reveal">
		<div>
			<h2>See it running</h2>
			<p>ggc.sh is a WooCommerce store on this framework. This marketing site is a b-dosql WordPress deploy.</p>
		</div>
		<div class="hero-actions" style="margin:0;">
			<a class="btn btn--primary" href="https://github.com/skyphusion-labs/pagefeather" rel="noopener noreferrer">Repository <span class="btn-arrow" aria-hidden="true">→</span></a>
			<a class="btn btn--ghost" href="https://ggc.sh" rel="noopener noreferrer">Live store</a>
		</div>
	</section>
</main>
<?php
get_footer();
