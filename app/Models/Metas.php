<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Metas extends Model
{
    use HasFactory;

    protected $table = 'meta_tags'; // Updated table name to 'meta_tags'

    protected $primaryKey = 'id';

    protected $fillable = [
        'page_name',
        'slug1',
        'slug2',
        'slug3',
        'slug4',
        'slug5',
        'title',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_site_name',
        'og_url',
        'og_description',
        'og_type',
        'og_image',
        'canonical_tag',
        'image_alt_tag',
        'schema_markup',
        'no_index_status',
        'sitemap_url',
        'status',
        'priority',
        'created_at',
        'updated_at' // Included timestamp fields
    ];

    public $timestamps = true;


    public static function fetchMetaTagsBySlug(array $slugs)
    {
        $slugs = array_map(function ($slug) {
            return $slug ?: 'na';
        }, array_pad($slugs, 5, 'na'));

        $query = self::query();

        foreach (range(1, 5) as $i) {
            $slug = strtolower($slugs[$i - 1]);
            $col = "slug{$i}";

            $query->where(function ($q) use ($col, $slug) {
                if ($slug !== 'na') {
                    // If slug is provided → must match exactly
                    $q->whereRaw("LOWER({$col}) = ?", [$slug]);
                } else {
                    // If slug is "na" → allow empty cases
                    $q->whereNull($col)
                        ->orWhere($col, '')
                        ->orWhere($col, 'na');
                }
            });
        }

        return $query->where('status', 'Y')->first();
    }
}
