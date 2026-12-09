export const sidebar = [
  {
    label: 'Start Here',
    items: [
      { label: 'Getting started', slug: 'getting-started' },
      { label: 'Choose your stack', slug: 'start/choose-your-stack' },
      { label: 'Project map', slug: 'start/project-map' },
      { label: 'Compatibility', slug: 'start/compatibility' },
    ],
  },
  {
    label: 'Framework Integrations',
    items: [
      { label: 'Overview', slug: 'integrations' },
      {
        label: 'Laravel + Melange',
        badge: { text: 'Primary', variant: 'tip' },
        items: [
          { label: 'Overview', slug: 'integrations/laravel-melange' },
          { label: 'Installation', slug: 'integrations/laravel-melange/installation' },
          { label: 'Configuration', slug: 'integrations/laravel-melange/configuration' },
          { label: 'Schema & tuples', slug: 'integrations/laravel-melange/schema-and-tuples' },
          {
            label: 'Migrations & generation',
            slug: 'integrations/laravel-melange/migrations-and-generation',
          },
          { label: 'Authorization', slug: 'integrations/laravel-melange/authorization' },
          {
            label: 'Querying & search',
            slug: 'integrations/laravel-melange/querying-and-search',
          },
          { label: 'Commands', slug: 'integrations/laravel-melange/commands' },
          { label: 'Testing', slug: 'integrations/laravel-melange/testing' },
          {
            label: 'Production & troubleshooting',
            slug: 'integrations/laravel-melange/production-and-troubleshooting',
          },
        ],
      },
      { label: 'Laravel (driver-agnostic)', slug: 'integrations/laravel' },
      { label: 'Build an integration', slug: 'integrations/building-an-integration' },
    ],
  },
  {
    label: 'FGA Clients',
    items: [
      { label: 'Overview', slug: 'clients' },
      {
        label: 'Melange',
        badge: { text: 'Available', variant: 'success' },
        items: [
          { label: 'Overview & installation', slug: 'clients/melange' },
          { label: 'Configuration', slug: 'clients/melange/configuration' },
          { label: 'Evaluation', slug: 'clients/melange/evaluation' },
          { label: 'Search & debugging', slug: 'clients/melange/search-and-debug' },
          { label: 'Limits & errors', slug: 'clients/melange/limits-and-errors' },
        ],
      },
      { label: 'OpenFGA', badge: { text: 'Wanted', variant: 'caution' }, slug: 'clients/openfga' },
      { label: 'AuthZEN', badge: { text: 'Wanted', variant: 'caution' }, slug: 'clients/authzen' },
      { label: 'SpiceDB', badge: { text: 'Wanted', variant: 'caution' }, slug: 'clients/spicedb' },
      { label: 'Choosing an engine', slug: 'clients/choosing-an-engine' },
    ],
  },
  {
    label: 'Concepts',
    items: [
      { label: 'FGA in 10 minutes', slug: 'concepts/fine-grained-authorization' },
      { label: 'From roles to FGA', slug: 'concepts/roles-to-fga' },
      { label: 'The OpenFGA model', slug: 'concepts/openfga-model' },
      { label: 'Authorization patterns', slug: 'concepts/patterns' },
    ],
  },
  {
    label: 'Packages',
    collapsed: true,
    items: [
      { label: 'Package map', slug: 'packages' },
      { label: 'fga-php/fga', slug: 'packages/fga' },
      { label: 'fga-php/laravel', slug: 'packages/laravel' },
      { label: 'fga-php/melange', slug: 'packages/melange' },
      { label: 'fga-php/melange-laravel', slug: 'packages/melange-laravel' },
    ],
  },
  {
    label: 'Extending',
    collapsed: true,
    items: [
      { label: 'Add a client', slug: 'extending/adding-a-client' },
      { label: 'Add a framework integration', slug: 'extending/adding-a-framework' },
      { label: 'Roadmap', slug: 'extending/roadmap' },
    ],
  },
  {
    label: 'Project',
    collapsed: true,
    items: [
      { label: 'Documentation & deployment', slug: 'project/documentation' },
    ],
  },
];
