<?php
/**
 * Evidence.
 *
 * @package Pagefeather_Site
 */
get_header();
$gh = 'https://github.com/skyphusion-labs/pagefeather/blob/main';
?>
<main id="main" class="shell">
	<div class="page-hero reveal">
		<p class="hero-eyebrow">Ledger</p>
		<h1>Evidence, not <em>claims</em></h1>
		<p class="lede">The <a href="https://github.com/skyphusion-labs/pagefeather/releases/tag/v0.8.0">0.8.0 release notes</a> give the test scores of this release. The runs used a checkout of main, not the published package. The <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.8.0/docs/results/failures/cqjdbq.md">failing tests</a> are listed by name. The results below belong to the builds shown.</p>
	</div>

	<section class="reveal">
		<blockquote class="quote">
			Conformance comes before performance. The upstream WordPress, WooCommerce, and Gutenberg test suites decide what works means.
			<cite><a href="<?php echo esc_url($gh . '/docs/engineering/conformance.md'); ?>">docs/engineering/conformance.md</a></cite>
		</blockquote>
		<div class="prose" style="margin-top:1.5rem;">
			<p>The ledger is <a href="<?php echo esc_url($gh . '/docs/results.md'); ?>">docs/results.md</a>. Each row is one deploy and one test run. A failed deploy stays in the table. A later row may correct an earlier row. The earlier row stays.</p>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Cited here</p>
			<h2>Figures on this site</h2>
		</div>
		<div class="table-wrap">
			<table class="matrix">
				<thead>
					<tr><th>Claim</th><th>Where</th></tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>0.8.0, approach A on Azure: wp 103/118, wc 217/229, wc-api 214/214</strong>; WfP kind a 103/118, 216/229, 214/214; WfP built-in database wp 103/118</td>
						<td>round cqjdbq · c7ee6ba5 · 2026-12-25 · <a href="https://github.com/skyphusion-labs/pagefeather/releases/tag/v0.8.0">release notes</a></td>
					</tr>
					<tr>
						<td><strong>0.8.0, standalone built-in database: wp 103/118</strong>; WooCommerce not run</td>
						<td>round cqaxnr · fad7a247 · 2026-12-25 · <a href="https://github.com/skyphusion-labs/pagefeather/releases/tag/v0.8.0">release notes</a></td>
					</tr>
					<tr>
						<td><strong>Approach A on Azure: wp 19/22, wc 193/229, wc-api 214/214</strong>; WfP kind a 22/22, 192/229, 214/214; b-dosql 19/22, 171/229, 239/244</td>
						<td>rc1212 · RC2 5c54b93d · 2026-12-13 · <a href="https://github.com/skyphusion-labs/pagefeather/blob/v0.5.0/docs/results.md#2232-rc2-conformance-on-azure-mysql-paid-window-w5-sprint-rc1212">docs/results.md</a></td>
					</tr>
					<tr>
						<td><strong>31 statements a request on Azure, 62 on PlanetScale</strong>; same time per statement</td>
						<td>2026-12-12 · <a href="https://github.com/skyphusion-labs/pagefeather/issues/2300#issuecomment-7650106841">#2300</a></td>
					</tr>
					<tr>
						<td><strong>Cached guests about 26 to 30 req/s</strong>, p50 near 200&nbsp;ms</td>
						<td><a href="<?php echo esc_url($gh . '/docs/research/load-152.md'); ?>">docs/research/load-152.md</a> · 2026-11-08</td>
					</tr>
					<tr>
						<td><strong>b-dosql about 5 uncached req/s</strong>; refuse near 100 clients</td>
						<td><a href="<?php echo esc_url($gh . '/docs/research/perf-dosql.md'); ?>">docs/research/perf-dosql.md</a></td>
					</tr>
					<tr>
						<td><strong>43 resets / 49 lost writes</strong> per 1000 server requests</td>
						<td>cf759a · 2026-11-22 · <a href="https://github.com/skyphusion-labs/pagefeather/issues/1022">#1022</a></td>
					</tr>
					<tr>
						<td><strong>wp 18/18</strong>; routes.py 0 failures</td>
						<td>cf759hw · 2026-11-20 · <a href="<?php echo esc_url($gh . '/docs/results.md'); ?>">docs/results.md</a></td>
					</tr>
					<tr>
						<td><strong>woo.py 12/12</strong>, three runs</td>
						<td><a href="<?php echo esc_url($gh . '/docs/results.md'); ?>">docs/results.md</a> · 2026-11-09</td>
					</tr>
					<tr>
						<td><strong>Up to 118 isolates</strong> at 50 concurrent users</td>
						<td><a href="<?php echo esc_url($gh . '/docs/results.md'); ?>">docs/results.md</a> · 2026-11-09</td>
					</tr>
					<tr>
						<td><strong>Install Pass</strong> for b-dosql, WfP, approach A</td>
						<td><a href="<?php echo esc_url($gh . '/docs/results.md'); ?>">docs/results.md</a> · 2026-11-24</td>
					</tr>
					<tr>
						<td><strong>Workers Paid $5/mo</strong>; WfP path $30/mo at rest</td>
						<td><a href="<?php echo esc_url($gh . '/docs/guide/cost.md'); ?>">docs/guide/cost.md</a> · read 2026-11-06</td>
					</tr>
				</tbody>
			</table>
		</div>
	</section>

	<section class="reveal">
		<div class="section-head">
			<p class="section-eyebrow">Live</p>
			<h2>Examples you can open</h2>
		</div>
		<div class="card-grid">
			<article class="card">
				<div class="card-meta"><span class="pill pill--amber">Store</span></div>
				<h3>ggc.sh</h3>
				<p>WooCommerce on this framework. Guest storefront can be cached. Cart, checkout, account, and logged-in pages always run PHP.</p>
				<a class="card-link" href="https://ggc.sh" rel="noopener noreferrer">Open ggc.sh <span aria-hidden="true">→</span></a>
			</article>
			<article class="card">
				<div class="card-meta"><span class="pill pill--teal">Marketing</span></div>
				<h3>www.pagefeather.dev</h3>
				<p>This site. A Cloudflare Worker running b-dosql WordPress on Workers Paid. Deployed with <code class="inline-code">deploy/deploy.sh</code>. <code class="inline-code">MEDIA=1</code>. WooCommerce off.</p>
				<a class="card-link" href="/">Home <span aria-hidden="true">→</span></a>
			</article>
		</div>
	</section>

	<section class="cta-band reveal">
		<div>
			<h2>Read the raw ledger</h2>
			<p>Every plan, date, Wrangler version, command, and result.</p>
		</div>
		<a class="btn btn--primary" href="<?php echo esc_url($gh . '/docs/results.md'); ?>" rel="noopener noreferrer">docs/results.md <span class="btn-arrow" aria-hidden="true">→</span></a>
	</section>
</main>
<?php
get_footer();
