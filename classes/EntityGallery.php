<?php
/**
 * Elgg Entities Gallery
 * @package egallery 
 */

class EntityGallery extends ElggObject {
    const SUBTYPE = "entity_gallery";
    
    protected $meta_defaults = array(
        "title"             => NULL,
        "description"       => NULL,
        "cover_guid"        => NULL,
        "tags"              => NULL,
        "comments_on"       => NULL,
        "sort_default"      => NULL,
        "item_order"        => NULL,
    );    

    protected function initializeAttributes() {
        parent::initializeAttributes();

        $this->attributes["subtype"] = self::SUBTYPE;
    }    
    
    /**
     * Set default gallery title
     * 
     * @param type $container
     * @return string
     */
    public static function setGalleryTitle($container) {
        if ($container instanceof \ElggUser || $container instanceof \ElggGroup) {
            return elgg_echo('egallery:add:value:user', [$container->name]);
        }
        return elgg_echo('egallery:add:value', [$container->title]);
    }
    
    const SORT_NEWEST = 'newest';
    const SORT_OLDEST = 'oldest';
    const SORT_TAKEN = 'taken';
    const SORT_TITLE_ASC = 'title_asc';
    const SORT_TITLE_DESC = 'title_desc';
    const SORT_CUSTOM = 'custom';

    /**
     * Available sort options of the photos, the first is the default of new galleries
     *
     * @return string[]
     */
    public static function getSortOptions(): array {
        return [
            self::SORT_NEWEST,
            self::SORT_OLDEST,
            self::SORT_TAKEN,
            self::SORT_TITLE_ASC,
            self::SORT_TITLE_DESC,
            self::SORT_CUSTOM,
        ];
    }

    /**
     * The sort option chosen by the owner of the gallery for the visitors
     *
     * @return string
     */
    public function getDefaultSort(): string {
        $sort = $this->sort_default;

        return in_array($sort, self::getSortOptions(), true) ? $sort : self::SORT_NEWEST;
    }

    /**
     * Get a valid sort option
     *
     * @param string|null $sort requested sort option
     * @return string the requested one, or the default of the gallery if it is empty or unknown
     */
    public function resolveSort($sort = null): string {
        return in_array($sort, self::getSortOptions(), true) ? $sort : $this->getDefaultSort();
    }

    /**
     * The guids of the photos in the custom order. Photos added later are not listed
     *
     * @return int[]
     */
    public function getItemOrder(): array {
        $order = (string) $this->item_order;

        return $order === '' ? [] : array_map('intval', explode(',', $order));
    }

    /**
     * Save the custom order of the photos
     *
     * @param int[] $guids
     * @return void
     */
    public function setItemOrder(array $guids): void {
        $this->item_order = implode(',', array_unique(array_map('intval', $guids)));
    }

    /**
     * Get the images of this gallery
     *
     * @param int         $limit Maximum number of images, 0 for all
     * @param string|null $sort  One of getSortOptions(). Empty or unknown values give the default of the gallery
     * @return GalleryItem[]
     */
    public function getGalleryImages($limit = 0, $sort = null) {
        $sort = $this->resolveSort($sort);

        $options = [
            'type' => 'object',
            'subtype' => GalleryItem::SUBTYPE,
            'container_guid' => $this->guid,
            'limit' => $limit,
        ];

        switch ($sort) {
            case self::SORT_OLDEST:
                $options['order_by'] = [
                    new \Elgg\Database\Clauses\OrderByClause('e.time_created', 'ASC'),
                    new \Elgg\Database\Clauses\OrderByClause('e.guid', 'ASC'),
                ];
                break;
            case self::SORT_TITLE_ASC:
            case self::SORT_TITLE_DESC:
                $options['sort_by'] = [
                    'property' => 'title',
                    'direction' => $sort === self::SORT_TITLE_ASC ? 'ASC' : 'DESC',
                    // keep the photos which have no title
                    'join_type' => 'left',
                ];
                break;
            case self::SORT_TAKEN:
            case self::SORT_CUSTOM:
                // these are sorted below, on all the photos
                $options['limit'] = 0;
                $options['order_by'] = [
                    new \Elgg\Database\Clauses\OrderByClause('e.time_created', 'ASC'),
                    new \Elgg\Database\Clauses\OrderByClause('e.guid', 'ASC'),
                ];
                break;
        }

        $images = elgg_get_entities($options);
        if (!$images) {
            return [];
        }

        if ($sort === self::SORT_TAKEN) {
            // photos without a date taken are placed by the date they were uploaded; the sort is stable
            usort($images, function ($a, $b) {
                return ((int) ($a->taken_time ?: $a->time_created)) <=> ((int) ($b->taken_time ?: $b->time_created));
            });
        } elseif ($sort === self::SORT_CUSTOM) {
            // photos which are not in the saved order, such as new ones, go last
            $position = array_flip($this->getItemOrder());
            usort($images, function ($a, $b) use ($position) {
                return ($position[$a->guid] ?? PHP_INT_MAX) <=> ($position[$b->guid] ?? PHP_INT_MAX);
            });
        }

        return $limit > 0 ? array_slice($images, 0, $limit) : $images;
    }

    /**
     * Retreive the cover image of this gallery
     * If has not been set, return the latest image
     * 
     * @return GalleryItem or false
     */
    public function getGalleryCoverImage() {
        if (!$this->cover_guid) {
            return false;
        }
        $cover_image = get_entity($this->cover_guid);
        
        if ($cover_image instanceof \GalleryItem) {
            return $cover_image;
        }
        
        // else
        $images = $this->getGalleryImages(1, self::SORT_NEWEST);
        if ($images) {
            return $images[0];
        }
        
        return false;
    }    
    
    /**
     * Check if given container has already at least one gallery
     * 
     * @param ElggEntity $container User or Group of Object
     * @return True on success or false 
     */
    Public Static function hasGallery($container = null) {
        if (!$container instanceof ElggEntity) {
            return false;
        }
        
        $count = elgg_get_entities([
            'type' => 'object',
            'subtype' => self::SUBTYPE,
            'container_guid' => $container->getGUID(),
            'count' => true,
        ]);
        
        if ($count > 0) {
            return true;
        }
                
        return false;
    } 

    /**
     * Get the galleries of given container entity
     * 
     * @param ElggEntity $container User or group
     * @param type object $container
     * @param type int $limit
     * @return object | boolean
     */
    Public Static function getGallery($container = null, $limit = 1) {
        if (!$container instanceof ElggEntity) {
            return false;
        }
        
        $galleries = elgg_get_entities([
            'type' => 'object',
            'subtype' => self::SUBTYPE,
            'container_guid' => $container->getGUID(),
            'order_by' => 'e.time_created ASC', // get the first one
            'limit' => $limit,
        ]);
        
        return (empty($galleries)) ? false : $galleries[0];
    }

    /**
     * After the gallery became less open, do the same to its photos which can still be seen by more people.
     * The access of a photo is never widened
     *
     * @param int $old_access_id access of the gallery before the change
     * @return void
     */
    public function tightenItemsAccess(int $old_access_id): void {
        $new = (int) $this->access_id;
        if ($new === $old_access_id || $new === ACCESS_PUBLIC) {
            return;
        }

        // also the photos which the current user cannot see or edit, e.g. those of others in a group gallery
        elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES | ELGG_SHOW_DELETED_ENTITIES, function() use ($old_access_id, $new) {
            $items = elgg_get_entities([
                'type' => 'object',
                'subtype' => GalleryItem::SUBTYPE,
                'container_guid' => $this->guid,
                'limit' => false,
                'batch' => true,
            ]);

            foreach ($items as $item) {
                $access = (int) $item->access_id;
                // access lists, e.g. of friends or group members, only have logged in users
                if ($access === $new || $access === ACCESS_PRIVATE || ($new === ACCESS_LOGGED_IN && $access !== ACCESS_PUBLIC)) {
                    continue;
                }

                $follows = $access === $old_access_id
                    || $access === ACCESS_PUBLIC
                    || $access === ACCESS_LOGGED_IN;
                // another access list may have people who are not in the new one, and the other way round
                $item->access_id = $follows ? $new : ACCESS_PRIVATE;
                $item->save();
            }
        });
    }

	/**
	 * Can a user comment on the gallery?
	 *
	 * @see ElggObject::canComment()
	 *
	 * @param int  $user_guid User guid (default is logged in user)
	 * @param bool $default   Default permission
	 *
	 * @return bool
	 */
    public function canComment(int $user_guid = 0): bool {
		$result = parent::canComment($user_guid);
		if (!$result) {
			return $result;
		}

		if ($this->comments_on === 'Off') {
			return false;
		}
		
		return true;
	}
   
}
