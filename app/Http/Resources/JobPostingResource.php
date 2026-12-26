<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobPostingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $pemilik = $request->user() !== null && (int) $request->user()->id === (int) $this->user_id;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'requirements' => $this->requirements,
            'category' => ['id' => $this->category->id, 'name' => $this->category->name],
            'region' => ['id' => $this->region->id, 'name' => $this->region->name],
            'worker_count' => $this->worker_count,
            'job_type' => $this->job_type->value,
            'work_date' => $this->work_date,
            'start_time' => substr($this->start_time, 0, 5),
            'end_time' => substr($this->end_time, 0, 5),
            'wage' => (float) $this->wage,
            'wage_unit' => $this->wage_unit->value,
            'payment_method' => $this->payment_method->value,
            'payment_time' => $this->payment_time->value,
            // Alamat lengkap dan status moderasi hanya untuk pemilik lowongan.
            $this->mergeWhen($pemilik, fn () => [
                'location_detail' => $this->location_detail,
                'status' => $this->status->value,
                'is_hidden' => $this->is_hidden,
            ]),
            'applications_count' => $this->whenCounted('applications'),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
