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
        // tidypics imports have no filestore_prefix metadata
        $file->setFilename($this->filestore_prefix
            ? elgg_strtolower("{$this->filestore_prefix}/{$this->upload_time}{$this->originalfilename}")
            : elgg_strtolower("gallery_item/{$this->originalfilename}"));

        return $file->getFilenameOnFilestore();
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
     * Delete the entity and item copies
     * 
     * @return boolean
     */
    public function delete(bool $recursive = true): bool {
        if (!$this->canDelete()) {
			return false;
		}

        $guid = $this->getGUID();
        $owner_guid = $this->owner_guid;
        $icon_sizes = elgg_get_config('gallery_item_sizes'); 
        foreach ($icon_sizes as $name => $size_info) {
            $file = new ElggFile();
            $file->owner_guid = $owner_guid;
            $file->setFilename("gallery_item/".$guid."_".$name.".jpg");
            $filepath = $file->getFilenameOnFilestore();
            
            if (!$file->delete()) {
                elgg_log("Gallery item remove failed. Remove $filepath manually, please.", 'WARNING');
            }
        }

        // finally delete the original file
        $this->setFilename(elgg_strtolower("$this->filestore_prefix/{$this->upload_time}{$this->originalfilename}"));
        if (!parent::delete()) {
            return false;
        } 
        
        return true;
    } 

}
