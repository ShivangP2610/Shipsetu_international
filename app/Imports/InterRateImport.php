<?php

namespace App\Imports;

use App\Models\ZoneWeightChargeF2p;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InterRateImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new ZoneWeightChargeF2p([
            'service_partner_id'    => $row['service_partner_id'],
            'zone_to_id'            => $row['zone_to_id'],
            'zone_from_id'          => $row['zone_from_id'],
            'weight_charge_amount'  => $row['weight_charge_amount'],
        ]);
    }
}
