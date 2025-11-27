<?php

namespace App\Helpers;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionItem;

class CmsHelper
{
    public static function getCmsData($pageSlug, $sectionName = null, $options = [])
    {
        $defaultOptions = [
            'field' => null,
            'field_type' => 'single',
            'check_multiple' => false,
            'check_listable' => false,
            'get_items' => false,
            'default' => null
        ];

        $options = array_merge($defaultOptions, $options);

        if (!self::pageExists($pageSlug)) {
            return $options['default'];
        }

        if (!$sectionName) {
            if ($options['get_items']) {
                return self::getAllPages();
            }
            return self::getPageData($pageSlug);
        }

        if (!self::sectionExists($pageSlug, $sectionName)) {
            return $options['default'];
        }

        if ($options['check_listable']) {
            return self::isSectionListable($pageSlug, $sectionName);
        }

        if ($options['get_items']) {
            return self::getListableItems($pageSlug, $sectionName);
        }

        if (!$options['field']) {
            return self::getSectionData($pageSlug, $sectionName);
        }

        if ($options['check_multiple']) {
            return self::isFieldMultiple($pageSlug, $sectionName, $options['field']);
        }

        if ($options['field_type'] === 'multiple') {
            return self::getFieldValues($pageSlug, $sectionName, $options['field'], $options['default']);
        }

        return self::getFieldValue($pageSlug, $sectionName, $options['field'], $options['default']);
    }

    /**
     * Get page data by slug
     */
    private static function getPageData($pageSlug)
    {
        return Page::where('slug', $pageSlug)
                  ->with(['sections' => function($query) {
                      $query->where('is_listable', 0)
                            ->orderBy('order')
                            ->with(['fields' => function($q) {
                                $q->orderBy('id')
                                  ->with('fieldData');
                            }]);
                  }])
                  ->first();
    }

    /**
     * Get section data by page slug and section name
     */
    private static function getSectionData($pageSlug, $sectionName)
    {
        $page = Page::where('slug', $pageSlug)
                   ->with(['sections' => function($query) use ($sectionName) {
                       $query->where('section_name', $sectionName)
                             ->where('is_listable', 0)
                             ->with(['fields' => function($q) {
                                 $q->orderBy('id')
                                   ->with('fieldData');
                             }]);
                   }])
                   ->first();

        return $page ? $page->sections->first() : null;
    }

    /**
     * Get SINGLE field value (always returns string)
     */
    private static function getFieldValue($pageSlug, $sectionName, $fieldName, $default = null)
    {
        $section = self::getSectionData($pageSlug, $sectionName);

        if (!$section) return $default;

        $field = $section->fields->where('field_name', $fieldName)->first();

        if (!$field || !$field->fieldData) return $default;

        if ($field->is_multiple && $field->field_type !== 'image') {
            $decoded = json_decode($field->fieldData->value, true);

            if (is_array($decoded) && count($decoded) > 0) {
                return (string) $decoded[0];
            }

            return is_array($decoded) ? (string) ($decoded[0] ?? $default) : (string) $field->fieldData->value;
        }

        return (string) ($field->fieldData->value ?? $default);
    }

    /**
     * Get MULTIPLE field values as array (for multiple fields)
     */
    private static function getFieldValues($pageSlug, $sectionName, $fieldName, $default = [])
    {
        $section = self::getSectionData($pageSlug, $sectionName);

        if (!$section) return $default;

        $field = $section->fields->where('field_name', $fieldName)->first();

        if (!$field || !$field->fieldData) return $default;

        if ($field->is_multiple && $field->field_type !== 'image') {
            $decoded = json_decode($field->fieldData->value, true);
            return is_array($decoded) ? $decoded : [$field->fieldData->value];
        }

        return [$field->fieldData->value];
    }

    /**
     * Check if field is multiple
     */
    private static function isFieldMultiple($pageSlug, $sectionName, $fieldName)
    {
        $section = self::getSectionData($pageSlug, $sectionName);

        if (!$section) return false;

        $field = $section->fields->where('field_name', $fieldName)->first();

        return $field ? (bool) $field->is_multiple : false;
    }

    /**
     * Check if section is listable
     */
    private static function isSectionListable($pageSlug, $sectionName)
    {
        $section = PageSection::whereHas('page', function($query) use ($pageSlug) {
                    $query->where('slug', $pageSlug);
                })
                ->where('section_name', $sectionName)
                ->first();

        return $section ? (bool) $section->is_listable : false;
    }

    /**
     * Get listable section items
     */
    private static function getListableItems($pageSlug, $sectionName)
    {
        return PageSection::whereHas('page', function($query) use ($pageSlug) {
                    $query->where('slug', $pageSlug);
                })
                ->where('section_name', $sectionName)
                ->where('is_listable', 1)
                ->with(['items' => function($query) {
                    $query->orderBy('order')
                          ->with(['fieldData' => function($q) {
                              $q->with('field');
                          }]);
                }])
                ->first();
    }

    /**
     * Get specific field value from listable item
     */
    public static function getItemFieldValue($item, $fieldName, $default = null)
    {
        if (!$item || !$item->fieldData) return $default;

        $fieldData = $item->fieldData->first(function($data) use ($fieldName) {
            return $data->field && $data->field->field_name === $fieldName;
        });

        return $fieldData ? $fieldData->value : $default;
    }

    /**
     * Get all fields from listable item as array
     */
    public static function getItemFields($item)
    {
        if (!$item || !$item->fieldData) return [];

        $fields = [];

        foreach ($item->fieldData as $fieldData) {
            if ($fieldData->field) {
                $fieldName = $fieldData->field->field_name;
                $fields[$fieldName] = $fieldData->value;
            }
        }

        return $fields;
    }

    /**
     * Check if page exists
     */
    private static function pageExists($pageSlug)
    {
        return Page::where('slug', $pageSlug)->exists();
    }

    /**
     * Check if section exists
     */
    private static function sectionExists($pageSlug, $sectionName)
    {
        return PageSection::whereHas('page', function($query) use ($pageSlug) {
                    $query->where('slug', $pageSlug);
                })
                ->where('section_name', $sectionName)
                ->exists();
    }

    /**
     * Get all pages with basic info
     */
    private static function getAllPages()
    {
        return Page::with(['sections' => function($query) {
                    $query->select('id', 'page_id', 'section_name', 'is_listable');
                }])
                ->get(['id', 'name', 'slug']);
    }
}
