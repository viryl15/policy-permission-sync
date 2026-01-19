<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Policy discovery
    |--------------------------------------------------------------------------
    |
    | You can discover policies either by scanning directories or by scanning
    | namespaces. Using paths is the most reliable in real projects.
    |
    | - policy_paths: absolute paths to scan for *Policy.php files.
    | - policy_namespaces: namespaces to scan (used to guess paths under app/).
    |
    | Tip: if you provide custom policy_paths that are NOT under App\Policies,
    | also fill policy_path_namespace_map so the scanner can build FQCNs.
    */

    'policy_paths' => [
        // app_path('Policies'),
    ],

    'policy_namespaces' => [
        'App\\Policies',
    ],

    'policy_path_namespace_map' => [
        // app_path('Policies') => 'App\\Policies',
    ],

    /*
    |--------------------------------------------------------------------------
    | Model inference
    |--------------------------------------------------------------------------
    |
    | By default, a PostPolicy => App\Models\Post.
    | You can override with explicit maps.
    */

    'model_namespace' => 'App\\Models',

    'policy_model_map' => [
        // App\Policies\PostPolicy::class => App\Models\Post::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Abilities
    |--------------------------------------------------------------------------
    */

    'allowed_abilities' => [
        'viewAny',
        'view',
        'create',
        'update',
        'delete',
        'restore',
        'forceDelete',
    ],

    'ability_map' => [
        'viewAny' => 'view_any',
        'forceDelete' => 'force_delete',
    ],

    /*
    |--------------------------------------------------------------------------
    | Permission naming
    |--------------------------------------------------------------------------
    |
    | How to map a policy ability to a permission name.
    |
    | Default: "{resource}.{ability}" (dot-style)
    |
    | Available tokens:
    | - {resource}
    | - {ability}
    |
    | Examples:
    | - "{resource}.{ability}" => posts.view_any
    | - "{resource}:{ability}" => posts:view_any
    | - "{ability}:{resource}" => view_any:posts
    |
    | Notes:
    | - If you enable pruning (--prune), the package tries to extract the
    |   resource part back from permission names using this same pattern.
    |   If your pattern does not contain {resource}, pruning can't be scoped.
    */

    'naming' => [
        'prefix' => '',
        'pattern' => '{resource}.{ability}',
    ],

    'resource' => [
        'plural' => true,
        'snake' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        // Default: auth.defaults.guard
    ],

    /*
    |--------------------------------------------------------------------------
    | Pruning
    |--------------------------------------------------------------------------
    |
    | Pruning is always opt-in (--prune).
    |
    | When pruning, we only delete permissions within the resources that were
    | considered by the current run, unless you specify prune_prefixes.
    */

    'prune_prefixes' => [
        // e.g. ['posts', 'users']
    ],

    'prune_exclude' => [
        // e.g. ['vortexpanel.access']
    ],

    /*
    |--------------------------------------------------------------------------
    | Extras
    |--------------------------------------------------------------------------
    |
    | Extra permissions that should always exist.
    */

    'extra_permissions' => [
        // 'vortexpanel.access',
    ],

    /*
    |--------------------------------------------------------------------------
    | Spatie permission model
    |--------------------------------------------------------------------------
    */

    'permission_model' => Spatie\Permission\Models\Permission::class,
];
