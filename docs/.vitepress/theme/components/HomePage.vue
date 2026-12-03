<script setup lang="ts">
import { ref } from 'vue'
import { withBase } from 'vitepress'

const tab = ref<'participants' | 'errors'>('participants')

const features = [
  { title: 'Generated from the specification', details: 'Services and models follow the official OpenAPI specification of the API v2.', link: '/resources/' },
  { title: 'Typed filters', details: 'One filter object per list, with a setter for each filter.', link: '/guide/services' },
  { title: 'Includes and pagination', details: 'Load the relations in one call, go through every page.', link: '/guide/services' },
  { title: 'Dates in Paris time', details: 'DateTime objects in the timezone of the API, whatever the one of PHP.', link: '/guide/dates' },
  { title: 'Typed exceptions', details: 'One exception per HTTP status, validation errors and rate limits.', link: '/guide/errors' },
  { title: 'Always up to date', details: 'Checked twice a week, regenerated when Dendreo publishes a change.', link: '/resources/' },
]
</script>

<template>
  <div class="home">
    <section class="hero">
      <a class="for-dendreo" href="https://www.dendreo.com/" rel="noopener">
        <span class="logo"><img :src="withBase('/dendreo-logo.png')" alt="Dendreo" width="117" height="39"></span>
        <span class="unofficial">Unofficial PHP SDK, not affiliated with Dendreo</span>
      </a>
      <h1 class="title">The Dendreo API,<br class="desktop-only"> in typed PHP.</h1>
      <p class="tagline">
        Services and models generated from the official OpenAPI specification of the Dendreo API v2. Filters, includes, dates and errors handled for you.
      </p>
      <div class="actions">
        <a class="button brand" :href="withBase('/getting-started/installation')">Get started</a>
        <a class="button alt" href="https://github.com/dimitriBouteille/dendreo-sdk-php">View on GitHub</a>
      </div>
    </section>

    <section class="showcase">
      <div class="panel">
        <div class="tabs" role="tablist" aria-label="Example">
          <button
            id="tab-participants"
            type="button"
            role="tab"
            class="tab"
            :aria-selected="tab === 'participants'"
            aria-controls="panel-participants"
            @click="tab = 'participants'"
          >participants.php</button>
          <button
            id="tab-errors"
            type="button"
            role="tab"
            class="tab"
            :aria-selected="tab === 'errors'"
            aria-controls="panel-errors"
            @click="tab = 'errors'"
          >errors.php</button>
        </div>

        <div v-show="tab === 'participants'" id="panel-participants" role="tabpanel" aria-labelledby="tab-participants">
<pre class="code"><span class="comment">// Participants named Dupont, with their company</span>
$result = (new ParticipantsApi($client))-&gt;index(
    filter: (new ParticipantFilter())-&gt;setNom(<span class="string">'Dupont'</span>),
    include: [<span class="string">'entreprise'</span>],
    sort: [<span class="string">'-created_at'</span>],
);

foreach ($result-&gt;getData() as $participant) {
    echo $participant-&gt;getEntreprise()?-&gt;getRaisonSociale();
}</pre>
          <div class="commands">
            <div><span class="prompt">$</span> composer require dbout/dendreo-sdk-php:^2.0@RC</div>
          </div>
        </div>

        <div v-show="tab === 'errors'" id="panel-errors" role="tabpanel" aria-labelledby="tab-errors">
<pre class="code">try {
    $participants-&gt;store($request);
} catch (ValidationException $e) {
    $e-&gt;getErrors(); <span class="comment">// ['email' =&gt; ['Cet email est déjà utilisé.']]</span>
} catch (RateLimitException $e) {
    sleep($e-&gt;getRetryAfter() ?? <span class="string">10</span>);
}</pre>
        </div>
      </div>
    </section>

    <section class="features">
      <div class="grid">
        <a v-for="feature in features" :key="feature.title" class="feature" :href="withBase(feature.link)">
          <h2 class="feature-title">{{ feature.title }}</h2>
          <p class="feature-details">{{ feature.details }}</p>
        </a>
      </div>
    </section>
  </div>
</template>

<style scoped>
.hero {
  max-width: 820px;
  margin: 0 auto;
  padding: 120px 24px 80px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 28px;
  text-align: center;
}

/* The logo of Dendreo is on a white background (its colors are not readable on the dark theme),
   always next to the "unofficial" notice: the site must not pass for a documentation of Dendreo. */
.for-dendreo {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  padding: 6px 16px 6px 6px;
  border: 1px solid var(--vp-c-divider-strong);
  border-radius: 999px;
  font-size: 13px;
  color: var(--vp-c-text-2);
  text-decoration: none;
  transition: border-color 0.25s, color 0.25s;
}

.for-dendreo:hover {
  border-color: var(--vp-c-text-3);
  color: var(--vp-c-text-1);
}

.for-dendreo .logo {
  display: flex;
  padding: 4px 10px;
  border-radius: 999px;
  background: #ffffff;
}

.for-dendreo img {
  display: block;
  height: 26px;
  width: auto;
}

.title {
  margin: 0;
  font-size: 58px;
  line-height: 1.08;
  font-weight: 500;
  letter-spacing: -0.035em;
  color: var(--vp-c-text-1);
}

.tagline {
  margin: 0;
  max-width: 540px;
  font-size: 18px;
  line-height: 1.65;
  color: var(--vp-c-text-2);
}

.actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 12px;
}

.button {
  display: inline-block;
  padding: 12px 22px;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 500;
  text-decoration: none;
  transition: background-color 0.25s, border-color 0.25s;
}

.button.brand {
  background: var(--vp-c-brand-3);
  color: #ffffff;
}

.button.brand:hover {
  background: var(--vp-c-brand-2);
}

.button.alt {
  border: 1px solid var(--vp-c-border);
  color: var(--vp-c-text-1);
}

.button.alt:hover {
  border-color: var(--vp-c-text-3);
}

.showcase {
  max-width: 820px;
  margin: 0 auto;
  padding: 0 24px 120px;
}

.panel {
  border: 1px solid var(--vp-c-divider-strong);
  border-radius: 12px;
  background: var(--vp-c-bg-alt);
  overflow: hidden;
}

.tabs {
  display: flex;
  gap: 24px;
  padding: 0 24px;
  border-bottom: 1px solid var(--vp-c-divider-strong);
}

.tab {
  padding: 14px 0;
  font-family: var(--vp-font-family-mono);
  font-size: 13px;
  color: var(--vp-c-text-3);
  border-bottom: 1px solid transparent;
  margin-bottom: -1px;
  transition: color 0.25s;
}

.tab:hover {
  color: var(--vp-c-text-1);
}

.tab[aria-selected='true'] {
  color: var(--vp-c-text-1);
  border-bottom-color: var(--vp-c-brand-3);
}

.code {
  margin: 0;
  padding: 28px;
  font-family: var(--vp-font-family-mono);
  font-size: 14px;
  line-height: 1.8;
  color: var(--vp-c-text-1);
  overflow-x: auto;
}

.comment {
  color: var(--vp-c-text-3);
}

.string,
.prompt {
  color: var(--vp-c-brand-1);
}

.commands {
  border-top: 1px solid var(--vp-c-divider-strong);
  padding: 20px 28px;
  font-family: var(--vp-font-family-mono);
  font-size: 13px;
  line-height: 1.8;
  color: var(--vp-c-text-2);
}

.features {
  border-top: 1px solid var(--vp-c-divider);
}

.grid {
  max-width: 1040px;
  margin: 0 auto;
  padding: 88px 24px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  column-gap: 56px;
  row-gap: 44px;
}

.feature {
  display: flex;
  flex-direction: column;
  gap: 8px;
  text-decoration: none;
}

.feature-title {
  margin: 0;
  padding: 0;
  border: 0;
  font-size: 16px;
  font-weight: 500;
  line-height: 1.5;
  letter-spacing: normal;
  color: var(--vp-c-text-1);
  transition: color 0.25s;
}

.feature:hover .feature-title {
  color: var(--vp-c-brand-1);
}

.feature-details {
  margin: 0;
  font-size: 15px;
  line-height: 1.65;
  color: var(--vp-c-text-2);
}

@media (max-width: 640px) {
  .desktop-only {
    display: none;
  }

  .hero {
    padding: 72px 20px 48px;
    gap: 20px;
  }

  .for-dendreo {
    flex-direction: column;
    gap: 8px;
    padding: 8px 16px 10px;
    border-radius: 16px;
  }

  .title {
    font-size: 38px;
    line-height: 1.1;
  }

  .tagline {
    font-size: 16px;
    line-height: 1.6;
  }

  .actions {
    flex-direction: column;
    align-self: stretch;
    padding-top: 8px;
    gap: 10px;
  }

  .button {
    padding: 14px 22px;
    text-align: center;
  }

  .showcase {
    padding: 0 16px 72px;
  }

  .tabs {
    padding: 0 18px;
    gap: 20px;
  }

  .tab,
  .commands {
    font-size: 12px;
  }

  .code {
    padding: 20px 18px;
    font-size: 12px;
    line-height: 1.75;
  }

  .commands {
    padding: 16px 18px;
  }

  .grid {
    padding: 56px 20px;
    row-gap: 32px;
  }
}
</style>
