<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ActivitiesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $activities;

    public function __construct($activities)
    {
        $this->activities = $activities;
    }

    public function collection()
    {
        return $this->activities;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul Kegiatan',
            'Kategori',
            'Lokasi',
            'Tanggal Kegiatan',
            'Petugas',
            'Status',
            'Deskripsi',
            'Tanggal Dibuat',
        ];
    }

    public function map($activity): array
    {
        return [
            $activity->id,
            $activity->title,
            $activity->category,
            $activity->location,
            $activity->activity_date->format('Y-m-d'),
            $activity->user->name ?? 'N/A',
            $activity->status,
            $activity->description,
            $activity->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
