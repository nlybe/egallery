# Attach photos on Elgg Entities

![Elgg 5.1](https://img.shields.io/badge/Elgg-5.1-orange.svg?style=flat-square)

This plugin offers users the feature to create galleries and upload photos.

Users can attach a gallery with photos to other Elgg entities and Groups, as well as to add their personal galleries.

Site admin can determine on which entities subtypes users can add photos.

The plugin uses the [DropzoneJS API for Elgg](https://github.com/nlybe/elgg-dropzonejs) plugin for photos upload and elgg-light box for photos navigation.

## Requirements

- Elgg 5.x
- PHP 8.0 or newer
- [dropzonejs_api](https://github.com/nlybe/elgg-dropzonejs) 5.3 or newer, installed and active

PHP extensions:

| Extension | Needed for | Without it |
|---|---|---|
| `gd` (required by Elgg) | Resizing photos | Required |
| `gd` with FreeType support | Watermark | Photos upload normally, without a watermark |
| `exif` | Photo position on maps, date taken, camera details, turning rotated photos upright | These are skipped, and the upgrades which read them stay pending or report an error |

To check a server, run `php -r "var_dump(extension_loaded('exif'), function_exists('imagettftext'));"`, or look at phpinfo, as the command line and the web server can have different settings.

Large photos need enough PHP `memory_limit` for resizing, and `upload_max_filesize` and `post_max_size` have to allow their file size.

Optional plugins:

- [sharemaps](https://github.com/nlybe/Elgg-Sharemaps), to show the photos of a map's gallery on the map
- tidypics, to import its albums

## Installation

Use the following composer command to install the plugin:

```bash
composer require nlybe/egallery
```

## Future Improvements

- Set the map position of several selected photos at once
- Read the position of photos from GPX tracks by the date they were taken, with a time offset for the camera clock
- Show place names instead of coordinates (reverse geocoding)
- Cluster the photo markers on maps (mostly in sharemaps)
- WebP copies and responsive image sizes
- Rotate and crop photos in the browser
- Suggest alternative text and tags at upload with AI, as an opt-in since photos are sent to an external service
