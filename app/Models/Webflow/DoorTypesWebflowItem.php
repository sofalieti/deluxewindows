<?php

namespace App\Models\Webflow;

use App\Models\Webflow\Concerns\ResolvesWebflowReferences;
use Illuminate\Database\Eloquent\Model;

class DoorTypesWebflowItem extends Model
{
    use ResolvesWebflowReferences;

    protected $table = 'wf_door_types';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'field_data' => 'array',
            'is_archived' => 'boolean',
            'is_draft' => 'boolean',
        ];
    }

    public function publicFieldData(): array
    {
        $fields = $this->field_data ?? [];

        if (($fields['slug'] ?? null) === 'italwindows-aluminium-doors') {
            foreach (['name', 'seo-title', 'opengraph-title', 'property-listing---about'] as $key) {
                if (is_string($fields[$key] ?? null)) {
                    $fields[$key] = str_replace('Italwindows Aluminium Doors', 'Italwindows Aluminum Doors', $fields[$key]);
                }
            }
        }

        return $fields;
    }
}
