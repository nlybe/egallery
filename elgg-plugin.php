<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

use Egallery\Elgg\Bootstrap;

require_once(dirname(__FILE__) . '/lib/events.php');
require_once(dirname(__FILE__) . '/lib/functions.php');

return [
    'plugin' => [
        'name' => 'Entities Gallery',
		'version' => '7.8',
		'dependencies' => [
			// optional, the photos of a map's gallery are shown on the map
			'sharemaps' => [
				'must_be_active' => false,
			],
			'dropzonejs_api' => [
				'must_be_active' => true,
                'version' => '>=7.0'
			]
		],
	],	
    'bootstrap' => Bootstrap::class,
	'entities' => [
        [
            'type' => 'object',
            'subtype' => 'entity_gallery',
            'class' => 'EntityGallery',
            'capabilities' => [
				'commentable' => true,
				'searchable' => true,
				'likable' => true,
				'river_emittable' => true,
			],
        ],
        [
            'type' => 'object',
            'subtype' => 'gallery_item',
            'class' => 'GalleryItem',
            'searchable' => false,
            'capabilities' => [
				'commentable' => true,
				'searchable' => true,
				'likable' => true,
			],
        ]
    ],
	'actions' => [
        'egallery/gallery_edit' => [],
		'egallery/gallery_import' => [],
        'egallery/gallery_delete' => [],
		'egallery/gallery_item_delete' => [],
        'egallery/get_latest_item' => [],
        'egallery/gallery_set_cover' => [],
        'egallery/gallery_item_edit' => [],
        'egallery/gallery_item_position' => [],
        'egallery/gallery_item_order' => [],
        'egallery/gallery_items_delete' => [],
        'egallery/gallery_items_access' => [],
        'egallery/gallery_items_edit' => [],
        'egallery/gallery_items_rebuild' => [],
    ],
	'routes' => [
        'edit:object:entity_gallery' => [
			'path' => '/egallery/edit/{guid}',
			'resource' => 'egallery/gallery_edit',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
        ],
        'import:object:entity_gallery' => [
			'path' => '/egallery/import/{guid}',
			'resource' => 'egallery/gallery_import',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
        'view:object:entity_gallery' => [
			'path' => '/egallery/view/{guid}/{title?}',
			'resource' => 'egallery/gallery_view',
		],
        'view:object:gallery_item' => [
			'path' => '/egallery/photo/{guid}/{title?}',
			'resource' => 'egallery/gallery_item_display',
		],
        'view:object:gallery_item:view' => [
			'path' => '/egallery/item/{guid}/{size?}/{file?}',
			'resource' => 'egallery/gallery_item_view',
		],
        'view:object:gallery_item:edit' => [
			'path' => '/egallery/item/edit/{guid}',
			'resource' => 'egallery/gallery_item_edit',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
		'collection:object:entity_gallery:owner' => [
			'path' => '/egallery/owner/{username}',
			'resource' => 'egallery/gallery_owner',
		],
		'collection:object:entity_gallery:all' => [
			'path' => '/egallery',
			'resource' => 'egallery/gallery_all',
		],
		'collection:object:entity_gallery:friends' => [
			'path' => '/egallery/friends/{username}',
			'resource' => 'egallery/gallery_friends',
		],
        'collection:object:entity_gallery:group' => [
            'path' => '/egallery/group/{guid}/{subpage?}',
			'resource' => 'egallery/gallery_group',
            'defaults' => [
                'subpage' => 'all',
            ],
        ],
    ],
	'events' => [
		'entity:url' => [
			'object' => [
				'egallery_object_set_url' => [ 'priority' => 400],
				'egallery_item_object_set_url' => [ 'priority' => 450],
			],
		],
		'register' => [
			'menu:entity' => [
				'egallery_entity_menu_setup' => [],
			],
			'menu:owner_block' => [
				'egallery_gallery_owner_menu' => [],
			],
		],
		'update:after' => [
			'object' => [
				'egallery_tighten_items_access' => [],
			],
		],
		'delete' => [
			'object' => [
				'egallery_delete_item_files' => [],
			],
		],
		'upload' => [
			'file' => [
				'egallery_unique_upload_filename' => [],
			],
		],
		'container_logic_check' => [
			'object' => [
				\Egallery\Elgg\GroupToolContainerLogicCheck::class => [],
			],
		],
		'upload:after' => [
			'dropzonejs_api' => [
				'egallery_item_upload' => [],
			],
		],
		'view_vars' => [
			'object/elements/full' => [
				'egallery_filter_full_view_vars' => [],
			],
		],
		'container_permissions_check' => [
			'object' => [
				'egallery_map_container_permissions' => [],
			],
		],
		'map_photos' => [
			'sharemaps' => [
				'egallery_map_photos' => [],
			],
		],
		'prepare' => [
			'menu:title:object:entity_gallery' => [
				'egallery_title_menu_setup' => [],
			],
		],
	],
    'settings' => [
        'show_description' => 'no',
        'show_url' => 'yes',
		'gallery_url_include_title' => 'yes',
		'gallery_site_menu_item' => 'yes',
		'enable_tidypics_import' => 'no',
		'tidypics_import_admin_only' => 'no',
		'show_photos_on_maps' => 'yes',
		'watermark_text' => '',
	],
	'widgets' => [
		'entity_gallery' => [
			'context' => ['profile', 'dashboard', 'groups'],
		],
	],
	'view_extensions' => [
		'elgg.css' => [
			'egallery/egallery.css' => [],
		],
		'admin.css' => [
			'egallery/egallery_admin.css' => [],
		],
	],
	'upgrades' => [
		\Egallery\Upgrades\ReadPhotoLocations::class,
		\Egallery\Upgrades\ReadPhotoDates::class,
		\Egallery\Upgrades\ReadPhotoCameraInfo::class,
		\Egallery\Upgrades\FixPhotoOrientation::class,
	],
];

