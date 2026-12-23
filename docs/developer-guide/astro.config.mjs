// @ts-check
import starlight from '@astrojs/starlight';
import { defineConfig } from 'astro/config';
import starlightLinksValidator from 'starlight-links-validator';

// Where the site is served from. Astro writes this into every link and file
// address, so a wrong value means a page with no styles. When DocUp builds the
// site, DocUp sets it. Anywhere else, set DOCS_BASE_URL, or leave it out for a
// site at the top of its own address.
const base = process.env.DOCS_BASE_URL ?? '/';

// "Edit this page" links. DocUp sets DOCUP_CONF_EDIT_URL_TEMPLATE during its
// build; it is empty anywhere else, so the link appears only on DocUp.
const editTemplate = process.env.DOCUP_CONF_EDIT_URL_TEMPLATE ?? '';

export default defineConfig({
  site: 'https://docs.example.com',

  base,
  trailingSlash: 'always',

  integrations: [
    starlight({
      title: 'Larder developer guide',
      description: 'Run, change and test Larder, and keep its API reference true.',
      // Checks links written from the root. Relative links are not checked.
      plugins: [starlightLinksValidator({ errorOnRelativeLinks: false })],
      ...(editTemplate.includes('{path}')
        ? { editLink: { baseUrl: editTemplate.split('{path}')[0] } }
        : {}),
      sidebar: [
        { label: 'Overview', slug: 'index' },
        { label: 'Run Larder on your computer', slug: 'local-setup' },
        {
          label: 'Changing Larder',
          items: [
            { label: 'Where things are', slug: 'project-layout' },
            { label: 'Document an endpoint', slug: 'openapi-comments' },
            { label: 'Run the tests', slug: 'testing' },
          ],
        },
        { label: 'Reference', items: [{ label: 'How the documentation is published', slug: 'documentation' }] },
      ],
    }),
  ],
});
