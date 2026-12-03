import type { HeadConfig, PageData } from 'vitepress'

/**
 * Public URL of the site, with a trailing slash.
 * Change it here, and in openapi/docs.php, if the site moves to a custom domain.
 */
export const siteUrl = 'https://dimitribouteille.github.io/dendreo-sdk-php/'

export const siteName = 'dendreo-sdk-php'

export const siteDescription = 'The PHP SDK of the Dendreo API v2: typed services and models generated from the official OpenAPI specification, filters, includes, dates in Paris time and typed exceptions.'

/**
 * Description of each page, used for the search engines and the social previews.
 * They are kept here and not in a frontmatter, so that the Markdown files stay clean on GitHub.
 * The pages of the resources are generated: their description is built from their title.
 */
const descriptions: Record<string, string> = {
  'index.md': siteDescription,
  'getting-started/installation.md': 'Install the Dendreo SDK for PHP with Composer: requirements, API key, account identifier, and the version 1.x for the API v1.',
  'getting-started/quick-start.md': 'Create the client of the Dendreo SDK for PHP and make your first calls: list, retrieve and create participants.',
  'guide/services.md': 'List, retrieve, create, update, delete and restore Dendreo resources with the services of the SDK: filters, include, sort and pagination.',
  'guide/dates.md': 'How the Dendreo SDK for PHP reads and sends dates: date-times without timezone, in Paris time, and dates in the local time of the training centre.',
  'guide/additional-fields.md': 'Read the additional fields of your Dendreo account with the Dendreo SDK for PHP.',
  'guide/errors.md': 'The typed exceptions of the Dendreo SDK for PHP, by HTTP status, the validation errors and the rate limits of the API.',
  'resources/index.md': 'Every resource of the Dendreo API v2 supported by the PHP SDK, with its service and its methods.',
  'upgrade.md': 'Upgrade the Dendreo SDK for PHP from 1.x (API v1) to 2.0 (API v2): client, services, filters, models and exceptions.',
}

/**
 * Canonical URL of a page, matching the clean URLs of the site (no ".html", no "index").
 */
function pageUrl(relativePath: string): string {
  return siteUrl + relativePath.replace(/(^|\/)index\.md$/, '$1').replace(/\.md$/, '')
}

/**
 * Add the description, the canonical URL and the social preview tags to each page.
 */
export function transformPageData(pageData: PageData): void {
  const isResource = pageData.relativePath.startsWith('resources/') && pageData.relativePath !== 'resources/index.md'
  const description = pageData.frontmatter.description
    ?? descriptions[pageData.relativePath]
    ?? (isResource ? `The ${pageData.title} resource of the Dendreo API v2 in the PHP SDK: methods, filters, include and sort values, request fields.` : siteDescription)
  const isHome = pageData.relativePath === 'index.md'
  const title = isHome ? `${siteName} | The PHP SDK of the Dendreo API` : `${pageData.title} | ${siteName}`
  const url = pageUrl(pageData.relativePath)
  const image = `${siteUrl}og-image.png`

  pageData.description = description

  const head: HeadConfig[] = [
    ['link', { rel: 'canonical', href: url }],
    ['meta', { property: 'og:type', content: isHome ? 'website' : 'article' }],
    ['meta', { property: 'og:site_name', content: siteName }],
    ['meta', { property: 'og:title', content: title }],
    ['meta', { property: 'og:description', content: description }],
    ['meta', { property: 'og:url', content: url }],
    ['meta', { property: 'og:image', content: image }],
    ['meta', { property: 'og:image:width', content: '1200' }],
    ['meta', { property: 'og:image:height', content: '630' }],
    ['meta', { property: 'og:image:alt', content: 'dendreo-sdk-php, the PHP SDK of the Dendreo API' }],
    ['meta', { name: 'twitter:card', content: 'summary_large_image' }],
    ['meta', { name: 'twitter:title', content: title }],
    ['meta', { name: 'twitter:description', content: description }],
    ['meta', { name: 'twitter:image', content: image }],
  ]

  if (isHome) {
    head.push(['script', { type: 'application/ld+json' }, JSON.stringify({
      '@context': 'https://schema.org',
      '@type': 'SoftwareSourceCode',
      name: 'dendreo-sdk-php',
      alternateName: 'dbout/dendreo-sdk-php',
      description: siteDescription,
      url: siteUrl,
      codeRepository: 'https://github.com/dimitriBouteille/dendreo-sdk-php',
      programmingLanguage: 'PHP',
      license: 'https://opensource.org/licenses/MIT',
      author: {
        '@type': 'Person',
        name: 'Dimitri Bouteille',
        url: 'https://dimitri-bouteille.fr/',
      },
    })])
  }

  pageData.frontmatter.head ??= []
  pageData.frontmatter.head.push(...head)
}
