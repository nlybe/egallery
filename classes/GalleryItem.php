<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

class GalleryItem extends ElggFile {

    const SUBTYPE = "gallery_item";
    
    protected $meta_defaults = [
        "title"             => NULL,
        "description"       => NULL,
    ];

    protected function initializeAttributes() {
        parent::initializeAttributes();

        $this->attributes["subtype"] = self::SUBTYPE;
        $this->attributes['access_id'] = ACCESS_PRIVATE;
    }

    /**
     * Check if the gallery item has URL and it's valid
     * 
     * @return boolean
     */
    public function hasValidURL() {
        if ($this->url && filter_var($this->url, FILTER_VALIDATE_URL) !== false) {
            return true;
        }
        
        return false;
    }

    /**
     * Can the position of the photo on a map be changed by the current user?
     * Same as who can add photos to the gallery, e.g. only the owner of a map
     * 
     * @return boolean
     */
    public function canSetPosition(): bool {
        $gallery = $this->getContainerEntity();

        return $gallery instanceof \EntityGallery && $gallery->canWriteToContainer(0, 'object', self::SUBTYPE);
    }

    /**
     * Get the alternative text of the image, which falls back to the title
     * 
     * @return string
     */
    public function getAltText(): string {
        return (string) ($this->alt_text ?: $this->title);
    }

    /**
     * URL of one of the resized copies of the image
     * 
     * @param string $size one of the gallery item sizes
     * @return string
     */
    public function getImageURL(string $size): string {
        return elgg_get_site_url() . "egallery/item/{$this->guid}/{$size}/" . md5($this->time_created . $this->derivatives_time) . '.jpg';
    }

    /**
     * Path of the original upload. The filename of an item points to one of its resized copies
     * 
     * @return string
     */
    public function getOriginalPath(): string {
        $file = new \ElggFile();
        $file->owner_guid = $this->owner_guid;
        if ($this->original_file) {
            $file->setFilename($this->original_file);
            return $file->getFilenameOnFilestore();
        }

        // older photos; tidypics imports have no filestore_prefix metadata
        $file->setFilename($this->filestore_prefix
            ? elgg_strtolower("{$this->filestore_prefix}/{$this->upload_time}{$this->originalfilename}")
            : elgg_strtolower("gallery_item/{$this->originalfilename}"));

        return $file->getFilenameOnFilestore();
    }

    /**
     * Give the original a filename which no other photo has, so as files with the same name do not 
     * overwrite each other. Has to be called before the original is written
     * 
     * @param string $originalfilename name of the uploaded or imported file
     * @return void
     */
    public function setUniqueOriginalFile(string $originalfilename): void {
        // long names are cut at the start, so as to keep the extension
        if (strlen($originalfilename) > 100) {
            $originalfilename = mb_strcut($originalfilename, strlen($originalfilename) - 100, null, 'UTF-8');
        }

        $this->original_file = elgg_strtolower('gallery_item/original_' . bin2hex(random_bytes(8)) . "_{$originalfilename}");
        $this->setFilename($this->original_file);
    }

    /**
     * Get image description
     * 
     * @return boolean
     */
    public function getDescription() {
        if ($this->description) {
            return str_replace('<br />','',$this->description);
        }
        
        return '';
    }

    /**
     * Delete the entity. Its files are removed on the 'delete' event, see deleteFiles()
     * 
     * @return boolean
     */
    public function delete(bool $recursive = true, ?bool $persistent = null): bool {
        // ElggFile::delete() would remove the original even if another photo uses it
        // $persistent is false when the photos are moved to the trash along with their group
        return \ElggEntity::delete($recursive, $persistent);
    }

    /**
     * Remove the resized copies and the original from the filestore
     * 
     * @return void
     */
    public function deleteFiles(): void {
        foreach (array_keys(elgg_get_config('gallery_item_sizes')) as $name) {
            $file = new \ElggFile();
            $file->owner_guid = $this->owner_guid;
            $file->setFilename("gallery_item/{$this->guid}_{$name}.jpg");

            if (!$file->delete()) {
                elgg_log("Gallery item remove failed. Remove {$file->getFilenameOnFilestore()} manually, please.", 'WARNING');
            }
        }

        if (!$this->originalfilename) {
            return;
        }

        $path = $this->getOriginalPath();
        if (is_file($path) && !$this->isOriginalShared($path) && !unlink($path)) {
            elgg_log("Gallery item remove failed. Remove {$path} manually, please.", 'WARNING');
        }
    }

    /**
     * Is the original also used by another photo? Files with the same name can overwrite each other
     * 
     * @param string $path of the original
     * @return bool
     */
    protected function isOriginalShared(string $path): bool {
        return elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES | ELGG_SHOW_DELETED_ENTITIES, function() use ($path) {
            $items = elgg_get_entities([
                'type' => 'object',
                'subtype' => self::SUBTYPE,
                'owner_guid' => $this->owner_guid,
                'metadata_name_value_pairs' => [
                    'name' => 'originalfilename',
                    'value' => $this->originalfilename,
                    'case_sensitive' => false,
                ],
                'limit' => false,
                'batch' => true,
            ]);

            foreach ($items as $item) {
                if ($item->guid !== $this->guid && $item->getOriginalPath() === $path) {
                    return true;
                }
            }

            return false;
        });
    }

}
