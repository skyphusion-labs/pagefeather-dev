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
		<p class="lede">Use your own Cloudflare account. On Workers Paid with MySQL, one <code class="inline-code">npx</code> command makes a site. For the built-in database, clone the repository and follow the checked path. There is no one-click installer for a built-in database site yet (#401).</p>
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
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/docs/guide/start-here.md">docs/guide/start-here.md <span aria-hidden="true">→</span></a>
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
				<a class="card-link" href="https://github.com/skyphusion-labs/pagefeather/blob/main/docs/guide/plugins-and-themes.md">plugins-and-themes.md <span aria-hidden="true">→</span></a>
			</article>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">One site</p>
			<h2>Built-in database</h2>
			<p class="section-intro">You need git, Node 22+, Terraform 1.5+, Python 3.11+, and a Cloudflare API token with Workers Scripts Edit and Workers R2 Storage Edit. Those two were enough on Workers Free at the 0.5.0 candidate, from deploy to destroy. Account Settings Read is not needed.</p>
		</div>
		<div class="prose">
			<pre class="code-block"><code>git clone https://github.com/skyphusion-labs/pagefeather.git
cd pagefeather
export CLOUDFLARE_API_TOKEN=...
export ACCOUNT_ID=...
VARIANT=b-dosql MEDIA=1 BENCH=0 NAME=my-site ./deploy/deploy.sh</code></pre>
			<p>The script prints the site address. On our test machine (Linux, 4 CPUs) this took about 90 seconds. On a 2 vCPU, 2 GB box it took 219 to 256 seconds. Use b-dosql for WordPress only. We do not recommend WooCommerce on b-dosql until the write-loss defects are fixed (#1022). For a store, use the MySQL path below.</p>
			<p><strong>Admin password</strong></p>
			<pre class="code-block"><code>cd deploy/terraform
terraform workspace select my-site
terraform output -raw admin_password</code></pre>
			<p>Keep that password safe. <code class="inline-code">deploy/terraform/terraform.tfstate.d/</code> holds site secrets. Do not share it or put it in git.</p>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Also</p>
			<h2>Many sites and real stores</h2>
		</div>
		<article class="card" style="margin-bottom:1rem;">
			<div class="card-meta"><span class="pill pill--teal">New in 0.5.0</span><span class="pill pill--violet">Workers Paid</span></div>
			<h3>One MySQL site, one command, no clone</h3>
			<pre class="code-block" style="margin-top:0.75rem;"><code>export CLOUDFLARE_API_TOKEN=... CLOUDFLARE_ACCOUNT_ID=...
npx pagefeather@0.5.0 worker add --kind a my-site \
  --hyperdrive &lt;config-id&gt; --placement azure:&lt;region&gt; \
  --token-file ./my-site.token</code></pre>
			<p>Bring a Hyperdrive config for your MySQL. We recommend Azure Database for MySQL; <code class="inline-code">--planetscale</code> makes a PlanetScale database instead (one Cloudflare bill, slower). The command checks the plan first, refuses a name that exists, and writes the admin password to a file, never the screen. It takes at least 2 minutes. It is not yet measured end to end on a Paid account. Step by step: <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.5.0/docs/guide/start-paid.md" rel="noopener noreferrer">start-paid.md</a>.</p>
		</article>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">WfP</span></div>
				<h3>Many sites</h3>
				<pre class="code-block" style="margin-top:0.75rem;"><code>export SITES="blog"
./deploy/wfp/up.sh
./deploy/wfp/site add news</code></pre>
				<p>Needs Workers for Platforms Paid. Operator flow in <code class="inline-code">docs/guide/operator.md</code>. On a SaaS zone the npm package does the same with no clone: <code class="inline-code">npx pagefeather@0.5.0 wfp site add</code>. The 0.4 spelling without <code class="inline-code">wfp</code> still works until 0.6.0.</p>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--violet">MySQL</span></div>
				<h3>Real store</h3>
				<pre class="code-block" style="margin-top:0.75rem;"><code>VARIANT=a MYSQL=external \
  MYSQL_HOST=... MYSQL_USER=... MYSQL_PASSWORD=... MYSQL_DATABASE=... \
  PLACEMENT=azure:westus2 \
  HYPERDRIVE_SQL_MODE=ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION \
  WOO_ACTIVE=1 MEDIA=1 BENCH=0 NAME=my-store ./deploy/deploy.sh</code></pre>
				<p>The clone path, pre-alpha. You need Workers Paid and a MySQL 8 or MariaDB server with SSL and port 3306 open to Cloudflare. We recommend Azure Database for MySQL: <code class="inline-code">onboard azure</code> makes a per-site database and a least-privilege user, and Hyperdrive checks the server name (<code class="inline-code">VERIFY_IDENTITY</code>). Step by step: <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.5.0/docs/guide/start-here-mysql.md" rel="noopener noreferrer">start-here-mysql.md</a>.</p>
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
