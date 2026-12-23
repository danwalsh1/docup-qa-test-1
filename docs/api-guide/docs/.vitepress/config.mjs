import { defineConfig } from 'vitepress';

// Where the site is served from. VitePress writes this into every link and file
// address, so a wrong value means a page with no styles. When DocUp builds the
// site, DocUp sets it. Anywhere else, set DOCS_BASE_URL, or leave it out for a
// site at the top of its own address.
const base = process.env.DOCS_BASE_URL ?? '/';

// "Edit this page" links, only when DocUp builds the site. DocUp sets
// DOCUP_EDIT_URL_TEMPLATE, with {path} from the repository's root, and
// DOCUP_CONF_PATH, the configuration's folder such as /docs/api-guide/docs/.vitepress/.
// VitePress's :path starts at the pages' folder, the one above .vitepress.
const repoTemplate = process.env.DOCUP_EDIT_URL_TEMPLATE ?? '';
const pagesFolder = (process.env.DOCUP_CONF_PATH ?? '').replace(/^\/+/, '').replace(/\.vitepress\/?$/, '');
const editPattern = repoTemplate.includes('{path}') ? repoTemplate.split('{path}').join(`${pagesFolder}:path`) : '';

export default defineConfig({
  title: 'Larder API guide',
  description: 'Write programs that keep track of a household pantry with the Larder API.',
  lang: 'en-GB',

  base,

  // The default, stated: a dead link stops the build.
  ignoreDeadLinks: false,

  themeConfig: {
    nav: [{ text: 'Guide', link: '/' }, { text: 'Changelog', link: '/changelog' }],
    sidebar: [
      { text: 'Overview', link: '/' },
      {
        text: 'Concepts',
        items: [
          { text: 'Locations, items and units', link: '/concepts' },
          { text: 'Requests and errors', link: '/requests-and-errors' },
          { text: 'Paging and filtering', link: '/paging-and-filtering' },
        ],
      },
      {
        text: 'Recipes',
        items: [
          { text: 'Do a stocktake', link: '/recipes/stocktake' },
          { text: 'Plan the weekly shop', link: '/recipes/weekly-shop' },
        ],
      },
      { text: 'Changelog', link: '/changelog' },
    ],
    outline: [2, 3],
    ...(editPattern ? { editLink: { pattern: editPattern } } : {}),
  },
});
