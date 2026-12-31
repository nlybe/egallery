# Change Log

## 7.8 (Dec 2026)

- Upgraded for Elgg 7.x compatibility (requires PHP 8.3); Elgg 6.x is no longer supported
- Galleries are shown in the activity again (`river_emittable` capability)

## 6.7.0 (Dec 2026)
Upgraded for Elgg 6.x compatibility. Requires Elgg 6, PHP 8.1 and DropzoneJS API 6.0

- Convert the JavaScript from AMD to ES modules
- Make GalleryItem::delete() compatible with Elgg 6, so photos go to the trash and can be restored along with their group
- Also check trashed photos before removing a shared original, and when restricting the access of a gallery
- Fix sorting of photos by title, which had no effect
- Fix the styles of the plugin settings page not being loaded
- Fix dragging photos sideways not changing their custom order

## 5.6.0 (Dec 2026)
Integration with [sharemaps](https://github.com/nlybe/Elgg-Sharemaps) plugin, so photos in the gallery of a sharemaps map are shown on the map, and the map owner can correct their positions.

- Read the GPS position from the EXIF data of the original at upload and tidypics import, and save it as geo:lat / geo:long
- Add the "Read photo locations" upgrade for photos uploaded before 
- Answer the sharemaps "map_photos" event with the located photos, with setting "Show photos on maps" to turn it off
- Only the owner of a map (and admins) can add a gallery or photos to it
- Fix the upload handler failing on refused or failed uploads
- Read the camera, lens, focal length, aperture, exposure and ISO from the EXIF data at upload and tidypics import, and show them with the date taken on the photo page
- Add a gallery setting to show or hide the date taken and camera data of its photos
- Add the "Read photo camera data" upgrade for photos uploaded before
- Add alternative text and photographer credit to photos; the alternative text is used as the image alt, falling back to the title, also on the image of the popup view
- Add English and Greek strings
- Add selecting several photos of a gallery and deleting them with one click
- Add sorting of the photos of a gallery: newest, oldest, date taken, title A-Z, title Z-A and custom order
- Added mass photos deletion on gallery
- Change who can see several selected photos of a gallery at once
- Set the credit and add tags to several selected photos at once
- Load thumbnails lazily
- Show photos with an EXIF orientation upright, and add the "Fix photo orientation" upgrade for photos uploaded before
- Add a slideshow button to the popup view
- Filter the photos of a gallery by tag
- Add a text watermark on the larger copies of photos, set in the plugin settings, and "Update watermark" for existing photos
- Restrict the photos too when the access of their gallery is restricted
- Do not let proxies cache photos which are not public
- Remove the files of photos also when their gallery, group or other container is deleted
- Keep the existing copies of a photo when resizing fails, and remove uploads which cannot be resized
- Fix the "show description" setting appearing enabled when it is disabled
- Give each original a unique filename, so as files with the same name do not overwrite each other
- The edit actions accept only galleries and photos, and photos can be moved only to a gallery
- Require Elgg 5.x
- No gallery pages, menu link or new galleries in groups which have galleries turned off
- Show an error when an uploaded file cannot be processed
- Return "not found" for missing images and entities, and fix a warning on commenting checks

## 5.5.2 (Aug 2023)

- Improve error messages and redirects
- Minor fix for entity description

## 5.5.1 (June 2023)

- Renamed hooks.php to events.php

## 5.5 (June 2023)

- Upgraded for Elgg 5.x compatibility

## 4.4.1 (June 2023)

- Replaced the deprecated function **get_registered_entity_types()** with **elgg_entity_types_with_capability()**

## 4.4 (June 2023)
- Added option to exclude the title from gallery item url
- Gallery is not displayed when is empty
- Added menu item for "my galleries"
- Added widget for galleries
- Added site menu item for galleries
- Added friend's galleries
- Added new gallery creation to the river
- Added rss for galleries
- Added option to import photos from tidypics
- Added photo view page and made it likeable, commentable, searchable
- Added support for groups
- Added Greek translations
- Fixed gallery and photos removal
- Fixed the gallery cover feature
- Fixed gallery comments

## 4.3 (Apr 2023)

- Upgraded for Elgg 4.3.x compatibility
- Code cleanup

## 3.2 (June 2020)

- Minor fixes
- Documentation update

## 3.1 (March 2020)

- Option to add description to photos, if enabled in settings.
- Option to add url as source for each photo, if enabled in settings.
- Several code improvements.

## 3.0 (Aug 2019)

Initial release
