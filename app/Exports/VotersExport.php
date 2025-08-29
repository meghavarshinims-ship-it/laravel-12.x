<?php

namespace App\Exports;

use App\Models\Voter;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VotersExport implements FromCollection, WithHeadings
{
    protected $district;
    protected $state;

    public function __construct($district = null, $state = null)
    {
        $this->district = $district;
        $this->state = $state;
    }

    public function collection()
    {
        $query = Voter::query();

        if ($this->district) {
            $query->where('district', $this->district);
        }

        if ($this->state) {
            $query->where('state', $this->state);
        }

        return $query->get([
            'first_name', 'last_name', 'dob', 'mobile', 'email', 'address', 'taluk', 'district', 'state', 'created_at'
        ]);
    }

    public function headings(): array
    {
        return [
            'First Name',
            'Last Name',
            'Date of Birth',
            'Mobile',
            'Email',
            'Address',
            'Taluk',
            'District',
            'State',
            'Registered At',
        ];
    }
}
