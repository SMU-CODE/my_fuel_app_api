<?php
namespace App\Http\Resources\Station;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class StationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'location'   => $this->location,
            'about'      => $this->about,
            'image'      => $this->image,
            'is_active'  => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'image_url'  => $this->image ? Config::get('api.url') . '/storage/' . $this->image : null,
        ];
    }
}
