<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Granular Admin Permission Matrix Catalog
    |--------------------------------------------------------------------------
    | Supports both module-level and action-level permissions.
    | Flags 'is_sensitive' indicate higher-level risk operations.
    */
    'modules' => [
        'properties' => [
            'label' => 'Property Listings',
            'icon' => 'fa-building',
            'permissions' => [
                'properties.view'       => ['label' => 'View Properties', 'desc' => 'View listings and details', 'sensitive' => false],
                'properties.create'     => ['label' => 'Create Property', 'desc' => 'Add new property listings', 'sensitive' => false],
                'properties.edit'       => ['label' => 'Edit Property', 'desc' => 'Edit existing property listings', 'sensitive' => false],
                'properties.approve'    => ['label' => 'Approve Property', 'desc' => 'Approve pending property submissions', 'sensitive' => false],
                'properties.reject'     => ['label' => 'Reject Property', 'desc' => 'Reject property with reasons', 'sensitive' => false],
                'properties.publish'    => ['label' => 'Publish / Unpublish', 'desc' => 'Toggle active/pause live status', 'sensitive' => false],
                'properties.delete'     => ['label' => 'Delete Property', 'desc' => 'Permanently delete or trash property', 'sensitive' => true],
                'properties.export'     => ['label' => 'Export Properties', 'desc' => 'Export listing dataset to CSV/Excel', 'sensitive' => false],
            ],
        ],
        'colonies' => [
            'label' => 'Colonies & Townships',
            'icon' => 'fa-map-marked-alt',
            'permissions' => [
                'colonies.view'         => ['label' => 'View Colonies', 'desc' => 'View colony profiles and plots', 'sensitive' => false],
                'colonies.create'       => ['label' => 'Create Colony', 'desc' => 'Register and set up new colonies', 'sensitive' => false],
                'colonies.edit'         => ['label' => 'Edit Colony', 'desc' => 'Update colony details and layout', 'sensitive' => false],
                'colonies.verify'       => ['label' => 'Verify Colony', 'desc' => 'Verify legal & RERA documentation', 'sensitive' => false],
                'colonies.approve'      => ['label' => 'Approve Colony', 'desc' => 'Final approval for public live display', 'sensitive' => false],
                'colonies.reject'       => ['label' => 'Reject Colony', 'desc' => 'Reject a colony submission with a reason', 'sensitive' => false],
                'colonies.publish'      => ['label' => 'Toggle Featured / Active', 'desc' => 'Publish/unpublish live visibility', 'sensitive' => false],
                'colonies.delete'       => ['label' => 'Delete Colony', 'desc' => 'Delete or archive colony project', 'sensitive' => true],
                'colonies.export'       => ['label' => 'Export Colonies', 'desc' => 'Export colonies data to file', 'sensitive' => false],
            ],
        ],
        'users' => [
            'label' => 'Users & Owners',
            'icon' => 'fa-users',
            'permissions' => [
                'users.view'           => ['label' => 'View Users & Owners', 'desc' => 'Browse registered accounts & KYC', 'sensitive' => false],
                'users.create'         => ['label' => 'Create Member', 'desc' => 'Manually register user/owner', 'sensitive' => false],
                'users.edit'           => ['label' => 'Edit Member', 'desc' => 'Update profile, wallet & notes', 'sensitive' => false],
                'users.verify'         => ['label' => 'Verify KYC', 'desc' => 'Approve/verify ID & KYC documents', 'sensitive' => false],
                'users.block'          => ['label' => 'Block / Unblock', 'desc' => 'Suspend account with reason', 'sensitive' => true],
                'users.delete'         => ['label' => 'Delete Member', 'desc' => 'Soft delete or remove member', 'sensitive' => true],
                'users.export'         => ['label' => 'Export Users', 'desc' => 'Export member database to CSV/Excel', 'sensitive' => true],
            ],
        ],
        'brokers' => [
            'label' => 'Brokers & Agencies',
            'icon' => 'fa-handshake',
            'permissions' => [
                'brokers.view'         => ['label' => 'View Brokers', 'desc' => 'View broker profiles and agencies', 'sensitive' => false],
                'brokers.create'       => ['label' => 'Create Broker', 'desc' => 'Onboard new agency or agent', 'sensitive' => false],
                'brokers.edit'         => ['label' => 'Edit Broker', 'desc' => 'Update agency data and ratings', 'sensitive' => false],
                'brokers.verify'       => ['label' => 'Verify Broker License', 'desc' => 'Verify RERA/GST credentials', 'sensitive' => false],
                'brokers.approve'      => ['label' => 'Approve Broker', 'desc' => 'Approve broker onboard request', 'sensitive' => false],
                'brokers.reject'       => ['label' => 'Reject Broker', 'desc' => 'Reject broker application request', 'sensitive' => false],
                'brokers.suspend'      => ['label' => 'Suspend Broker', 'desc' => 'Temporarily suspend broker operations', 'sensitive' => true],
                'brokers.delete'       => ['label' => 'Delete Broker', 'desc' => 'Remove broker account', 'sensitive' => true],
                'brokers.settings'     => ['label' => 'Broker Pricing & Settings', 'desc' => 'Manage fees and limits', 'sensitive' => true],
                'brokers.plans'        => ['label' => 'Broker Subscription Plans', 'desc' => 'Manage plans and tiers', 'sensitive' => false],
            ],
        ],
        'leads' => [
            'label' => 'Leads & Enquiries',
            'icon' => 'fa-user-tag',
            'permissions' => [
                'leads.view'           => ['label' => 'View Leads & Unlocks', 'desc' => 'See buyer leads and unlocks', 'sensitive' => false],
                'leads.manage'         => ['label' => 'Update Follow-ups', 'desc' => 'Change status & assign follow-up', 'sensitive' => false],
                'leads.export'         => ['label' => 'Export Leads', 'desc' => 'Export contacts to spreadsheet', 'sensitive' => true],
            ],
        ],
        'payments' => [
            'label' => 'Payments & Finance',
            'icon' => 'fa-credit-card',
            'permissions' => [
                'payments.view'        => ['label' => 'View Payments & Payouts', 'desc' => 'Audit transactions and orders', 'sensitive' => false],
                'payments.refund'      => ['label' => 'Process Refund', 'desc' => 'Initiate payment refunds', 'sensitive' => true],
                'payments.export'      => ['label' => 'Export Financials', 'desc' => 'Export payment reports & GST', 'sensitive' => true],
                'payments.manage'      => ['label' => 'Manage Plans & Pricing', 'desc' => 'Update consumer plans and pricing', 'sensitive' => false],
            ],
        ],
        'support' => [
            'label' => 'Support & Moderation',
            'icon' => 'fa-headset',
            'permissions' => [
                'support.view'         => ['label' => 'View Support Tickets', 'desc' => 'View complaints & messages', 'sensitive' => false],
                'support.manage'       => ['label' => 'Resolve & Reply', 'desc' => 'Reply, assign, resolve tickets', 'sensitive' => false],
                'support.broadcast'    => ['label' => 'Push Notifications Broadcast', 'desc' => 'Send mass announcements', 'sensitive' => true],
            ],
        ],
        'content' => [
            'label' => 'CMS & Content',
            'icon' => 'fa-file-lines',
            'permissions' => [
                'content.view'         => ['label' => 'View Content', 'desc' => 'View CMS pages, blogs, FAQs', 'sensitive' => false],
                'content.manage'       => ['label' => 'Edit Content', 'desc' => 'Create & publish CMS & blog articles', 'sensitive' => false],
            ],
        ],
        'reports' => [
            'label' => 'Reports & Analytics',
            'icon' => 'fa-chart-line',
            'permissions' => [
                'reports.view'         => ['label' => 'View Analytics Reports', 'desc' => 'View traffic and business KPIs', 'sensitive' => false],
                'reports.manage'       => ['label' => 'Clean Analytics Logs', 'desc' => 'Prune old search logs', 'sensitive' => true],
            ],
        ],
        'settings' => [
            'label' => 'Platform Settings',
            'icon' => 'fa-sliders',
            'permissions' => [
                'settings.view'        => ['label' => 'View System Settings', 'desc' => 'View configurations and parameters', 'sensitive' => false],
                'settings.general'     => ['label' => 'General Business Settings', 'desc' => 'Branding, fees & contact info', 'sensitive' => false],
                'settings.features'    => ['label' => 'Feature Toggles (Rent/Sell/Colony)', 'desc' => 'Enable or disable core modules', 'sensitive' => true],
                'settings.payment'     => ['label' => 'Payment Gateway Secrets', 'desc' => 'Razorpay keys and webhooks', 'sensitive' => true],
                'settings.maintenance' => ['label' => 'Maintenance Mode Controls', 'desc' => 'Put site/API into maintenance', 'sensitive' => true],
                'settings.security'    => ['label' => 'Security & Admin Auth Key', 'desc' => 'Secret access keys & rate limits', 'sensitive' => true],
            ],
        ],
        'cookies' => [
            'label' => 'Cookie Consent & Privacy',
            'icon' => 'fa-cookie-bite',
            'permissions' => [
                'cookie-settings.view'     => ['label' => 'View Cookie Settings', 'desc' => 'View banner configuration and cookie inventory', 'sensitive' => false],
                'cookie-settings.edit'     => ['label' => 'Edit Cookie Settings', 'desc' => 'Update banner text, version, expiry & toggle', 'sensitive' => false],
                'cookie-categories.manage' => ['label' => 'Manage Categories & Cookies', 'desc' => 'Edit categories and add/edit/delete cookies', 'sensitive' => false],
                'cookie-policy.manage'     => ['label' => 'Manage Cookie Policy', 'desc' => 'Update HTML Cookie Policy content & version date', 'sensitive' => false],
                'cookie-consents.view'     => ['label' => 'View Consent Logs', 'desc' => 'Inspect anonymized visitor consent statistics', 'sensitive' => false],
            ],
        ],
        'administration' => [
            'label' => 'Administration & Staff',
            'icon' => 'fa-user-shield',
            'permissions' => [
                'staff.view'           => ['label' => 'View Staff Members', 'desc' => 'Browse admin employees and activity', 'sensitive' => false],
                'staff.create'         => ['label' => 'Create Staff Account', 'desc' => 'Add new employee to portal', 'sensitive' => false],
                'staff.edit'           => ['label' => 'Edit Staff & Permissions', 'desc' => 'Change role, team or status', 'sensitive' => true],
                'staff.assign'         => ['label' => 'Assign Data Scope (Cities/Colonies)', 'desc' => 'Define staff operational boundaries', 'sensitive' => false],
                'staff.delete'         => ['label' => 'Delete / Disable Staff', 'desc' => 'Revoke employee access', 'sensitive' => true],
                'roles.manage'         => ['label' => 'Manage Roles & Matrix', 'desc' => 'Create and edit permission roles', 'sensitive' => true],
                'activity.view'        => ['label' => 'Audit Activity Logs', 'desc' => 'View admin actions history', 'sensitive' => false],
                'data.backup'          => ['label' => 'Database Backup & Tools', 'desc' => 'Generate and download DB dump', 'sensitive' => true],
                'tasks.manage'         => ['label' => 'Internal Tasks & Assignments', 'desc' => 'Assign moderation work to staff', 'sensitive' => false],
                'security.manage'      => ['label' => 'Security Center & Sessions', 'desc' => 'Manage login history & force logout', 'sensitive' => true],
            ],
        ],
    ],

    /*
    | Flattened catalog for backward compatibility & easy array lookups
    */
    'catalog' => [
        // Standard legacy keys (kept so old assignments never break)
        'dashboard.view'       => ['Dashboard Overview', 'View admin dashboard and operational summaries'],
        'listings.view'        => ['Listings: View', 'View rooms, room options and rejection reasons'],
        'listings.manage'      => ['Listings: Manage', 'Create, edit, approve, reject or remove listings'],
        'people.view'          => ['People: View', 'View users and property owners'],
        'people.manage'        => ['People: Manage', 'Create owners and block or unblock accounts'],
        'support.view'         => ['Support: View', 'View complaints, enquiries, alerts and subscribers'],
        'support.manage'       => ['Support: Manage', 'Reply, update and remove support records'],
        'finance.view'         => ['Finance: View', 'View payments, payouts, plans and offers'],
        'finance.manage'       => ['Finance: Manage', 'Process payouts and manage subscription plans'],
        'content.view'         => ['Content: View', 'View blogs, offers, homepage and CMS pages'],
        'content.manage'       => ['Content: Manage', 'Create, edit or delete promotional and website content'],
        'reports.view'         => ['Reports: View', 'View reports and search analytics'],
        'reports.manage'       => ['Reports: Manage', 'Delete search analytics history'],
        'settings.manage'      => ['Settings: Full Manage', 'Manage business, integration and maintenance settings'],
        'data.backup'          => ['Database Backup', 'Create and download database backups'],
        'staff.manage'         => ['Staff & Roles: Manage', 'Create staff and manage role permissions'],
        'activity.view'        => ['Activity Logs: View', 'View administrative activity history'],
        'brokers.view'         => ['Brokers: View', 'View broker profiles and listings'],
        'brokers.manage'       => ['Brokers: Manage', 'Approve, reject, suspend or activate brokers'],
        'brokers.settings'     => ['Brokers: Settings', 'Manage broker module settings and pricing'],
        'brokers.plans.manage' => ['Brokers: Plans', 'Manage broker subscription plans'],

        // Granular Properties
        'properties.view'      => ['Properties: View', 'View properties and details'],
        'properties.create'    => ['Properties: Create', 'Add new properties'],
        'properties.edit'      => ['Properties: Edit', 'Edit property data and pricing'],
        'properties.approve'   => ['Properties: Approve', 'Approve pending property submissions'],
        'properties.reject'    => ['Properties: Reject', 'Reject property listing with notes'],
        'properties.publish'   => ['Properties: Publish/Pause', 'Toggle active/pause status'],
        'properties.delete'    => ['Properties: Delete', 'Delete property listings [Sensitive]'],
        'properties.export'    => ['Properties: Export', 'Export properties data to CSV/Excel'],

        // Granular Colonies
        'colonies.view'        => ['Colonies: View', 'View colony projects and leads'],
        'colonies.create'      => ['Colonies: Create', 'Register new colonies'],
        'colonies.edit'        => ['Colonies: Edit', 'Edit colony details & plots'],
        'colonies.verify'      => ['Colonies: Verify', 'Verify RERA and colony legal status'],
        'colonies.approve'     => ['Colonies: Approve', 'Approve colony for public live viewing'],
        'colonies.reject'      => ['Colonies: Reject', 'Reject a colony submission with a reason'],
        'colonies.publish'     => ['Colonies: Publish/Pause', 'Toggle colony featured/active status'],
        'colonies.delete'      => ['Colonies: Delete', 'Delete or archive colonies [Sensitive]'],
        'colonies.export'      => ['Colonies: Export', 'Export colony projects to CSV/Excel'],

        // Granular Users & Owners
        'users.view'           => ['Users: View', 'Browse user and owner profiles'],
        'users.create'         => ['Users: Create', 'Register new owner/user accounts'],
        'users.edit'           => ['Users: Edit', 'Update member account data and wallet'],
        'users.verify'         => ['Users: Verify KYC', 'Review and approve KYC identity proof'],
        'users.block'          => ['Users: Block/Unblock', 'Suspend user access with reasons [Sensitive]'],
        'users.delete'         => ['Users: Delete', 'Soft delete accounts [Sensitive]'],
        'users.export'         => ['Users: Export', 'Export user contacts [Sensitive]'],

        // Granular Brokers
        'brokers.create'       => ['Brokers: Create', 'Onboard new broker agencies'],
        'brokers.edit'         => ['Brokers: Edit', 'Update broker data and ratings'],
        'brokers.verify'       => ['Brokers: Verify', 'Verify broker license and GST docs'],
        'brokers.approve'      => ['Brokers: Approve', 'Approve broker registration request'],
        'brokers.reject'       => ['Brokers: Reject', 'Reject broker registration request'],
        'brokers.suspend'      => ['Brokers: Suspend', 'Temporarily suspend broker [Sensitive]'],
        'brokers.delete'       => ['Brokers: Delete', 'Remove broker account [Sensitive]'],
        'brokers.plans'        => ['Brokers: Plans', 'Manage broker subscription packages'],

        // Granular Leads
        'leads.view'           => ['Leads: View', 'View buyer inquiries and contact unlocks'],
        'leads.manage'         => ['Leads: Manage', 'Assign and update lead follow-up status'],
        'leads.export'         => ['Leads: Export', 'Export buyer contacts to CSV [Sensitive]'],

        // Granular Payments
        'payments.view'        => ['Payments: View', 'View payments, payouts and transactions'],
        'payments.refund'      => ['Payments: Refund', 'Process customer refunds [Sensitive]'],
        'payments.export'      => ['Payments: Export', 'Export transaction records [Sensitive]'],
        'payments.manage'      => ['Payments: Manage Plans', 'Update consumer plans and pricing'],

        // Granular Support & Broadcast
        'support.broadcast'    => ['Support: Push Broadcast', 'Send broadcast push alerts [Sensitive]'],

        // Granular Settings
        'settings.view'        => ['Settings: View', 'View configurations'],
        'settings.general'     => ['Settings: General', 'Update brand and contact settings'],
        'settings.features'    => ['Settings: Feature Toggles', 'Enable/disable core modules [Sensitive]'],
        'settings.payment'     => ['Settings: Payment Gateway', 'Update payment keys [Sensitive]'],
        'settings.maintenance' => ['Settings: Maintenance Mode', 'Toggle maintenance mode [Sensitive]'],
        'settings.security'    => ['Settings: Security', 'Manage security configs [Sensitive]'],

        // Cookie Consent & Privacy
        'cookie-settings.view'     => ['Cookies: View Settings', 'View cookie consent settings and inventory'],
        'cookie-settings.edit'     => ['Cookies: Edit Settings', 'Update cookie banner texts, expiry and policy version'],
        'cookie-categories.manage' => ['Cookies: Manage Categories', 'Edit cookie categories and manage individual cookies'],
        'cookie-policy.manage'     => ['Cookies: Manage Policy', 'Edit Cookie Policy HTML content'],
        'cookie-consents.view'     => ['Cookies: View Consents', 'View anonymized visitor consent statistics'],

        // Granular Staff & Administration
        'staff.view'           => ['Staff: View', 'View staff accounts and workloads'],
        'staff.create'         => ['Staff: Create', 'Add new admin staff accounts'],
        'staff.edit'           => ['Staff: Edit', 'Edit staff accounts & passwords [Sensitive]'],
        'staff.assign'         => ['Staff: Scope Assignment', 'Assign cities/colonies to staff'],
        'staff.delete'         => ['Staff: Delete', 'Remove staff accounts [Sensitive]'],
        'roles.manage'         => ['Roles: Manage Matrix', 'Configure role permission matrix [Sensitive]'],
        'tasks.manage'         => ['Tasks: Manage', 'Assign and track internal review tasks'],
        'security.manage'      => ['Security: Manage Center', 'Monitor sessions & force logout [Sensitive]'],
    ],

    /*
    | Default suggested enterprise roles
    */
    'roles' => [
        'super_admin' => [
            'name' => 'Super Admin',
            'desc' => 'Full administrative access across entire platform and settings',
            'permissions' => ['*'],
        ],
        'admin' => [
            'name' => 'Operations Admin',
            'desc' => 'High-level operations manager with restricted access to secrets & security',
            'permissions' => [
                'dashboard.view', 'properties.view', 'properties.create', 'properties.edit', 'properties.approve',
                'properties.reject', 'properties.publish', 'properties.export', 'colonies.view', 'colonies.create',
                'colonies.edit', 'colonies.verify', 'colonies.approve', 'colonies.reject', 'colonies.publish', 'colonies.export',
                'users.view', 'users.create', 'users.edit', 'users.verify', 'users.block', 'users.export',
                'brokers.view', 'brokers.create', 'brokers.edit', 'brokers.verify', 'brokers.approve', 'brokers.reject', 'brokers.suspend',
                'leads.view', 'leads.manage', 'leads.export', 'payments.view', 'payments.export',
                'support.view', 'support.manage', 'content.view', 'content.manage', 'reports.view',
                'settings.view', 'settings.general', 'staff.view', 'activity.view', 'tasks.manage',
            ],
        ],
        'property_manager' => [
            'name' => 'Property Manager',
            'desc' => 'Manages properties, moderation, and approvals without system settings access',
            'permissions' => [
                'dashboard.view', 'properties.view', 'properties.create', 'properties.edit',
                'properties.approve', 'properties.reject', 'properties.publish', 'properties.export',
                'leads.view', 'leads.manage', 'reports.view', 'tasks.manage',
            ],
        ],
        'colony_manager' => [
            'name' => 'Colony Manager',
            'desc' => 'Manages colony registrations, verifications and colony inquiries',
            'permissions' => [
                'dashboard.view', 'colonies.view', 'colonies.create', 'colonies.edit',
                'colonies.verify', 'colonies.approve', 'colonies.reject', 'colonies.publish', 'colonies.export',
                'leads.view', 'leads.manage', 'tasks.manage',
            ],
        ],
        'broker_manager' => [
            'name' => 'Broker Manager',
            'desc' => 'Manages broker verifications, profiles, reviews, and broker packages',
            'permissions' => [
                'dashboard.view', 'brokers.view', 'brokers.create', 'brokers.edit',
                'brokers.verify', 'brokers.approve', 'brokers.reject', 'brokers.suspend', 'brokers.plans',
                'tasks.manage', 'reports.view',
            ],
        ],
        'verification_staff' => [
            'name' => 'Verification Officer',
            'desc' => 'Reviews and verifies KYC, owner docs, broker licenses and colony approvals',
            'permissions' => [
                'dashboard.view', 'users.view', 'users.verify', 'brokers.view', 'brokers.verify',
                'colonies.view', 'colonies.verify', 'colonies.reject', 'properties.view', 'tasks.manage',
            ],
        ],
        'finance_officer' => [
            'name' => 'Finance & Accounts Officer',
            'desc' => 'Audits payments, manages plans, processes refunds and exports finance ledgers',
            'permissions' => [
                'dashboard.view', 'payments.view', 'payments.refund', 'payments.export',
                'payments.manage', 'reports.view',
            ],
        ],
        'support_executive' => [
            'name' => 'Customer Support Executive',
            'desc' => 'Handles enquiries, complaints, contact alerts and communication',
            'permissions' => [
                'dashboard.view', 'support.view', 'support.manage', 'users.view',
                'properties.view', 'colonies.view', 'leads.view', 'tasks.manage',
            ],
        ],
    ],
];
