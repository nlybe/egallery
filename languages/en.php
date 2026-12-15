<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

return [

    'egallery' => 'Attach photos on Elgg Entities',
    'entity_gallery' => 'Galleries',
    'collection:object:entity_gallery' => 'Galleries',
    'collection:object:gallery_item' => 'Photos',
    'item:object:entity_gallery' => 'Photo Galleries',
    'item:object:gallery_item' => 'Photos',
    'collection:object:about' => 'About', // missing from Elgg
    'entity_gallery:none' => 'No galleries',
    'collection:object:entity_gallery:owner' => '%s\'s Galleries',
    'collection:object:entity_gallery:mine' => 'My galleries',
    'collection:object:entity_gallery:friends' => 'Friends\' galleries',
    'collection:object:entity_gallery:all' => 'Photo Galleries',
    'entity_gallery:menu' => 'Photos',

    // gallery form
    'egallery:add:gallery' => "Add",
    'egallery:add:requiredfields' => 'Fields with an asterisk (*) are required',
    'egallery:add:title' => "Title",
    'egallery:add:title:help' => "Set the title of gallery",
    'egallery:add:value' => "Parent item: '%s'",
    'egallery:add:value:user' => "%s's album",
    'egallery:add:description' => "Description",
    'egallery:add:description:help' => "Enter a description for this gallery.",
    'egallery:add:tags' => "Tags",
    'egallery:add:tags:help' => "Enter some tags",
    'egallery:add:submit' => "Submit",       
    'egallery:save:missing_title' => "Title is missing. Gallery cannot be saved.",
    'egallery:save:success' => "Gallery was successfully saved", 
    'egallery:save:failed' => "Gallery cannot be saved", 
    'egallery:set_cover:success' => "Gallery cover was successfully set", 
    'egallery:set_cover:failed' => "Gallery cover couldn't be set", 
    'egallery:item:add:title' => "Title",
    'egallery:item:add:title:help' => "Set the title of the photo",
    'egallery:item:add:url' => "Image Source (url)",
    'egallery:item:add:url:help' => "Optionally set a url of photo source",
    'egallery:item:add:description' => "Description",
    'egallery:item:add:description:help' => "Optionally set a description",
    'egallery:import:tidypics' => 'Import from tidypics',
    'egallery:import:tidypics:album' => 'Select Album',
    'egallery:import:tidypics:album:note' => 'Select an album to import photos to %s',
    'egallery:import:tidypics:success' => '%s photos imported successfully',
    'egallery:import:tidypics:fail' => 'Import failed - Album empty',
    'egallery:import:tidypics:error' => 'Import is not enabled or the Tidypics plugin is missing',
    'egallery:import:tidypics:egallery:invalid' => 'Invalid gallery',
    'egallery:import:tidypics:egallery:invalid_access' => 'Invalid access',
    'egallery:import:tidypics:album:invalid' => 'Invalid Tidypics album',
    'egallery:import:tidypics:album:invalid_access' => 'You do not have permissions to edit photos from this album',

    // gallery item
    'egallery:item:comment' => "View and comment", 
    'egallery:item:download' => "Download this", 
    'egallery:item:default_title' => 'Edit Gallery Item',
    'egallery:item:edit' => 'Edit item information', 
    'egallery:item:set_cover' => 'Set as Gallery Cover', 
    'egallery:item:save:missing_title' => "Title is missing. This item cannot be saved.",
    'egallery:item:save:url_error' => "The URL is not valid. This item cannot be saved.",
    'egallery:item:url' => "Photo Source", 
    
    // status messages
    'egallery:invalid' => 'Invalid entity or invalid permissions',
    'egallery:invalid_access' => "Invalid access to this action",
    'egallery:onject:disabled' => "Gallery is not enabled for this type of entities: %s",     
    'egallery:item:delete:success' => "Gallery item was successfully deleted", 
    'egallery:item:delete:failed' => "Gallery item cannot be deleted",
    'egallery:item:save:success' => "Gallery item was successfully saved", 
    'egallery:item:save:failed' => "Gallery item cannot be saved", 
    'egallery:invalid_item' => "Invalid item entity",
    'egallery:invalid_gallery' => "Invalid gallery entity",
    'egallery:set_cover:success' => "Gallery cover was successfully set", 
    'egallery:set_cover:failed' => "Gallery cover couldn't be set", 
    'egallery:delete:success' => "Gallery was successfully deleted", 
    'egallery:delete:failed' => "Gallery cannot be deleted",

    // widgets
    'egallery:galleries:more' => 'More galleries',
    'egallery:numbertodisplay' => 'Number of galleries to display',
    'widgets:entity_gallery:description' => "Display photo galleries",

    // river
	'river:object:entity_gallery:create' => '%s created a gallery %s',
    'river:object:entity_gallery:container' => 'Gallery of %s - ',
	'river:object:entity_gallery:comment' => '%s commented on the gallery %s',

    // groups
    'collection:object:entity_gallery:group' => 'Group galleries', 
    'groups:tool:entity_gallery' => 'Enable group photo galleries', 
    'egallery:owner' => "%s's galleries",
    'egallery:add:gallery:groups' => "Add a gallery",
    
    // settings
    'egallery:settings:general:title' => 'General Settings',
    'egallery:settings:photos:title' => 'Attach photos to entities',
    'egallery:settings:photos:intro' => 'Select entities for which to allow attaching photos.',
    'egallery:settings:photos:subtype' => ' (%s)',
    'egallery:settings:show_description' => 'Include Image Description',
    'egallery:settings:show_description:note' => 'Check this if want to include a description for each photo',
    'egallery:settings:gallery_site_menu_item' => 'Add galleries menu item to site menu',
    'egallery:settings:gallery_site_menu_item:note' => 'Check this if want to add Galleries to site menu',
    'egallery:settings:show_url' => 'Include Image Source URL',
    'egallery:settings:show_url:note' => 'Check this if want to include a source url for each photo',
    'egallery:settings:gallery_url_include_title' => "Include title on gallery item URL",
    'egallery:settings:gallery_url_include_title:note' => "The function elgg_get_friendly_title doesn't work good with some languages, so it may raise an invalid URI path issue. In this case uncheck this option to exclude the title from gallery item url.",
    'egallery:settings:tidypics:import' => 'Tidypics import',
    'egallery:settings:tidypics:inactive' => 'The tidypics plugin is not enabled',
    'egallery:settings:enable_tidypics_import' => 'Enable import from tidypics',
    'egallery:settings:enable_tidypics_import:note' => 'Check this if want to enable the import from tidypics albums feature',
    'egallery:settings:tidypics_import_admin_only' => 'Import only from admins',
    'egallery:settings:tidypics_import_admin_only:note' => 'Check this if want to allow only administrators to import from tidypics albums',
    
    'egallery:menu:label' => 'Manage Gallery',
    'egallery:menu:title' => 'Edit %s photo gallery',
    'egallery:photos:view:title' => 'Photos',
    

    // photos on maps
    'egallery:settings:show_photos_on_maps' => "Show photos on maps",
    'egallery:settings:show_photos_on_maps:note' => "Photos with a location, in the gallery of a map of the sharemaps plugin, are shown on the map. Disable it if the positions of the photos should not be revealed.",
    'egallery:upgrade:2026121400:title' => 'Read photo locations',
    'egallery:upgrade:2026121400:description' => 'Saves the location of already uploaded photos, so as to show them on maps.',

    'egallery:item:position:saved' => "The position of the photo was saved",
    'egallery:item:position:removed' => "The photo was removed from the map",
    'egallery:item:position:invalid' => "The position of the photo is not valid",

    // sorting photos
    'egallery:sort:label' => 'Sort photos by:',
    'egallery:sort:newest' => 'Newest first',
    'egallery:sort:oldest' => 'Oldest first',
    'egallery:sort:title_asc' => 'Title A-Z',
    'egallery:sort:title_desc' => 'Title Z-A',

    'egallery:sort:taken' => 'Date taken',
    'egallery:sort:custom' => 'Custom order',
    'egallery:items:select' => "Select this photo",
    'egallery:items:select_all' => "Select all",
    'egallery:items:delete_selected' => "Delete selected",
    'egallery:items:delete:confirm' => "Delete the selected photos? This cannot be undone.",
    'egallery:items:delete:none' => "No photos were selected",
    'egallery:items:delete:success' => "%s photo(s) deleted",
    'egallery:items:delete:partial' => "%s could not be deleted.",
    'egallery:items:delete:failed' => "The selected photos cannot be deleted",
    'egallery:sort:custom:help' => 'Drag the photos to change their order.',
    'egallery:sort:default' => 'Default order of photos',
    'egallery:sort:default:help' => 'The order in which visitors see the photos. They can choose another one on the gallery page. Custom order is set by dragging the photos on the gallery page.',

    'egallery:upgrade:2026121500:title' => 'Read photo dates',
    'egallery:upgrade:2026121500:description' => 'Saves the date taken of already uploaded photos, so as to sort them by it.',
];
